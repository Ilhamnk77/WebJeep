<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    public function index()
    {
        $galeries = Galery::latest()->get();
        return view('admin.galery', compact('galeries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg',
        ]);

        $file = $request->file('foto');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('assets/uploads/galery'), $filename);

        Galery::create([
            'foto' => 'assets/uploads/galery/' . $filename
        ]);

        return redirect()->back()->with('success', 'Foto berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $galery = Galery::findOrFail($id);
        if (file_exists(public_path($galery->foto))) {
            unlink(public_path($galery->foto));
        }
        $galery->delete();

        return redirect()->back()->with('success', 'Foto berhasil dihapus!');
    }
}
