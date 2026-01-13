<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // make it true so it work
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
            'title'=>'required|string|max:255',
            'author'=>'required|string|max:100',
            'category'=>'required',
            'status'=>'required',
            'content'=>'required|string|max:500',
        ];
    }

    public function messages(){
        return [
            // You can chose what error message u display 
            'title.required'=>'title is required',
        ];
    }
}
