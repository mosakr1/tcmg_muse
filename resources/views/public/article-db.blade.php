@extends('layouts.public-home-reference')
@section('title', $article->title)
@section('meta_description', $article->excerpt ?? $article->title)
@section('content')
@if(str_contains($article->body_html ?? '', 'Nav_nav__o8sSc'))
{!! $article->body_html !!}
@else
@include('public.partials.article-header')
<main>{!! $article->body_html !!}</main>
@include('public.partials.article-footer')
@endif
@endsection
