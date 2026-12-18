@extends('layouts.public')
@section('title',$article['title'].' | TCMG')
@section('body_class','tcmg-article')
@section('content')
<section class="page-hero"><div class="container"><div class="eyebrow">المكتبة القانونية</div><h1>{{ $article['title'] }}</h1><p>{{ $article['date'] }} · {{ $article['author'] }}</p></div></section>
<section class="page-content"><div class="container article-detail"><img class="cover" src="{{ is_file(public_path('images/site/'.$article['image_file'])) ? asset('images/site/'.$article['image_file']) : $article['image'] }}" alt="{{ $article['title'] }}"><div class="meta">{{ $article['date'] }} &nbsp; | &nbsp; {{ $article['author'] }}</div><p>{{ $article['excerpt'] }}</p>@foreach($article['body'] as $section)<h2>{{ $section['title'] }}</h2><p>{{ $section['text'] }}</p>@endforeach<p>للحصول على استشارة بشأن حالتك، تواصل مع فريق TCMG لمناقشة التفاصيل والمستندات ذات الصلة.</p><a class="btn" href="{{ route('public.home') }}#contact">احجز استشارة قانونية ←</a></div></section>
@endsection
