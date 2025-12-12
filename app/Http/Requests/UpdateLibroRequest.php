<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLibroRequest extends FormRequest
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
        $libroId = $this->route('libro');

        return [
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'anio' => 'required|integer|min:1|max:' . date('Y'),
            'isbn' => 'required|string|unique:libros,isbn,' . $libroId,
            'stock' => 'required|integer|min:0',
            'descripcion' => 'nullable|string',
            'portada' => 'nullable|image|max:2048',
        ];
    }
}
