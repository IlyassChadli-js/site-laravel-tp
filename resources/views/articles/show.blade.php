@extends('layouts.app')
@section('title', $article)
@section('content')
 @if($article !== 'Article non trouvé')
 <h1>{{ $article }}</h1>
 <p>Contenu pour {{ $article }}</p>
 @else
 <p>{{ $article }}</p>
 @endif
 <a href="/" style="display: inline-block; padding: 8px 12px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">
 Retour à la liste
 </a>
@endsection
