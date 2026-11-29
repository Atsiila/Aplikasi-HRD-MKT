<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function index()
    {
        return view('user.profile.index');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|in:Laki-Laki,Perempuan',
            'alamat' => 'nullable|string',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $trackFields = [
            'nama_pegawai' => 'Nama Pegawai',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin',
            'alamat' => 'Alamat',
            'email' => 'Email',
        ];

        $changes = [];
        foreach ($trackFields as $field => $label) {
            $oldVal = $user->{$field};
            $newVal = $validated[$field] ?? null;
            if ((string) $oldVal !== (string) $newVal) {
                $changes[$label] = [
                    'old' => $oldVal ?: '-',
                    'new' => $newVal ?: '-',
                ];
                $user->{$field} = $newVal;
            }
        }

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $targetDir = public_path('uploads/profiles');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            // Delete previous profile photo if it exists
            if ($user->profile_photo && file_exists(public_path('uploads/' . $user->profile_photo))) {
                @unlink(public_path('uploads/' . $user->profile_photo));
            }

            $filename = 'profile_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            $user->profile_photo = 'profiles/' . $filename;
            $changes['Foto Profil'] = ['old' => 'Foto lama', 'new' => 'Foto baru diunggah'];
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $changes['Password'] = ['old' => '******', 'new' => 'Diperbarui'];
        }

        if (empty($changes)) {
            return redirect()->route('user.profile.index')->with('info', 'Tidak ada perubahan yang disimpan.');
        }

        $user->save();

        $summaryParts = [];
        foreach ($changes as $label => $diff) {
            $summaryParts[] = "{$label}: {$diff['old']} → {$diff['new']}";
        }

        ActivityLog::record(
            'update_profile',
            "{$user->nama_pegawai} memperbarui profil (" . implode(', ', $summaryParts) . ')',
            $changes,
            $user->id
        );

        return redirect()->route('user.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
