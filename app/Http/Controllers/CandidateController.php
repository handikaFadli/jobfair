<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class CandidateController extends Controller
{
    public function index()
    {
        $data = Candidate::with(['user:id,nama,email'])
            ->orderBy('nama')->get();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus kategori ini?');
        }

        return view('admin.kandidat.index', compact('data'));
    }

    public function create()
    {
        // hanya tampilkan user yang belum punya candidate
        $users = User::doesntHave('candidate')
            ->orderBy('nama')
            ->get(['id', 'nama', 'email']);

        return view('admin.kandidat.create', compact('users'));
    }

    public function store(Request $r)
    {
        $validated = $r->validate([
            'user_id'       => ['required', 'exists:users,id', 'unique:candidates,user_id'],
            'nama'          => ['required', 'string', 'max:255'],
            'tempat_lahir'  => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon'    => ['nullable', 'string', 'max:30'],
            'status'        => ['nullable', 'string', 'max:100'],
            'alamat'        => ['nullable', 'string'],
            'cv'            => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        if ($r->hasFile('cv')) {
            $validated['cv'] = $r->file('cv')->store('cv', 'public');
        }

        Candidate::create($validated);

        Alert::success('Sukses', 'Data kandidat berhasil ditambahkan.');
        return redirect()->route('kandidat.index');
    }

    public function edit(Candidate $kandidat)
    {
        $kandidat->load(['user:id,nama,email']);

        // user_id tidak diubah pada edit (dikunci)
        return view('admin.kandidat.edit', compact('kandidat'));
    }

    public function update(Request $r, Candidate $kandidat)
    {
        $validated = $r->validate([
            // user_id tidak diedit
            'nama'          => ['required', 'string', 'max:255'],
            'tempat_lahir'  => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_telepon'    => ['nullable', 'string', 'max:30'],
            'status'        => ['nullable', 'string', 'max:100'],
            'alamat'        => ['nullable', 'string'],
            'cv'            => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        if ($r->hasFile('cv')) {
            if ($kandidat->cv && Storage::disk('public')->exists($kandidat->cv)) {
                Storage::disk('public')->delete($kandidat->cv);
            }
            $validated['cv'] = $r->file('cv')->store('cv', 'public');
        }

        $kandidat->update($validated);

        Alert::success('Sukses', 'Data kandidat berhasil diperbarui.');
        return redirect()->route('kandidat.index');
    }

    public function destroy(Candidate $kandidat)
    {
        try {
            // Opsional: larang hapus jika masih punya applications aktif (jika kamu ingin)
            if ($kandidat->user->applications()->exists()) {
                Alert::error('Gagal', 'Tidak dapat menghapus: kandidat memiliki lamaran.');
                return back();
            }

            if ($kandidat->cv && Storage::disk('public')->exists($kandidat->cv)) {
                Storage::disk('public')->delete($kandidat->cv);
            }

            $kandidat->delete();

            Alert::success('Sukses', 'Data kandidat berhasil dihapus.');
            return back();
        } catch (QueryException $e) {
            // Kalau FK menghalangi (mis. ada lamaran refer ke user_id) — biasanya aman karena delete candidate tidak menghapus user
            Alert::error('Gagal', 'Data kandidat tidak dapat dihapus karena masih memiliki relasi aktif.');
            return back();
        } catch (\Throwable $e) {
            Alert::error('Gagal', 'Terjadi kesalahan saat menghapus data kandidat.');
            return back();
        }
    }
}
