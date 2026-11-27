@extends('errors.layout')

@section('code', isset($exception) && method_exists($exception, 'getStatusCode') ? (string) $exception->getStatusCode() : '5xx')
@section('minimal', '1')
@section('title', 'Im Stübchen hakt es gerade kurz')
@section('accent', 'terracotta')
@section('eyebrow', 'Unerwarteter Fehler hinter den Kulissen')
@section('heading', 'Im Stübchen hakt es gerade kurz')

@section('icon')
    <x-icons.exclamation-triangle class="w-9 h-9" />
@endsection

@section('message')
    Entschuldige bitte – hinter den Kulissen ist gerade eine kleine Störung aufgetreten.
    Du hast nichts falsch gemacht. Versuche es in ein paar Minuten einfach noch einmal.
@endsection
