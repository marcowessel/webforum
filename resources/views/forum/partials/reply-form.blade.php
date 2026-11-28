@php
    $hasReplyErrors = ! old('_method') && old('form_context') !== 'new_topic' && $errors->has('body');
@endphp

@if ($topic->is_locked)
    <div id="schreibbereich" tabindex="-1" class="card-elevated rounded-3xl p-5 sm:p-6">
        <div class="box-recessed rounded-2xl p-4 text-ink font-bold">
            📚 Diese Plauschrunde liegt im Erinnerungsalbum und ist abgeschlossen – du kannst alle Beiträge jederzeit in Ruhe nachlesen.
        </div>
    </div>
@else
    <!-- Formular: Neue Wortmeldung verfassen -->
    <div id="schreibbereich" tabindex="-1"
        data-scroll-to-error="{{ $hasReplyErrors ? 'true' : 'false' }}"
        class="card-elevated rounded-3xl p-6 sm:p-8 border-t-8 border-t-sage flex flex-col gap-5">
        <h2 class="text-2xl sm:text-3xl font-bold text-ink">
            ✍️ Deine eigene Wortmeldung auf den Tisch legen
        </h2>

        @if (auth()->check())
            <div class="box-recessed rounded-2xl p-4 text-sm text-ink">
                🔒 <strong>Kleiner Sicherheitstipp:</strong> Bitte schreibe niemals deine private Telefonnummer, deine genaue Wohnadresse oder Kontodaten in eine öffentliche Wortmeldung.
            </div>

            <form method="POST" action="{{ route('posts.store', $topic) }}" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="form_context" value="reply" />
                @if ($hasReplyErrors)
                    <x-form-errors />
                @endif

                <label for="reply-textarea" class="font-bold text-ink text-lg">
                    Dein Text für diesen Plausch (in das dunklere Schreibfeld tippen):
                </label>
                <textarea id="reply-textarea" name="body" rows="4" required
                    placeholder="Hier klicken und ganz in Ruhe deine Gedanken eintippen..."
                    @if ($hasReplyErrors) aria-invalid="true" @endif
                    class="input-well w-full rounded-2xl p-4 font-bold leading-relaxed">{{ $hasReplyErrors ? old('body') : '' }}</textarea>

                <div id="reply-preview-box" class="hidden bg-sagelight border-2 border-sage rounded-2xl p-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-sagedark block mb-1">
                        👀 Vorschau – So sieht deine Wortmeldung gleich aus (noch nicht abgeschickt):
                    </span>
                    <p id="reply-preview-text" class="text-ink font-bold whitespace-pre-line"></p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <x-hint-bubble text="Zeigt dir vorab ganz unverbindlich, wie dein Text gleich auf dem Tisch aussehen wird – noch bevor andere ihn lesen können.">
                        <button type="button" onclick="window.PlauderStuebchen.toggleReplyPreview()"
                            class="btn-3d btn-3d-light px-5 py-3.5 rounded-2xl font-bold">
                            👀 Erst einmal in Ruhe anschauen (Vorschau)
                        </button>
                    </x-hint-bubble>

                    <button type="submit"
                        class="btn-3d btn-3d-sage px-6 py-4 rounded-2xl font-bold inline-flex items-center gap-3">
                        <span>📨 Wortmeldung jetzt veröffentlichen</span>
                    </button>
                </div>
            </form>
        @else
            <div class="box-recessed rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
                <p class="text-ink font-bold">
                    Möchtest du deine Gedanken mit an diesen Tisch legen? Melde dich einfach in 1 Schritt an.
                </p>
                <button type="button" onclick="window.PlauderStuebchen.openModal('auth-modal')"
                    class="btn-3d btn-3d-sage px-5 py-3 min-h-[54px] rounded-2xl font-bold inline-flex items-center gap-2.5">
                    <x-icons.door-enter class="w-6 h-6" />
                    <span>Ins Stübchen eintreten</span>
                </button>
            </div>
        @endif
    </div>
@endif
