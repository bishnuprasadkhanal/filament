<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|regex:/^([0-9\s\-\+]*)$/|min:10',
            'service_id' => 'nullable|exists:services,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'required|string',
            'consultation_type' => 'required|in:in-person,virtual,phone',
            'message' => 'required|string|max:500',
        ];
    }

    public function prepareForValidation()
    {
        $mergeData=[];
        $mergeData['status'] = 'pending';

        if($this->filled('service_id')){
            $serviceId = Service::whereUuid($this->service_id)->value('id') ?? null;
            $mergeData['service_id'] = $serviceId;
        }

        $this->merge($mergeData);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.min' => 'The name must be at least 2 characters.',
            'name.max' => 'The name may not be greater than 100 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'phone.required' => 'The phone field is required.',
            'phone.regex' => 'The phone format is invalid.',
            'phone.min' => 'The phone number must be at least 10 characters.',
            'service_id.exists' => 'The selected service is invalid.',
            'preferred_date.required' => 'The date field is required.',
            'preferred_date.date' => 'The date is not a valid date.',
            'preferred_date.after_or_equal' => 'The date must be today or later.',
            'preferred_time.required' => 'The time field is required.',
            'consultation_type.required' => 'The consultation type field is required.',
            'consultation_type.in' => 'The consultation type must be one of: in-person, virtual, phone.',
            'message.required' => 'The message field is required.',
            'message.max' => 'The message may not be greater than 500 characters.',
            'visa_type.required_if' => 'The visa type is required when service is Student Visa.',
            'visa_type.in' => 'The visa type must be either onshore or offshore.',
        ];
    }
}