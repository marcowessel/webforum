@extends('errors.layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? (string) $exception->getStatusCode() : '4xx')
@section('title', 'Diese Anfrage konnte nicht verarbeitet werden')
@section('accent', 'amber')
@section('eyebrow', 'Kleiner Hinweis aus dem Stübchen')
@section('heading', 'Hier hat etwas nicht ganz geklappt')

@section('icon')
    <x-icons.exclamation-triangle class="w-9 h-9" />
@endsection

@section('message')
    Diese Anfrage konnte im PlauderStübchen leider nicht verarbeitet werden.
    Kehre einfach zur Übersicht zurück und probiere es in Ruhe noch einmal.
@endsection
