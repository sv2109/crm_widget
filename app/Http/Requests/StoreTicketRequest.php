<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|phone:E164',
            'subject' => 'required|string|max:255',
            'message' => 'nullable|string',
            'status' => 'prohibited',
            'answered_at' => 'prohibited',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {

            if ($validator->errors()->has('email')) {
                return;
            }

            $email = $this->input('email');

            $customer = Customer::where('email', $email)->first();

            if (! $customer) {

                if (! $this->filled('name')) {
                    $validator->errors()->add('name', 'Name is required for new customer.');
                }

                if (! $this->filled('phone')) {
                    $validator->errors()->add('phone', 'Phone is required for new customer.');
                }

            } else {

                // Customer exists, check time restriction for ticket creation (24 hours)
                $lastTicket = $customer->tickets()
                    ->latest('created_at')
                    ->first();

                if ($lastTicket && $lastTicket->created_at->gt(now()->subDay())) {
                    $validator->errors()->add(
                        'email',
                        'You can submit only one ticket per 24 hours.'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'phone.phone' => 'The phone number should be in valid format (E.164) example: +1234567890.',
        ];
    }
}
