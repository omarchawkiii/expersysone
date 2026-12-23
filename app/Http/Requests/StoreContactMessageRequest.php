<?php

namespace App\Http\Requests;

use App\Models\ContactMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    protected $errorBag = 'contact';

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(ContactMessage::TYPES)],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:5000'],
            // Honeypot: real visitors never see this field.
            'website' => ['prohibited'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return url()->previous().'#contact-form';
    }
}
