<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateCategoryRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {

        $rules = [
            'name' => 'required|string|max:255',
            'created_by' => 'required'
        ];

        if ($this->method() === 'PUT') {
            $rules['name'] = [
                'required',
                'min:3',
                'max:255',
                Rule::unique('categories')->ignore($this->categories ?? $this->id),
            ];
            $rules['created_by'] = [
                'required'
            ];
        }
        return $rules;
    }
}
