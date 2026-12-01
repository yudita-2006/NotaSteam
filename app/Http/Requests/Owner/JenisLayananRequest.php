<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JenisLayananRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        $jenisMotor = $this->route('jenisMotor');

        return [
            'nama_jenis' => [
                'required',
                'string',
                'max:50',
                Rule::unique('jenis_motor', 'nama_jenis')->ignore($jenisMotor?->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:100'],
            'nama_layanan' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nama_jenis.required' => 'Nama jenis motor wajib diisi.',
            'nama_jenis.max' => 'Nama jenis motor terlalu panjang.',
            'nama_jenis.unique' => 'Nama jenis motor sudah digunakan.',
            'deskripsi.max' => 'Deskripsi terlalu panjang.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'nama_layanan.max' => 'Nama layanan terlalu panjang.',
            'harga.required' => 'Harga layanan wajib diisi.',
            'harga.integer' => 'Harga layanan tidak valid.',
            'harga.min' => 'Harga layanan tidak boleh negatif.',
            'harga.max' => 'Harga layanan terlalu besar.',
        ];
    }
}
