<?php

namespace App\Http\Requests\Kasir;

use App\Models\Transaksi;
use Illuminate\Foundation\Http\FormRequest;

class BayarTunaiRequest extends FormRequest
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
        return [
            'jumlah_bayar' => ['required', 'integer', 'min:1'],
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
            'jumlah_bayar.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_bayar.integer' => 'Nominal pembayaran harus berupa angka.',
            'jumlah_bayar.min' => 'Nominal pembayaran tidak valid.',
        ];
    }

    /**
     * Memastikan nominal tidak kurang dari total tagihan.
     *
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $transaksi = $this->route('transaksi');

            if (! $transaksi instanceof Transaksi) {
                return;
            }

            if ((int) $this->input('jumlah_bayar') < $transaksi->total_bayar) {
                $validator->errors()->add('jumlah_bayar', 'Nominal pembayaran kurang dari total tagihan.');
            }
        });
    }
}
