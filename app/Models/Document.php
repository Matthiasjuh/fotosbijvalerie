<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Een offerte of factuur. Bedragen op de regels zijn INCLUSIEF btw (zo staan ze ook
 * op de website); bij 21% rekent het document het btw-deel eruit.
 */
class Document extends Model
{
    public const STATUSES = [
        'offerte' => ['concept' => 'Concept', 'verstuurd' => 'Verstuurd', 'geaccepteerd' => 'Geaccepteerd', 'afgewezen' => 'Afgewezen'],
        'factuur' => ['concept' => 'Concept', 'verstuurd' => 'Verstuurd', 'betaald' => 'Betaald'],
    ];

    protected $fillable = ['type', 'number', 'status', 'customer_name', 'customer_email', 'customer_address', 'date', 'due_date', 'lines', 'vat_rate', 'notes', 'quote_id', 'inquiry_id', 'paid_at'];

    protected $casts = ['lines' => 'array', 'date' => 'date', 'due_date' => 'date', 'paid_at' => 'datetime', 'vat_rate' => 'integer'];

    public static function nextNumber(string $type, ?int $year = null): string
    {
        $prefix = ($type === 'factuur' ? 'F' : 'O').($year ?? now()->year).'-';
        $last = static::where('number', 'like', $prefix.'%')->orderByDesc('number')->value('number');
        $n = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $n, 3, '0', STR_PAD_LEFT);
    }

    public function isInvoice(): bool
    {
        return $this->type === 'factuur';
    }

    public function label(): string
    {
        return $this->isInvoice() ? 'Factuur' : 'Offerte';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->type][$this->status] ?? $this->status;
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(self::class, 'quote_id');
    }

    public function lineTotal(array $l): float
    {
        return round((float) ($l['qty'] ?? 0) * (float) ($l['price'] ?? 0), 2);
    }

    public function total(): float
    {
        return round(array_sum(array_map(fn ($l) => $this->lineTotal($l), $this->lines ?? [])), 2);
    }

    public function vatAmount(): float
    {
        return $this->vat_rate > 0 ? round($this->total() - $this->total() / (1 + $this->vat_rate / 100), 2) : 0.0;
    }

    public function isOverdue(): bool
    {
        return $this->isInvoice() && $this->status !== 'betaald' && $this->due_date && $this->due_date->isPast() && ! $this->due_date->isToday();
    }

    public static function money(float $v): string
    {
        return '€ '.number_format($v, 2, ',', '.');
    }
}
