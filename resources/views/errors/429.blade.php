@extends('errors.layout')

@section('code', '429')
@section('title', 'Kurze Verschnaufpause im Stübchen')
@section('accent', 'amber')
@section('eyebrow', 'Zu viele Anfragen hintereinander')
@section('heading', 'Kurze Verschnaufpause im Stübchen')

@section('icon')
    <x-icons.clock class="w-9 h-9" />
@endsection

@section('message')
    Es wurden gerade sehr viele Anfragen kurz hintereinander geschickt.
    Warte bitte einen kleinen Moment und probiere es gleich in Ruhe noch einmal.
@endsection

@section('primary_action')
    <button type="button" onclick="window.location.reload()"
        class="btn-3d btn-3d-sage px-6 py-3.5 min-h-[56px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 cursor-pointer">
        <x-icons.arrow-path class="w-6 h-6" />
        <span>Gleich noch einmal probieren</span>
    </button>
@endsection
