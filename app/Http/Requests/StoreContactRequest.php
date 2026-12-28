<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** As mensagens seguem o idioma da página de onde veio o formulário. */
    protected function prepareForValidation(): void
    {
        if ($this->input('idioma') === 'en') {
            app()->setLocale('en');
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('Preencha este campo.'),
            'email.email' => __('Confira o e-mail. Exemplo: nome@exemplo.com.'),
            'message.min' => __('Escreva pelo menos 10 caracteres.'),
            'max' => __('O texto passou do limite de :max caracteres.'),
        ];
    }
}
