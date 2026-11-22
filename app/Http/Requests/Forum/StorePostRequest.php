<?php

namespace App\Http\Requests\Forum;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:3', 'max:10000'],
        ];
    }

    /**
     * Custom German error messages in PlauderStübchen tone.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Bitte schreibe zuerst eine kurze Wortmeldung in das Feld.',
            'body.min' => 'Deine Wortmeldung sollte mindestens 3 Zeichen lang sein.',
        ];
    }
}
