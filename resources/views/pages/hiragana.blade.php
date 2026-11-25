@extends('layouts.app')

@section('title', 'Hiragana - SIJapanese')

@section('content')
  @include('partials.kana-page', [
    'type' => 'hiragana',
    'title' => 'Hiragana',
    'glyph' => 'あ',
    'subtitle' => 'Tabel aksara fonetik fonem dasar, dakuten, handakuten, dan yōon.',
  ])
@endsection
