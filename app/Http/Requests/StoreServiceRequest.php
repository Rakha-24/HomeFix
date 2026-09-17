<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+\-\s().]{7,}$/'],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'in:morning,afternoon,evening'],
            'service_area' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'details' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone number is not in a valid format.',
            'attachment.mimes' => 'The file must be a JPG, PNG, or PDF document.',
            'attachment.max' => 'The file must not be larger than 5MB.',
            'preferred_date.after_or_equal' => 'The preferred date must be today or a future date.',
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'email' => 'email address',
            'phone' => 'phone number',
            'service_id' => 'service type',
            'preferred_date' => 'preferred date',
            'preferred_time' => 'preferred time',
            'service_area' => 'service area',
            'address' => 'property address',
            'details' => 'additional details',
            'attachment' => 'photo or document',
        ];
    }
}
