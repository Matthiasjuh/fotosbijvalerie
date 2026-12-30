@extends('admin.layout')
@section('title', ($doc->exists ? $doc->label().' '.$doc->number : 'Nieuwe '.($doc->type === 'factuur' ? 'factuur' : 'offerte')))
@section('content')
@php($lines = old('lines', $doc->lines ?: [['description' => '', 'qty' => 1, 'price' => '']]))
<div class="top"><div><h1>{{ $doc->exists ? $doc->label().' '.$doc->number.' bewerken' : 'Nieuwe '.$doc->type }}</h1><p>Bedragen zijn inclusief btw, net als op je website.</p></div></div>
<form method="post" action="{{ $doc->exists ? route('admin.documents.update', $doc) : route('admin.documents.store') }}">
 @csrf @if($doc->exists) @method('PUT') @endif
 <input type="hidden" name="type" value="{{ $doc->type }}">
 <input type="hidden" name="inquiry_id" value="{{ old('inquiry_id', $doc->inquiry_id) }}">
 <div class="card">
  <h2>Klant</h2>
  <div class="grid2">
   <label>Naam<input name="customer_name" value="{{ old('customer_name', $doc->customer_name) }}" required></label>
   <label>E-mailadres <small>(optioneel)</small><input name="customer_email" type="email" value="{{ old('customer_email', $doc->customer_email) }}"></label>
  </div>
  <label>Adres <small>(optioneel: straat, postcode en plaats)</small><textarea name="customer_address" rows="3" style="min-height:90px">{{ old('customer_address', $doc->customer_address) }}</textarea></label>
 </div>
 <div class="card">
  <h2>Gegevens</h2>
  <div class="grid3">
   <label>Datum<input type="date" name="date" value="{{ old('date', optional($doc->date)->format('Y-m-d')) }}" required></label>
   <label>{{ $doc->type === 'factuur' ? 'Betalen vóór' : 'Geldig tot' }}<input type="date" name="due_date" value="{{ old('due_date', optional($doc->due_date)->format('Y-m-d')) }}"></label>
   <label>Btw<select name="vat_rate">
    @foreach(['0' => 'Geen btw (kleineondernemersregeling)', '21' => '21% (zit in de prijs)', '9' => '9% (zit in de prijs)'] as $v => $l)<option value="{{ $v }}" @selected((string) old('vat_rate', $doc->vat_rate) === (string) $v)>{{ $l }}</option>@endforeach
   </select></label>
  </div>
 </div>
 <div class="card">
  <h2>Regels</h2>
  @if($shoots->count())
  <p class="help" style="margin-bottom:12px">Snel toevoegen:
   @foreach($shoots as $s)<button type="button" class="chip" data-add="{{ $s->name }}" data-price="{{ number_format($s->amount(), 2, ',', '') }}">{{ $s->name }}</button>@endforeach
   <button type="button" class="chip" data-add="Extra persoon" data-price="7,50">Extra persoon</button>
  </p>
  @endif
  <div class="lines" id="lines">
   <div class="lh"><span>Omschrijving</span><span>Aantal</span><span>Prijs per stuk</span><span></span></div>
   @foreach($lines as $i => $l)
   <div class="ln">
    <input name="lines[{{ $i }}][description]" value="{{ $l['description'] ?? '' }}" placeholder="Bijvoorbeeld: Gezinsshoot" aria-label="Omschrijving">
    <input name="lines[{{ $i }}][qty]" value="{{ $l['qty'] ?? 1 }}" inputmode="decimal" aria-label="Aantal">
    <input name="lines[{{ $i }}][price]" value="{{ is_numeric($l['price'] ?? null) ? number_format((float) $l['price'], 2, ',', '') : ($l['price'] ?? '') }}" inputmode="decimal" placeholder="0,00" aria-label="Prijs">
    <button type="button" class="btn sm del" data-del aria-label="Regel weghalen">×</button>
   </div>
   @endforeach
  </div>
  <p><button type="button" class="btn sm line" id="addline">+ Regel toevoegen</button> <span class="hint">Korting? Zet er een min voor, bijvoorbeeld -25.</span></p>
  <p class="total">Totaal: <b id="tot">€ 0,00</b></p>
 </div>
 <div class="card">
  <h2>Opmerking <small style="font:400 14px Jost">(optioneel, komt op het document)</small></h2>
  <textarea name="notes" rows="3">{{ old('notes', $doc->notes) }}</textarea>
 </div>
 <div class="bar"><button class="btn">Opslaan</button><a class="btn line" href="{{ $doc->exists ? route('admin.documents.show', $doc) : route('admin.documents.index', ['soort' => $doc->type]) }}">Annuleren</a></div>
</form>
@endsection
@push('scripts')
<script>
(()=>{const box=document.getElementById('lines');let n=box.querySelectorAll('.ln').length;
const num=v=>{v=String(v||'').replace(/[^\d,.-]/g,'');if(v.includes(',')&&v.includes('.'))v=v.replace(/\./g,'');return parseFloat(v.replace(',','.'))||0};
const calc=()=>{let t=0;box.querySelectorAll('.ln').forEach(r=>{const i=r.querySelectorAll('input');t+=num(i[1].value||1)*num(i[2].value)});document.getElementById('tot').textContent='€ '+t.toLocaleString('nl-NL',{minimumFractionDigits:2,maximumFractionDigits:2})};
const add=(d='',p='')=>{const r=document.createElement('div');r.className='ln';r.innerHTML=`<input name="lines[${n}][description]" placeholder="Omschrijving" aria-label="Omschrijving"><input name="lines[${n}][qty]" value="1" inputmode="decimal" aria-label="Aantal"><input name="lines[${n}][price]" inputmode="decimal" placeholder="0,00" aria-label="Prijs"><button type="button" class="btn sm del" data-del aria-label="Regel weghalen">×</button>`;r.querySelectorAll('input')[0].value=d;r.querySelectorAll('input')[2].value=p;n++;box.appendChild(r);calc();return r};
document.getElementById('addline').onclick=()=>add().querySelector('input').focus();
document.querySelectorAll('[data-add]').forEach(b=>b.onclick=()=>{const empty=[...box.querySelectorAll('.ln')].find(r=>!r.querySelectorAll('input')[0].value&&!r.querySelectorAll('input')[2].value);if(empty){empty.querySelectorAll('input')[0].value=b.dataset.add;empty.querySelectorAll('input')[2].value=b.dataset.price;calc()}else add(b.dataset.add,b.dataset.price)});
box.addEventListener('click',e=>{if(e.target.matches('[data-del]')){if(box.querySelectorAll('.ln').length>1)e.target.closest('.ln').remove();else e.target.closest('.ln').querySelectorAll('input').forEach((i,k)=>i.value=k===1?1:'');calc()}});
box.addEventListener('input',calc);calc();})();
</script>
@endpush
