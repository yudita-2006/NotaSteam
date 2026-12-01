<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\UpdateProfilRequest;

class AkunController extends Controller
{
    /**
     * Menampilkan profil Owner.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        return view('owner.akun.edit');
    }

    /**
     * Memperbarui nama profil Owner.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateProfilRequest $request)
    {
        $data = $request->validated();

        $request->user()->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'name' => $data['nama_lengkap'],
        ]);

        return back()->with('success', 'Nama profil berhasil diperbarui.');
    }
}
