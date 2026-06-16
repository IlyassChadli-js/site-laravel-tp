@extends('layouts.app')
@section('title', 'Liste des articles')
@section('content')
 <h1>Liste des articles</h1>
 @if(empty($articles))
 <p>Aucun article trouvé.</p>
 @else
 <ul>
 @foreach ($articles as $index => $article)
 <li>
 <a href="/articles/{{ $index + 1 }}">{{ $article }}</a>
 </li>
 @endforeach
 </ul>
 @endif
@endsection
