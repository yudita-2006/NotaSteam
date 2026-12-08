<?php

namespace App\Http\Requests\Kasir;

use App\Support\PlatNomor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransaksiRequest extends FormRequest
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
     * Menormalkan plat nomor sebelum divalidasi.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $platNomor = $this->input('plat_nomor');

        // Biarkan validator menolak tipe selain string agar input array tidak
        // menyebabkan TypeError sebelum aturan validasi dijalankan.
        if (is_string($platNomor)) {
            $this->merge([
                'plat_nomor' => PlatNomor::normalize($platNomor),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'jenis_motor_id' => [
                'required',
                'integer',
                Rule::exists('jenis_motor', 'id')->where('is_active', true),
            ],
            'plat_nomor' => ['required', 'string', 'min:3', 'max:15', 'regex:/^[A-Z0-9]+(?: [A-Z0-9]+)*$/'],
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
            'jenis_motor_id.required' => 'Pilih jenis motor terlebih dahulu.',
            'jenis_motor_id.exists' => 'Jenis motor tidak tersedia atau sudah tidak aktif.',
            'plat_nomor.required' => 'Plat nomor kendaraan wajib diisi.',
            'plat_nomor.min' => 'Plat nomor terlalu pendek.',
            'plat_nomor.max' => 'Plat nomor terlalu panjang.',
            'plat_nomor.regex' => 'Format plat nomor tidak valid.',
        ];
    }
}
