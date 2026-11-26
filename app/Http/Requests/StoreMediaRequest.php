<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST: semua field wajib. PATCH: hanya field yang dikirim yang divalidasi
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'title' => [
                $required, 'string', 'max:255',
                // judul tidak boleh duplikat; saat update, abaikan media yang sedang diedit
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'category'    => [$required, Rule::in(Media::CATEGORIES)],
            'genres'      => [$required, 'array', 'min:1'],
            'genres.*'    => ['string', 'max:50'],
            'rating'      => ['nullable', 'numeric', 'between:0,10'],
            'synopsis'    => ['nullable', 'string'],
            'total_units' => [$required, 'integer', 'min:0'],
            'creator'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul media wajib diisi',
            'title.unique'         => 'Judul media sudah terdaftar',
            'category.required'    => 'Kategori media wajib diisi',
            'category.in'          => 'Kategori harus salah satu dari: anime, drama, manga, novel',
            'genres.required'      => 'Genre wajib diisi minimal satu',
            'genres.array'         => 'Genre harus berupa array',
            'rating.between'       => 'Rating harus di antara 0 sampai 10',
            'total_units.required' => 'Jumlah episode/chapter/volume wajib diisi',
            'total_units.min'      => 'Jumlah tidak boleh kurang dari 0',
        ];
    }
}
