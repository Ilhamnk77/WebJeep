<?php

namespace App\Http\Controllers;

use App\Models\Konfigurasi;
use Illuminate\Http\Request;

class KonfigurasiController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Konfigurasi Page',
            'konfigurasi' => Konfigurasi::first()
        ];
        return view('admin.konfigurasi', $data);
    }

    public function update(Request $request, $id)
    {
        // Cek dulu apakah data ketemu
        $konfig = Konfigurasi::find($id);

        if (!$konfig) {
            return redirect()->back()->with('error', 'Data konfigurasi tidak ditemukan.');
        }

        $validated = $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'slogan' => 'required',
            'instagram' => 'nullable',
            'tiktok' => 'nullable',
            'whatsapp' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update data
        $konfig->update($validated);

        // Proses foto jika ada upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/upload/konfigurasi'), $namaFile);

            // Hapus foto lama (jika ada)
            if ($konfig->foto && file_exists(public_path('assets/upload/konfigurasi/' . $konfig->foto))) {
                unlink(public_path('assets/upload/konfigurasi/' . $konfig->foto));
            }

            $konfig->foto = $namaFile;
            $konfig->save();
        }

        return redirect()->route('konfigurasi')->with('success', 'Konfigurasi berhasil diperbarui!');
    }
}
