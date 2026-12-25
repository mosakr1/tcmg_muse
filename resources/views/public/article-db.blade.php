@extends('layouts.public-home-reference')
@section('title', $article->title)
@section('meta_description', $article->excerpt ?? $article->title)
@section('content')
{!! $article->body_html !!}
@endsection
