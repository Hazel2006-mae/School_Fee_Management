<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'fee_type' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:Cash,Check,Online'],
            'payment_date' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Please select a student.',
            'student_id.exists' => 'The selected student is invalid.',
            'fee_type.required' => 'Please choose a fee type.',
            'amount.required' => 'Please enter the payment amount.',
            'amount.min' => 'The payment amount must be at least ₱0.01.',
            'payment_method.required' => 'Please choose a payment method.',
            'payment_method.in' => 'The payment method must be Cash, Check, or Online.',
            'payment_date.required' => 'Please enter the payment date.',
            'payment_date.date' => 'The payment date must be valid.',
        ];
    }
}
