@extends('layouts.public-home-reference')
@section('title', $article->title)
@section('meta_description', $article->excerpt ?? $article->title)
@section('content')
@php $articleHtml = \App\Support\ArticleBody::withMeta($article->body_html, ($article->published_at ?? $article->created_at)?->format('Y-m-d'), $article->language); @endphp
@if(str_contains($articleHtml ?? '', 'Nav_nav__o8sSc'))
{!! $articleHtml !!}
@else
@include('public.partials.article-header')
<main>{!! $articleHtml !!}</main>
@include('public.partials.article-footer')
@endif
@endsection
