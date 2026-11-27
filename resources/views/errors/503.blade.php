@extends('errors.layout')

@section('code', '503')
@section('minimal', '1')
@section('title', 'Wir räumen gerade kurz auf')
@section('accent', 'sage')
@section('eyebrow', 'Kurze Wartungspause')
@section('heading', 'Wir räumen gerade kurz auf')

@section('icon')
    <x-icons.wrench class="w-9 h-9" />
@endsection

@section('message')
    Das PlauderStübchen macht gerade eine kurze Wartungspause und ist gleich wieder für dich da.
    Schau gerne in ein paar Minuten noch einmal vorbei.
@endsection

@section('primary_action')
    <button type="button" onclick="window.location.reload()"
        class="btn-3d btn-3d-sage px-6 py-3.5 min-h-[56px] rounded-2xl font-bold text-base inline-flex items-center gap-2.5 cursor-pointer">
        <x-icons.arrow-path class="w-6 h-6" />
        <span>Erneut prüfen</span>
    </button>
@endsection
