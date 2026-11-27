@extends('errors.layout')

@section('code', '404')
@section('title', 'Dieser Platz ist leider leer')
@section('accent', 'amber')
@section('eyebrow', 'Seite oder Plauschrunde nicht gefunden')
@section('heading', 'Dieser Platz ist leider leer')

@section('icon')
    <x-icons.search class="w-9 h-9" />
@endsection

@section('message')
    Die gesuchte Seite, der Plaudertisch oder diese Plauschrunde konnte leider nicht gefunden werden.
    Vielleicht wurde etwas umgeräumt oder in der Internetadresse hat sich ein kleiner Tippfehler eingeschlichen.
@endsection
