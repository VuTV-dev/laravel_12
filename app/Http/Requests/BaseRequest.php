<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Hook to normalize/clean input before validation.
     * Override `normalizeInput(array $data): array` in child requests to customize.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->all();
        $normalized = $this->normalizeInput($data);
        $this->replace($normalized);
    }

    /**
     * Default normalizer: trim strings and convert empty strings to null recursively.
     *
     * @param array $data
     * @return array
     */
    protected function normalizeInput(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $v = trim($value);
                $result[$key] = ($v === '') ? null : $v;
            } elseif (is_array($value)) {
                $result[$key] = $this->normalizeInput($value);
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * Customize the failed validation response: JSON with errors and message.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        $errors = $validator->errors()->toArray();

        $response = response()->json([
            'success' => false,
            'message' => 'Validation Failed',
            'errors' => $errors,
        ], 422);

        throw new HttpResponseException($response);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }

    /**
     * Default validation messages for common rules.
     * Override this in child requests to customize messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Trường :attribute là bắt buộc.',
            'email' => 'Trường :attribute phải là một địa chỉ email hợp lệ.',
            'min.string' => 'Trường :attribute phải có ít nhất :min ký tự.',
            'max.string' => 'Trường :attribute không được vượt quá :max ký tự.',
            'numeric' => 'Trường :attribute phải là một số.',
            'date' => 'Trường :attribute phải là một ngày hợp lệ.',
            'unique' => 'Giá trị :attribute đã tồn tại.',
            'exists' => 'Giá trị :attribute không hợp lệ.',
            'confirmed' => 'Xác nhận :attribute không khớp.',
            'array' => 'Trường :attribute phải là một mảng.',
        ];
    }
}
