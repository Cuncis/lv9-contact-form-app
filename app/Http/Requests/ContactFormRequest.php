<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email:rfc,dns|max:255',
            'subject' => 'required|string|min:4|max:150',
            'body' => 'required|string|min:10|max:3000',
            // Honeypot field — bots fill it, humans leave it empty
            // If filled, we silently ignore (not a validation failure, just discard)
            'hp_field' => 'sometimes|max:0',

            // Optional file attachment: images, pdf, docs — max 5 MB
            'attachment' => [
                'nullable',
                'file',
                'max:5120', // 5 MB
                'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,txt,zip',
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.string' => 'Name must be a valid string.',
            'name.min' => 'Name must be at least :min characters.',
            'name.max' => 'Name cannot exceed :max characters.',

            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email cannot exceed :max characters.',

            'subject.required' => 'Please enter a subject for your message.',
            'subject.string' => 'Subject must be a valid string.',
            'subject.min' => 'Subject must be at least :min characters.',
            'subject.max' => 'Subject cannot exceed :max characters.',

            'body.required' => 'Please enter the message body.',
            'body.string' => 'Message body must be a valid string.',
            'body.min' => 'Message body must be at least :min characters.',
            'body.max' => 'Message body cannot exceed :max characters.',

            // No error message for hp_field — if it's filled, we just ignore the submission
        ];
    }

    // Strip honeypot before validated() is called
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        // Remove honeypot field from validated data
        unset($data['hp_field']);
        return $data;
    }
}
