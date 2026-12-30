<?php

namespace Database\Seeders;

use App\Models\Photo;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Shoot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Begininhoud. Veilig om opnieuw te draaien: vult alleen aan wat nog leeg is.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('site.admin_email');
        if (! User::where('email', $email)->exists()) {
            $pw = config('site.admin_password') ?: Str::password(14, symbols: false);
            User::create(['name' => 'Valerie', 'email' => $email, 'password' => Hash::make($pw)]);
            $this->command?->info("Beheer-account: $email / $pw");
        }

        foreach (glob(__DIR__.'/fotos/*.jpg') as $f) {
            $dest = 'photos/'.basename($f);
            // Vaste startfoto's: bijwerken als er een nieuwere (scherpere) versie in de repo staat.
            $disk = Storage::disk('public');
            if (! $disk->exists($dest) || $disk->size($dest) !== filesize($f)) {
                $disk->put($dest, file_get_contents($f));
            }
        }

        // Menu heet sinds 30-12-2026 "Trouwen" (Valerie); een opgeslagen oude titel meeverhuizen.
        Setting::where('key', 'wedding_title')->where('value', 'Bruiloft')->update(['value' => 'Trouwen']);
        \Illuminate\Support\Facades\Cache::forget('settings');

        if (! Setting::where('key', 'terms')->exists()) {
            Setting::put('terms', file_get_contents(resource_path('content/voorwaarden.md')));
        }

        if (Shoot::count() === 0) {
            // Letterlijk uit Valeries eigen tekst.
            $L = 'Locatie naar keuze (binnen 1 uur vanaf 3247 BN)';
            $HR = 'Ongeveer 50+ foto’s in HR';
            $W = "Foto's binnen 4 weken online geleverd";
            $rows = [
                ['Loveshoot', '€225,-', ['Tot 2 personen', $HR, $L, $W], null, 'zwanger-koppel-2'],
                ['Zwangerschap shoot', '€225,-', ['Tot 2 personen', $HR, $L, $W], 'Wil je de zwangerschapsshoot samen met je gezin, dan valt de shoot onder een gezinsshoot', 'zwanger-1'],
                ['Newborn / lifestyle shoot', '€250,-', [$HR, 'Locatie bij jullie thuis of een locatie naar keuze (binnen 1 uur vanaf 3247 BN)', $W], 'Boek je een zwangerschaps shoot en een Newborn shoot samen, dan krijg je 10% korting op de Newborn lifestyle fotoshoot.', 'newborn-1'],
                ['Gezinsshoot', '€ 225,-', ['Tot 6 personen', 'Minimaal 40+ foto’s in HR', $L, $W], 'Extra persoon 7.50,-', 'gezin-1'],
            ];
            foreach ($rows as $i => [$n, $p, $f, $note, $img]) {
                Shoot::create(['name' => $n, 'price' => $p, 'features' => implode("\n", $f), 'note' => $note, 'image' => "photos/$img.jpg", 'sort' => $i + 1, 'active' => true]);
            }
        }

        if (Photo::count() === 0) {
            $g = [['zwanger-koppel-1', 'Zwangerschap'], ['gezin-2', 'Gezin'], ['newborn-1', 'Newborn'], ['portret-1', 'Love'], ['bruiloft-1', 'Bruiloft'], ['zwanger-1', 'Zwangerschap'], ['gezin-3', 'Gezin'], ['zwanger-koppel-2', 'Love'], ['gezin-1', 'Gezin'], ['valerie-verlof', 'Zwangerschap']];
            foreach ($g as $i => [$n, $c]) {
                Photo::create(['path' => "photos/$n.jpg", 'category' => $c, 'alt' => $c."shoot door Foto's bij Valerie", 'sort' => $i + 1, 'in_portfolio' => true, 'in_strip' => true]);
            }
            Photo::create(['path' => 'photos/valerie.jpg', 'category' => 'Love', 'alt' => 'Valerie met haar camera', 'sort' => 99, 'in_portfolio' => false, 'in_strip' => true]);
        }

        // Scherpe foto's uit Valeries galerij (09-12-2026), ook op een bestaande site toevoegen.
        foreach ([['zwanger-2', 'Zwangerschap'], ['zwanger-3', 'Zwangerschap'], ['zwanger-4', 'Zwangerschap'], ['newborn-2', 'Newborn'], ['newborn-3', 'Newborn']] as $i => [$n, $c]) {
            Photo::firstOrCreate(['path' => "photos/$n.jpg"], ['category' => $c, 'alt' => $c.'shoot door Valerie fotografie', 'sort' => 20 + $i, 'in_portfolio' => true, 'in_strip' => true]);
        }

        // Volledige blogteksten staan in resources/content/blog/<slug>.md.
        foreach (Post::where('body', 'like', '%Dit is een voorbeeldbericht%')->get() as $post) {
            $file = resource_path("content/blog/{$post->slug}.md");
            if (is_file($file)) {
                $post->update(['body' => file_get_contents($file)]);
            }
        }

        if (Post::count() === 0) {
            $posts = [
                ['Wat trek je aan tijdens een gezinsshoot?', 'Gezinsshoot', 'gezin-2', 'Zachte tinten, stoffen met textuur en kleding die je fijn vindt zitten. Zo stem je jullie outfits op elkaar af.'],
                ['Het mooiste moment voor je zwangerschapsshoot', 'Zwangerschap', 'zwanger-1', 'Tussen week 28 en 34 is je buik mooi rond en voel je je meestal nog fit. Lees waarom dat het ideale moment is.'],
                ['Zo bereid je je voor op een newborn shoot thuis', 'Newborn', 'newborn-1', 'Een warm huis, een volle buik en geen haast. Met deze tips wordt het een rustige, fijne shoot.'],
            ];
            foreach ($posts as $i => [$t, $c, $img, $ex]) {
                Post::create(['title' => $t, 'slug' => Str::slug($t), 'category' => $c, 'excerpt' => $ex, 'image' => "photos/$img.jpg",
                    'body' => is_file($md = resource_path('content/blog/'.Str::slug($t).'.md')) ? file_get_contents($md) : $ex, 'published' => true, 'published_at' => now()->subDays(($i + 1) * 9)]);
            }
        }
    }
}
