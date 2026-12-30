<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Photo;
use App\Models\Setting;
use App\Models\Shoot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Wensen uit Valeries document van 30-12-2026. */
class DocumentWishesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    private function admin(): User
    {
        return User::first();
    }

    public function test_menu_in_haar_volgorde_en_oude_adressen_sturen_door(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match('/<nav id="menu".*?<\/ul>/s', $html, $m);
        preg_match_all('/<a [^>]*>([^<]+)<\/a>/', $m[0], $labels);
        $this->assertSame(['Home', 'Over mij', 'Portfolio', 'Blog', 'Trouwen', 'Aanbod', 'Contact'], $labels[1]);

        $this->get('/fotoshoots')->assertRedirect('/aanbod')->assertStatus(301);
        $this->get('/bruiloft')->assertRedirect('/trouwen')->assertStatus(301);
        $this->get('/trouwen')->assertOk()->assertSee('<h1>Trouwen</h1>', false);
    }

    public function test_kennismaking_staat_op_de_site_en_komt_bij_aanvragen(): void
    {
        $this->get('/')->assertSee('Plan een kennismaking')->assertSee(route('meet'));
        $this->get('/aanbod')->assertSee('Plan een kennismaking');
        $this->get('/kennismaken')->assertOk()->assertSee('Videobellen');

        $this->post('/kennismaken', ['name' => 'Lotte Bakker', 'email' => 'lotte@example.com', 'meet_how' => 'Koffie drinken', 'shoot' => 'Gezinsshoot'])
            ->assertRedirect('/kennismaken');
        $this->get('/kennismaken')->assertSee('Dank je wel, Lotte');
        $inq = Inquiry::firstOrFail();
        $this->assertSame('kennismaking', $inq->type);
        $this->assertSame('Koffie drinken', $inq->meet_how);

        $this->actingAs($this->admin())->get('/beheer/aanvragen')->assertSee('kennismaking')->assertSee('Koffie drinken')->assertDontSee('Maak offerte');
    }

    public function test_elke_pagina_tekst_is_te_bewerken(): void
    {
        $this->actingAs($this->admin())->post('/beheer/teksten', [
            'portfolio_title' => 'Mijn mooiste werk', 'blog_intro' => 'Lees mee', 'step2_title' => 'Datum prikken',
            'meet_title' => 'Even koffie?', 'shoots_script' => 'mijn shoots', 'book_button' => 'Boek nu',
        ])->assertRedirect();
        $this->get('/portfolio')->assertSee('Mijn mooiste werk');
        $this->get('/blog')->assertSee('Lees mee');
        $this->get('/over-mij')->assertSee('Datum prikken')->assertSee('Even koffie?');
        $this->get('/aanbod')->assertSee('mijn shoots')->assertSee('Boek nu');
    }

    public function test_fotos_per_pagina(): void
    {
        $p = Photo::where('path', 'photos/gezin-2.jpg')->firstOrFail();
        $this->actingAs($this->admin())->put("/beheer/fotos/{$p->id}", ['category' => 'Gezin', 'in_portfolio' => 1, 'pages' => ['aanbod', 'contact']])->assertRedirect();
        $this->assertSame(['aanbod', 'contact'], $p->fresh()->pages);
        $this->assertTrue(Photo::forPage('aanbod')->contains('id', $p->id));
        $this->assertFalse(Photo::forPage('home')->contains('id', $p->id));
        $this->actingAs($this->admin())->get('/beheer/fotos?categorie=aanbod')->assertOk()->assertSee('gezin-2.jpg');
        $this->get('/contact')->assertSee('gezin-2.jpg');
    }

    public function test_bedragen_uit_prijsteksten(): void
    {
        $this->assertSame(225.0, Shoot::parseAmount('€225,-'));
        $this->assertSame(225.0, Shoot::parseAmount('€ 225,-'));
        $this->assertSame(7.5, Shoot::parseAmount('Extra persoon 7.50,-'));
        $this->assertSame(1250.5, Shoot::parseAmount('€ 1.250,50'));
        $this->assertSame(-25.0, Shoot::parseAmount('-25'));
        $this->assertSame(0.0, Shoot::parseAmount('Prijs op aanvraag'));
    }

    public function test_offerte_maken_en_omzetten_naar_factuur(): void
    {
        config(['site.documents_enabled' => true]);
        $u = $this->admin();
        $inq = Inquiry::create(['name' => 'Sanne de Vries', 'email' => 'sanne@example.com', 'shoot' => 'Gezinsshoot']);
        $this->actingAs($u)->get('/beheer/facturen/nieuw?soort=offerte&aanvraag='.$inq->id)->assertOk()
            ->assertSee('value="Sanne de Vries"', false)->assertSee('value="225,00"', false);

        $this->actingAs($u)->post('/beheer/facturen', [
            'type' => 'offerte', 'customer_name' => 'Sanne de Vries', 'customer_email' => 'sanne@example.com', 'date' => '2027-01-05', 'due_date' => '2027-02-04',
            'vat_rate' => '0', 'inquiry_id' => $inq->id,
            'lines' => [['description' => 'Gezinsshoot', 'qty' => 1, 'price' => '225,00'], ['description' => 'Extra persoon', 'qty' => 2, 'price' => '7,50'], ['description' => '', 'qty' => 1, 'price' => '']],
        ])->assertRedirect();
        $o = Document::firstOrFail();
        $this->assertSame('O2027-001', $o->number);
        $this->assertCount(2, $o->lines);
        $this->assertSame(240.0, $o->total());
        $this->actingAs($u)->get("/beheer/facturen/{$o->id}")->assertOk()->assertSee('€ 240,00')->assertSee('kleineondernemersregeling');

        $this->actingAs($u)->post("/beheer/facturen/{$o->id}/factuur")->assertRedirect();
        $f = Document::where('type', 'factuur')->firstOrFail();
        $this->assertSame('F'.now()->year.'-001', $f->number);
        $this->assertSame($o->id, $f->quote_id);
        $this->assertSame('geaccepteerd', $o->fresh()->status);
        $this->assertSame(240.0, $f->total());

        // Nummers lopen door.
        $this->assertSame('F'.now()->year.'-002', Document::nextNumber('factuur'));

        // Betaald zetten; daarna mag een factuur niet meer weg.
        $this->actingAs($u)->post("/beheer/facturen/{$f->id}/status", ['status' => 'betaald'])->assertRedirect();
        $this->assertNotNull($f->fresh()->paid_at);
        $this->actingAs($u)->delete("/beheer/facturen/{$f->id}")->assertSessionHasErrors();
        $this->assertNotNull(Document::find($f->id));
        $this->actingAs($u)->get('/beheer/facturen')->assertOk()->assertSee($f->number);
        $this->actingAs($u)->get('/beheer/facturen?soort=offerte')->assertOk()->assertSee('O2027-001');
    }

    public function test_factuur_met_btw_rekent_het_btw_deel_uit(): void
    {
        config(['site.documents_enabled' => true]);
        Setting::put('iban', 'NL00BANK0123456789');
        $this->actingAs($this->admin())->post('/beheer/facturen', [
            'type' => 'factuur', 'customer_name' => 'Jan', 'date' => now()->format('Y-m-d'), 'vat_rate' => '21',
            'lines' => [['description' => 'Loveshoot', 'qty' => 1, 'price' => '242']],
        ])->assertRedirect();
        $f = Document::firstOrFail();
        $this->assertSame(42.0, $f->vatAmount());
        $this->actingAs($this->admin())->get("/beheer/facturen/{$f->id}")->assertSee('€ 200,00')->assertSee('€ 42,00')->assertSee('NL00BANK0123456789');
        $this->actingAs($this->admin())->get("/beheer/facturen/{$f->id}/bewerken")->assertOk();

        $this->actingAs($this->admin())->post('/beheer/facturen', ['type' => 'factuur', 'customer_name' => 'Leeg', 'date' => now()->format('Y-m-d'), 'vat_rate' => '0',
            'lines' => [['description' => '', 'qty' => 1, 'price' => '']]])->assertSessionHasErrors('lines');
    }

    public function test_facturen_vereisen_inloggen(): void
    {
        $this->get('/beheer/facturen')->assertRedirect('/beheer/login');
    }
}
