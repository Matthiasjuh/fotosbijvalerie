<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\User;
use App\Support\SiteLock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Matthias, 30-12-2026: slot op de site, Valerie haalt het er zelf af in het beheer. */
class SiteLockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_slot_staat_standaard_aan_buiten_de_tests(): void
    {
        config(['site.defaults.site_locked' => '1']);
        $this->assertTrue(SiteLock::on());
    }

    public function test_op_slot_ziet_bezoeker_de_binnenkort_pagina_op_elke_pagina(): void
    {
        SiteLock::set(true);
        foreach (['/', '/aanbod', '/blog', '/contact'] as $p) {
            $this->get($p)->assertOk()->assertSee('Er wordt iets moois ontwikkeld')->assertDontSee('Over mij')->assertHeader('X-Robots-Tag', 'noindex');
        }
        $this->post('/contact', ['name' => 'x'])->assertSee('Er wordt iets moois ontwikkeld');
        $this->assertSame(0, PageView::count());
    }

    public function test_beheer_en_ingelogd_blijven_open(): void
    {
        SiteLock::set(true);
        $this->get('/beheer/login')->assertOk()->assertDontSee('Er wordt iets moois ontwikkeld');
        $u = User::first();
        $this->actingAs($u)->get('/')->assertOk()->assertDontSee('Er wordt iets moois ontwikkeld')->assertSee('Je site staat op slot');
        $this->actingAs($u)->get('/beheer')->assertOk()->assertSee('Haal het slot eraf');
    }

    public function test_valerie_haalt_slot_eraf_en_zet_het_terug(): void
    {
        SiteLock::set(true);
        $u = User::first();
        $this->actingAs($u)->from('/beheer')->post('/beheer/slot', ['on' => 0])->assertRedirect('/beheer');
        $this->assertFalse(SiteLock::on());
        auth()->logout();
        $this->get('/')->assertOk()->assertDontSee('Er wordt iets moois ontwikkeld');

        $this->actingAs($u)->post('/beheer/slot', ['on' => 1]);
        $this->assertTrue(SiteLock::on());
        auth()->logout();
        $this->get('/')->assertSee('Er wordt iets moois ontwikkeld');
        $this->post('/beheer/slot', ['on' => 0])->assertRedirect('/beheer/login');
        $this->assertTrue(SiteLock::on());
    }

    public function test_tekst_van_slotpagina_is_aan_te_passen(): void
    {
        SiteLock::set(true);
        \App\Models\Setting::put('lock_title', 'Bijna klaar hoor');
        $this->get('/')->assertSee('Bijna klaar hoor');
        $this->actingAs(User::first())->get('/beheer/teksten')->assertSee('Slot (binnenkort-pagina)');
    }
}
