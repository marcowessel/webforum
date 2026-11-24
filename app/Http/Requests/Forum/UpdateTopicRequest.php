<?php

namespace App\Http\Requests\Forum;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTopicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'body' => ['required', 'string', 'min:10', 'max:10000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Bitte gib deiner Plauschrunde eine kurze Überschrift.',
            'title.min' => 'Die Überschrift sollte mindestens 5 Zeichen lang sein.',
            'title.max' => 'Die Überschrift darf höchstens 160 Zeichen lang sein.',
            'body.required' => 'Bitte schreibe ein paar einleitende Worte für deine Runde.',
            'body.min' => 'Dein Beitrag sollte mindestens 10 Zeichen lang sein.',
        ];
    }
}
