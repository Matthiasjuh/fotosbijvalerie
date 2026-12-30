<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public const PERIODS = [7 => '7 dagen', 30 => '30 dagen', 90 => '90 dagen', 365 => 'Jaar'];

    public function __invoke(Request $request)
    {
        $days = array_key_exists((int) $request->query('dagen'), self::PERIODS) ? (int) $request->query('dagen') : 30;
        $today = now('Europe/Amsterdam')->startOfDay();
        $from = $today->copy()->subDays($days - 1)->toDateString();
        $in = PageView::where('day', '>=', $from);

        $perDay = (clone $in)->select('day', DB::raw('count(distinct visitor) as visitors'), DB::raw('count(*) as views'))
            ->groupBy('day')->get()->keyBy(fn ($r) => substr((string) $r->day, 0, 10));

        $series = [];
        for ($d = $today->copy()->subDays($days - 1); $d->lte($today); $d->addDay()) {
            $row = $perDay->get($d->toDateString());
            $series[] = ['day' => $d->copy(), 'visitors' => (int) ($row->visitors ?? 0), 'views' => (int) ($row->views ?? 0)];
        }

        $views = (int) (clone $in)->count();
        $mobile = (int) (clone $in)->where('mobile', true)->count();

        return view('admin.stats', [
            'days' => $days,
            'periods' => self::PERIODS,
            'series' => $series,
            'max' => max(1, ...array_column($series, 'visitors')),
            'today' => $series[count($series) - 1]['visitors'],
            'visitors' => array_sum(array_column($series, 'visitors')),
            'views' => $views,
            'mobilePct' => $views ? (int) round($mobile / $views * 100) : 0,
            'pages' => (clone $in)->select('path', DB::raw('count(*) as views'), DB::raw('count(distinct day || visitor) as visitors'))
                ->groupBy('path')->orderByDesc('views')->limit(10)->get(),
            'sources' => (clone $in)->select('referrer', DB::raw('count(distinct day || visitor) as visitors'))
                ->groupBy('referrer')->orderByDesc('visitors')->limit(10)->get(),
        ]);
    }
}
