@extends('errors.layout')

@section('code', '403')
@section('title', 'Hierfür fehlt dir gerade der Schlüssel')
@section('accent', 'terracotta')
@section('eyebrow', 'Zugriff nicht gestattet')
@section('heading', 'Hierfür fehlt dir gerade der Schlüssel')

@section('icon')
    <x-icons.lock-closed class="w-9 h-9" />
@endsection

@section('message')
    Diesen Bereich oder diese Aktion darfst du aktuell leider nicht ausführen – zum Beispiel,
    weil sie nur für die eigene Wortmeldung, eine offene Plauschrunde oder die Begleitung des Stübchens gedacht ist.
@endsection
