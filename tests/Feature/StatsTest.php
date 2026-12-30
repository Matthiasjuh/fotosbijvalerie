<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Matthias, 30-12-2026: simpele statistiekenpagina, eigen teller zonder cookies of externe trackers. */
class StatsTest extends TestCase
{
    use RefreshDatabase;

    private const UA = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Safari/604.1';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_bezoek_telt_een_keer_per_bezoeker_per_dag_met_herkomst(): void
    {
        $this->withHeaders(['User-Agent' => self::UA, 'Referer' => 'https://l.instagram.com/?u=x'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => self::UA, 'Referer' => 'http://localhost/'])->get('/aanbod')->assertOk();

        $this->assertSame(2, PageView::count());
        $this->assertSame(1, PageView::distinct()->count('visitor'));
        $this->assertSame(['instagram.com', null], PageView::orderBy('id')->pluck('referrer')->all());
        $this->assertTrue((bool) PageView::first()->mobile);
        $this->assertSame(PageView::today(), substr((string) PageView::first()->day, 0, 10));
    }

    public function test_bots_beheer_ingelogd_en_fouten_tellen_niet(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->get('/');
        $this->withHeaders(['User-Agent' => ''])->get('/');
        $this->withHeaders(['User-Agent' => self::UA])->get('/beheer/login');
        $this->withHeaders(['User-Agent' => self::UA])->get('/bestaat-niet');
        $this->withHeaders(['User-Agent' => self::UA, 'Sec-Purpose' => 'prefetch'])->get('/');
        $this->actingAs(User::first())->withHeaders(['User-Agent' => self::UA])->get('/');

        $this->assertSame(0, PageView::count());
    }

    public function test_bezoek_zet_geen_eigen_cookie(): void
    {
        $r = $this->withHeaders(['User-Agent' => self::UA])->get('/');
        $names = array_map(fn ($c) => $c->getName(), $r->headers->getCookies());
        $this->assertEmpty(array_filter($names, fn ($n) => ! in_array($n, ['XSRF-TOKEN', config('session.cookie')], true)));
    }

    public function test_statistiekenpagina_toont_per_dag_paginas_en_herkomst(): void
    {
        $today = PageView::today();
        $yesterday = now('Europe/Amsterdam')->subDay()->toDateString();
        foreach ([['a', $today, '/', 'instagram.com'], ['a', $today, '/aanbod', null], ['b', $today, '/', 'google.com'], ['c', $yesterday, '/blog', null]] as [$v, $d, $p, $ref]) {
            PageView::create(['visitor' => str_pad($v, 16, '0'), 'day' => $d, 'path' => $p, 'referrer' => $ref]);
        }

        $this->get('/beheer/statistieken')->assertRedirect('/beheer/login');

        $r = $this->actingAs(User::first())->get('/beheer/statistieken?dagen=7')->assertOk();
        $r->assertViewHas('today', 2);
        $r->assertViewHas('visitors', 3);
        $r->assertViewHas('views', 4);
        $r->assertViewHas('pages', fn ($p) => $p->first()->path === '/' && (int) $p->first()->views === 2);
        $r->assertSee('Instagram')->assertSee('Google')->assertSee('Direct (adres getypt');
        $this->actingAs(User::first())->get('/beheer/statistieken?dagen=365')->assertOk()->assertSee('bezoekers in een jaar');
        $this->actingAs(User::first())->get('/beheer')->assertSee('Statistieken');
    }
}
