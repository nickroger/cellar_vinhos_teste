<?php

namespace App\Http\Requests;

use App\Rules\DateRequestRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateTicketRequest extends FormRequest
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
            'title'  => ['required', 'min:3', 'max:255'],
            'description' => ['required', 'min:1', 'max:500'],
            'category_id' => 'required|exists:categories,id',
            'created_by' => 'required|exists:users,id',
        ];

        if ($this->method() === 'PUT') {
            $rules['title'] = [
                'required',
                'min:3',
                'max:255'
            ];
            $rules['description'] = [
                'required',
                'min:1',
                'max:500'
            ];
            $rules['category_id'] = [
                'required',
                'exists:categories,id'
            ];
            $rules['created_by'] = [
                'required',
                'exists:users,id'
            ];
        }
        return $rules;
    }
}
