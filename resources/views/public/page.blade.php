@extends('layouts.public')
@section('title', $page['title'].' | TCMG')
@section('content')
<section class="page-hero"><div class="container"><div class="eyebrow">{{ $page['eyebrow'] }}</div><h1>{{ $page['title'] }}</h1><p>{{ $page['intro'] }}</p><a class="btn" href="{{ route('public.home') }}#contact">تواصل مع فريقنا ←</a></div></section>
<section class="page-content"><div class="container">@foreach($page['sections'] as $section)<div class="content-section"><h2>{{ $section['title'] }}</h2>@if(isset($section['text']))<p>{{ $section['text'] }}</p>@endif @if(isset($section['items']))<ul>@foreach($section['items'] as $item)<li>{{ $item }}</li>@endforeach</ul>@endif</div>@endforeach</div></section>
<section class="feature-band"><div class="container"><div><h2>هل تحتاج إلى استشارة قانونية؟</h2><p>تحدث مع محامٍ متخصص لمناقشة موقفك.</p></div><a class="btn" href="{{ route('public.home') }}#contact">احجز استشارتك ←</a></div></section>
@endsection
