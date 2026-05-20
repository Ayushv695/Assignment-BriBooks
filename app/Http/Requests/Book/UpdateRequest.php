<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'title'          => 'sometimes|string|max:255',
            'author'         => 'sometimes|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'price'          => 'sometimes|numeric|min:0',
            'published_date' => 'sometimes|date',
        ];
    }
}
