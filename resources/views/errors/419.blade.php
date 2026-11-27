@extends('errors.layout')

@section('code', '419')
@section('title', 'Deine kleine Pause war etwas zu lang')
@section('accent', 'amber')
@section('eyebrow', 'Sitzung aus Sicherheitsgründen abgelaufen')
@section('heading', 'Deine kleine Pause war etwas zu lang')

@section('icon')
    <x-icons.clock class="w-9 h-9" />
@endsection

@section('message')
    Aus Sicherheitsgründen ist dein Formular nach einer längeren Pause abgelaufen.
    Geh einfach einen Schritt zurück, lade die Seite kurz neu und schicke deinen Text in aller Ruhe noch einmal ab.
@endsection

@section('primary_action')
    <button type="button" onclick="window.location.reload()"
        class="btn-3d btn-3d-sage px-6 py-3.5 min-h-[56px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 cursor-pointer">
        <x-icons.arrow-path class="w-6 h-6" />
        <span>Seite neu laden</span>
    </button>
@endsection
