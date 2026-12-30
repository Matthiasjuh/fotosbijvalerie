<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Matthias, 30-12-2026: facturen uit, instellingenpagina, letters en kleuren kiezen. */
class SettingsAndThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_facturen_staan_uit_met_melding(): void
    {
        $u = User::first();
        $this->actingAs($u)->get('/beheer/facturen')->assertOk()->assertSee('ingeschreven bedrijf');
        $this->actingAs($u)->get('/beheer/facturen/nieuw')->assertRedirect('/beheer/facturen');
        $this->actingAs($u)->post('/beheer/facturen', ['type' => 'factuur', 'customer_name' => 'X', 'date' => '2027-01-01', 'vat_rate' => '0', 'lines' => [['description' => 'a', 'qty' => 1, 'price' => '1']]])
            ->assertRedirect('/beheer/facturen');
        $this->assertSame(0, Document::count());
        $this->actingAs($u)->get('/beheer')->assertDontSee('Nieuwe factuur');
        $this->actingAs($u)->get('/beheer/instellingen')->assertDontSee('IBAN');

        config(['site.documents_enabled' => true]);
        $this->actingAs($u)->get('/beheer/facturen/nieuw')->assertOk();
        $this->actingAs($u)->get('/beheer/instellingen')->assertSee('IBAN');
    }

    public function test_instellingen_adres_en_contact_komen_op_de_site(): void
    {
        $u = User::first();
        $this->actingAs($u)->get('/beheer/instellingen')->assertOk()->assertSee('Uitstraling')->assertSee('Adres')->assertDontSee('Sierwoord boven je naam');
        $this->actingAs($u)->get('/beheer/teksten')->assertOk()->assertSee('Sierwoord boven je naam')->assertDontSee('Letter voor titels');
        $this->actingAs($u)->post('/beheer/instellingen', ['address' => "Dorpsstraat 1\n3247 BN Dirksland", 'phone' => '06 99 88 77 66', 'email' => 'v@example.com'])->assertRedirect();
        $this->get('/contact')->assertSee('Dorpsstraat 1<br />', false)->assertSee('06 99 88 77 66')->assertSee('v@example.com');
        $this->get('/')->assertSee('3247 BN Dirksland');
    }

    public function test_standaardstijl_verandert_niets(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('<style>', $html);
        $this->assertStringContainsString('family=Allura&amp;family=Cormorant+Garamond', $html);
    }

    public function test_letters_en_kleuren_kiezen_en_terugzetten(): void
    {
        $u = User::first();
        $this->actingAs($u)->post('/beheer/instellingen', ['theme_font_head' => 'playfair', 'theme_font_script' => 'greatvibes', 'theme_accent' => '#336699', 'theme_bg' => 'rood'])->assertRedirect();
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('family=Great+Vibes', $html);
        $this->assertStringContainsString('Playfair+Display', $html);
        $this->assertStringContainsString('--acc:#336699', $html);
        $this->assertStringContainsString('--bg:#ffffff', $html); // ongeldige kleur genegeerd
        $this->assertStringContainsString('--serif:"Playfair Display"', $html);

        $this->actingAs($u)->post('/beheer/instellingen', ['theme_font_head' => '<script>']);
        $this->assertSame('playfair', Setting::get('theme_font_head'));

        $this->actingAs($u)->post('/beheer/instellingen', ['theme_font_script' => 'none']);
        $this->assertStringContainsString('no-script', $this->get('/')->getContent());

        $this->actingAs($u)->post('/beheer/instellingen', ['reset_theme' => 1])->assertRedirect();
        $this->assertStringNotContainsString('<style>', $this->get('/')->getContent());
    }
}
