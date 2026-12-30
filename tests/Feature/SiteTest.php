<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Shoot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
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

    public function test_publieke_paginas_tonen_prijzen_letterlijk(): void
    {
        $this->get('/')->assertOk()->assertSee('Valerie fotografie')->assertSee('Loveshoot')
            ->assertDontSee('Echte momenten in zacht')->assertDontSee('hoi!');
        foreach (['/over-mij', '/trouwen', '/portfolio', '/contact', '/kennismaken', '/aanbod'] as $url) {
            $this->get($url)->assertOk()->assertSee('aria-controls="menu"', false);
        }
        $this->get('/over-mij')->assertSee('<figcaption>Valerie</figcaption>', false);
        $this->get('/contact?shoot=Gezinsshoot')->assertSee('<option selected>Gezinsshoot</option>', false);
        $this->get('/aanbod')->assertOk()
            ->assertSee('Loveshoot')->assertSee('€225,-', false)->assertSee('€250,-', false)->assertSee('€ 225,-', false)
            ->assertSee('Extra persoon 7.50,-')
            ->assertSee('Boek je een zwangerschaps shoot en een Newborn shoot samen, dan krijg je 10% korting op de Newborn lifestyle fotoshoot.');
        $this->get('/blog')->assertOk();
        $this->get('/blog/'.Post::where('slug', 'wat-trek-je-aan-tijdens-een-gezinsshoot')->first()->slug)->assertOk()->assertSee('Textuur maakt het verschil');
        $this->get('/algemene-voorwaarden')->assertOk()->assertSee('Auteursrecht en gebruik');
    }

    public function test_contactformulier_slaat_aanvraag_op(): void
    {
        $this->post('/contact', ['name' => 'Sanne de Vries', 'email' => 'sanne@example.com', 'shoot' => 'Gezinsshoot', 'message' => 'Hoi!'])
            ->assertRedirect('/contact');
        $this->get('/contact')->assertSee('Dank je wel, Sanne');
        $this->assertDatabaseHas('inquiries', ['email' => 'sanne@example.com', 'shoot' => 'Gezinsshoot']);
        $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'website' => 'spam']);
        $this->assertSame(1, Inquiry::count());
    }

    public function test_beheer_vereist_inloggen(): void
    {
        $this->get('/beheer')->assertRedirect('/beheer/login');
        $this->get('/beheer/teksten')->assertRedirect('/beheer/login');
    }

    public function test_alle_beheerpaginas_laden(): void
    {
        $u = $this->admin();
        foreach (['/beheer', '/beheer/teksten', '/beheer/voorwaarden', '/beheer/shoots', '/beheer/shoots/create', '/beheer/shoots/1/edit',
            '/beheer/posts', '/beheer/posts/create', '/beheer/posts/1/edit', '/beheer/fotos', '/beheer/aanvragen', '/beheer/account', '/beheer/facturen', '/beheer/facturen/nieuw', '/beheer/facturen/nieuw?soort=offerte'] as $url) {
            $this->actingAs($u)->get($url)->assertOk();
        }
    }

    public function test_teksten_aanpassen_komt_op_site(): void
    {
        $this->actingAs($this->admin())->post('/beheer/teksten', ['about_title' => 'Nieuwe titel van Valerie', 'site_name' => 'Valerie Test', 'email' => 'v@example.com'])->assertRedirect();
        $this->get('/over-mij')->assertSee('Nieuwe titel van Valerie')->assertSee('v@example.com')->assertSee('Valerie Test');

        $this->actingAs($this->admin())->post('/beheer/teksten', ['upload_logo' => UploadedFile::fake()->image('logo.png', 400, 120)])->assertRedirect();
        $logo = Setting::get('logo');
        $this->assertStringEndsWith('.png', $logo);
        Storage::disk('public')->assertExists($logo);
        $this->get('/')->assertSee(img($logo), false);
    }

    public function test_shoot_toevoegen_wijzigen_verwijderen(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->post('/beheer/shoots', ['name' => 'Kerstshoot', 'price' => '€95,-', 'features' => "20 minuten\n10 foto's", 'active' => 1,
            'image_file' => UploadedFile::fake()->image('kerst.jpg', 3000, 2000)])->assertRedirect('/beheer/shoots');
        $s = Shoot::where('name', 'Kerstshoot')->firstOrFail();
        Storage::disk('public')->assertExists($s->image);
        [$w] = getimagesizefromstring(Storage::disk('public')->get($s->image));
        $this->assertSame(2000, $w);
        $this->get('/aanbod')->assertSee('Kerstshoot')->assertSee('€95,-', false);
        $this->actingAs($u)->put("/beheer/shoots/{$s->id}", ['name' => 'Kerstshoot', 'price' => '€95,-'])->assertRedirect();
        $this->get('/aanbod')->assertDontSee('Kerstshoot');
        $this->actingAs($u)->delete("/beheer/shoots/{$s->id}")->assertRedirect();
        $this->assertNull(Shoot::find($s->id));
    }

    public function test_blog_en_fotos_beheren(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->post('/beheer/posts', ['title' => 'Mijn eerste blog', 'body' => "Hallo **iedereen**\n\n<script>x</script>", 'published' => 1])->assertRedirect();
        $p = Post::where('title', 'Mijn eerste blog')->firstOrFail();
        $this->get('/blog/'.$p->slug)->assertOk()->assertSee('<strong>iedereen</strong>', false)->assertDontSee('<script>x</script>', false);
        $this->actingAs($u)->post('/beheer/posts/upload', ['file' => UploadedFile::fake()->image('a.jpg')])->assertOk()->assertJsonStructure(['url']);

        $n = Photo::count();
        $this->actingAs($u)->post('/beheer/fotos', ['category' => 'Newborn', 'files' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')]])->assertRedirect();
        $this->assertSame($n + 2, Photo::count());
        $ph = Photo::latest('id')->first();
        $this->actingAs($u)->put("/beheer/fotos/{$ph->id}", ['category' => 'Gezin', 'in_portfolio' => 1])->assertRedirect();
        $this->assertSame('Gezin', $ph->fresh()->category);
    }

    public function test_voorwaarden_en_wachtwoord(): void
    {
        $u = $this->admin();
        $this->actingAs($u)->post('/beheer/voorwaarden', ['terms' => "## Nieuw kopje\n\nTekst"])->assertRedirect();
        $this->get('/algemene-voorwaarden')->assertSee('Nieuw kopje');
        $this->assertSame("## Nieuw kopje\n\nTekst", Setting::get('terms'));
    }
}
