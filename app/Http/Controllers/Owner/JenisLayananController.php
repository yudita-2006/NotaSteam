<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\JenisLayananRequest;
use App\Models\JenisMotor;
use Illuminate\Support\Facades\DB;

class JenisLayananController extends Controller
{
    /**
     * Daftar master jenis motor dan layanan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $jenisMotor = JenisMotor::with('layanan')
            ->orderByDesc('is_active')
            ->orderBy('nama_jenis')
            ->get();

        $totalAktif = $jenisMotor->where('is_active', true)->count();

        return view('owner.jenis-layanan.index', compact('jenisMotor', 'totalAktif'));
    }

    /**
     * Form tambah data.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('owner.jenis-layanan.form', [
            'jenisMotor' => null,
            'action' => route('owner.jenis-layanan.store'),
            'method' => 'POST',
            'title' => 'Tambah Jenis Motor & Layanan',
        ]);
    }

    /**
     * Menyimpan data jenis motor dan layanan baru.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(JenisLayananRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $jenisMotor = JenisMotor::create([
                'nama_jenis' => $data['nama_jenis'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'is_active' => true,
            ]);

            $jenisMotor->layanan()->create([
                'nama_layanan' => $data['nama_layanan'],
                'harga' => $data['harga'],
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('owner.jenis-layanan.index')
            ->with('success', 'Jenis motor dan layanan berhasil ditambahkan.');
    }

    /**
     * Form ubah data.
     *
     * @return \Illuminate\View\View
     */
    public function edit(JenisMotor $jenisMotor)
    {
        $jenisMotor->load('layanan');

        return view('owner.jenis-layanan.form', [
            'jenisMotor' => $jenisMotor,
            'action' => route('owner.jenis-layanan.update', $jenisMotor),
            'method' => 'PUT',
            'title' => 'Edit Jenis Motor & Layanan',
        ]);
    }

    /**
     * Memperbarui data jenis motor dan layanan.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(JenisLayananRequest $request, JenisMotor $jenisMotor)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $jenisMotor) {
            $jenisMotor->update([
                'nama_jenis' => $data['nama_jenis'],
                'deskripsi' => $data['deskripsi'] ?? null,
            ]);

            $jenisMotor->layanan()->updateOrCreate([], [
                'nama_layanan' => $data['nama_layanan'],
                'harga' => $data['harga'],
                'is_active' => $jenisMotor->is_active,
            ]);
        });

        return redirect()
            ->route('owner.jenis-layanan.index')
            ->with('success', 'Jenis motor dan layanan berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan data.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(JenisMotor $jenisMotor)
    {
        $statusBaru = ! $jenisMotor->is_active;

        DB::transaction(function () use ($jenisMotor, $statusBaru) {
            $jenisMotor->update(['is_active' => $statusBaru]);
            $jenisMotor->layanan()->update(['is_active' => $statusBaru]);
        });

        return back()->with(
            'success',
            $statusBaru
                ? 'Data berhasil diaktifkan dan tersedia untuk transaksi baru.'
                : 'Data berhasil dinonaktifkan dan tidak tersedia untuk transaksi baru.'
        );
    }
}
