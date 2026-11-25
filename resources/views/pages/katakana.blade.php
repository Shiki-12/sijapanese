@extends('layouts.app')

@section('title', 'Katakana - SIJapanese')

@section('content')
  @include('partials.kana-page', [
    'type' => 'katakana',
    'title' => 'Katakana',
    'glyph' => 'ア',
    'subtitle' => 'Tabel aksara fonetik kata serapan, nama asing, dan onomatopoeia.',
  ])
@endsection
