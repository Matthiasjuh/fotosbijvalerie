@extends('admin.layout')
@section('title', 'Statistieken')
@section('content')
<div class="top"><div><h1>Statistieken</h1><p>Hoeveel mensen je website bekijken. Zonder cookies en zonder externe trackers, dus je hebt geen cookiebanner nodig. Zoekmachines en bots tellen niet mee, en je eigen bezoeken als je bent ingelogd ook niet.</p></div></div>
<div class="tabs">@foreach($periods as $n => $label)<a href="{{ route('admin.stats', ['dagen' => $n]) }}" class="{{ $days === $n ? 'on' : '' }}">{{ $label }}</a>@endforeach</div>
<div class="stats">
 <div class="stat"><b>{{ $today }}</b><span>bezoekers vandaag</span></div>
 <div class="stat"><b>{{ $visitors }}</b><span>bezoekers in {{ $periods[$days] === 'Jaar' ? 'een jaar' : $periods[$days] }}</span></div>
 <div class="stat"><b>{{ $views }}</b><span>bekeken pagina's</span></div>
 <div class="stat"><b>{{ $mobilePct }}%</b><span>op een telefoon</span></div>
</div>
<div class="card">
 <h2>Bezoekers per dag</h2>
 @if($visitors === 0)
  <p style="color:var(--muted)">Nog geen bezoekers in deze periode. Zodra iemand je site bekijkt, zie je het hier.</p>
 @else
 <div class="chart" role="img" aria-label="Bezoekers per dag">
  @foreach($series as $s)
   <div class="bar" title="{{ $s['day']->translatedFormat('l j F') }}: {{ $s['visitors'] }} bezoekers, {{ $s['views'] }} pagina's"><i style="height:{{ max($s['visitors'] ? 3 : 0, round($s['visitors'] / $max * 100)) }}%"></i></div>
  @endforeach
 </div>
 <div class="chart-x"><span>{{ $series[0]['day']->translatedFormat('j M') }}</span><span>vandaag</span></div>
 @endif
 @if($days <= 30)
 <table class="tbl"><thead><tr><th>Dag</th><th>Bezoekers</th><th>Pagina's</th></tr></thead><tbody>
  @foreach(array_reverse($series) as $s)<tr><td>{{ $s['day']->translatedFormat('D j F') }}</td><td>{{ $s['visitors'] }}</td><td>{{ $s['views'] }}</td></tr>@endforeach
 </tbody></table>
 @endif
</div>
<div class="grid2">
 <div class="card">
  <h2>Meest bekeken pagina's</h2>
  @forelse($pages as $p)<div class="row"><div class="t"><b>{{ ['/' => 'Home', '/over-mij' => 'Over mij', '/portfolio' => 'Portfolio', '/blog' => 'Blog', '/trouwen' => 'Trouwen', '/aanbod' => 'Aanbod', '/kennismaken' => 'Plan een kennismaking', '/contact' => 'Contact', '/algemene-voorwaarden' => 'Algemene voorwaarden'][$p->path] ?? $p->path }}</b><span>{{ $p->visitors }} bezoekers</span></div><b>{{ $p->views }}×</b></div>
  @empty<p style="color:var(--muted)">Nog niets.</p>@endforelse
 </div>
 <div class="card">
  <h2>Waar bezoekers vandaan komen</h2>
  @forelse($sources as $s)<div class="row"><div class="t"><b>{{ \App\Models\PageView::referrerLabel($s->referrer) }}</b></div><b>{{ $s->visitors }}</b></div>
  @empty<p style="color:var(--muted)">Nog niets.</p>@endforelse
 </div>
</div>
@endsection
