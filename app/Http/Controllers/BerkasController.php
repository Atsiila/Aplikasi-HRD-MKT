<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawai = User::all();
        $berkas = Berkas::all();
        confirmDelete('Hapus!', 'Apakah anda yakin?');
        return view('admin.berkas.index', compact('berkas', 'pegawai'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required',
            'cv' => 'nullable',
            'kk' => 'nullable',
            'akte' => 'nullable',
            'ktp' => 'nullable',
        ]);

        $berkas = new Berkas();
        $berkas->id_user = $request->id_user;

        // Proses upload file CV
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $filePath = $file->store('cv', 'public'); // Menggunakan disk public
            $berkas->file_cv = $filePath;
        }
        // Proses upload file KK
        if ($request->hasFile('kk')) {
            $file = $request->file('kk');
            $filePath = $file->store('kk', 'public'); // Menggunakan disk public
            $berkas->file_kk = $filePath;
        }
        // Proses upload file KTP
        if ($request->hasFile('ktp')) {
            $file = $request->file('ktp');
            $filePath = $file->store('ktp', 'public'); // Menggunakan disk public
            $berkas->file_ktp = $filePath;
        }
        // Proses upload file AKTE
        if ($request->hasFile('akte')) {
            $file = $request->file('akte');
            $filePath = $file->store('akte', 'public'); // Menggunakan disk public
            $berkas->file_akte = $filePath;
        }

        $berkas->save();
        return redirect()->route('berkas.index')->with('success', 'Berkas berhasil disimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $berkas = Berkas::findOrFail($id);

        foreach (['file_cv', 'file_kk', 'file_ktp', 'file_akte'] as $column) {
            if ($berkas->$column && Storage::disk('public')->exists($berkas->$column)) {
                Storage::disk('public')->delete($berkas->$column);
            }
        }

        $berkas->delete();

        return redirect()->route('berkas.index')->with('success', 'Berkas berhasil dihapus.');
    }
}
