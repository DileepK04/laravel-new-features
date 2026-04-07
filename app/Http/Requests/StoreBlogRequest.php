<?php

namespace App\Http\Requests;

use App\Enum\BlogStatus;
use App\Models\Blog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreBlogRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            "meta_title" => "required",
            "meta_description" => "required",
            "meta_keywords" => "required",
            "title" => "required",
            "description" => "required",
            // "image" => "required",
            "status" => ['required', new Enum(BlogStatus::class)],
            
        ];
    }
}
