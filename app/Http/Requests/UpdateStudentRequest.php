<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            // ITO YUNG FIX: ignore mo yung sarili mong ID
            'email' => ['required','email', Rule::unique('students','email')->ignore($this->route('student')->id)],
            'course' => 'required|string',
            'year_level' => 'required|string',
        ];
    }
}