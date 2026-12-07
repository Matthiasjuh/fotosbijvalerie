@extends('admin.layout')
@section('title', $post->exists ? $post->title : 'Nieuw bericht')
@section('content')
<div class="top"><div><h1>{{ $post->exists ? 'Bericht bewerken' : 'Nieuw bericht' }}</h1><p><a href="{{ route('admin.posts.index') }}">← Terug naar de blog</a></p></div></div>
<form method="post" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="card">
 @csrf @if($post->exists) @method('PUT') @endif
 <label>Titel<input name="title" value="{{ old('title', $post->title) }}" required></label>
 <div class="grid2">
  <label>Categorie <small>Bijvoorbeeld Gezinsshoot of Tips</small><input name="category" value="{{ old('category', $post->category) }}" list="cats"></label>
  <label>Publicatiedatum <small>In de toekomst = wordt dan pas zichtbaar</small><input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"></label>
 </div>
 <datalist id="cats">@foreach(config('site.categories') as $c)<option value="{{ $c }}">@endforeach<option value="Tips"><option value="Achter de schermen"></datalist>
 <label>Korte samenvatting <small>Staat op de blogkaart, 1 à 2 zinnen</small><textarea name="excerpt" rows="2">{{ old('excerpt', $post->excerpt) }}</textarea></label>
 <label>Omslagfoto<div class="current"><img id="pv" src="{{ img($post->image) }}" alt="" @if(! $post->image) hidden @endif><input type="file" name="image_file" accept="image/*" data-preview="pv"></div></label>
 <div class="help">Lege regel = nieuwe alinea. <code>## Kopje</code> voor een tussenkop, <code>**vet**</code>, <code>*schuin*</code>, <code>&gt; citaat</code>. Een foto in de tekst? Klik op <b>Foto in tekst</b>, dan wordt hij op de plek van je cursor gezet.</div>
 <label>Tekst<textarea class="big" name="body" id="body">{{ old('body', $post->body) }}</textarea></label>
 <p><label class="btn line sm" style="display:inline-flex;margin:0">Foto in tekst<input type="file" accept="image/*" id="inline" hidden></label> <span id="upst" style="color:var(--muted);font-size:14px"></span></p>
 <label class="check"><input type="checkbox" name="published" value="1" @checked(old('published', $post->published))> Publiceren op de website</label>
 <div class="bar"><button class="btn">Opslaan</button><a class="btn line" href="{{ route('admin.posts.index') }}">Annuleren</a></div>
</form>
@push('scripts')
<script>
document.getElementById('inline').addEventListener('change',async e=>{const f=e.target.files[0];if(!f)return;const st=document.getElementById('upst');st.textContent='Foto uploaden...';
 const fd=new FormData();fd.append('file',f);fd.append('_token','{{ csrf_token() }}');
 try{const r=await fetch('{{ route('admin.posts.upload') }}',{method:'POST',body:fd,headers:{'Accept':'application/json'}});if(!r.ok)throw 0;const j=await r.json();
  const t=document.getElementById('body'),p=t.selectionStart??t.value.length,ins='\n\n![foto]('+j.url+')\n\n';t.value=t.value.slice(0,p)+ins+t.value.slice(p);st.textContent='Foto toegevoegd aan de tekst.'}catch(_){st.textContent='Uploaden lukte niet, probeer het nog eens.'}
 e.target.value=''});
</script>
@endpush
@endsection
