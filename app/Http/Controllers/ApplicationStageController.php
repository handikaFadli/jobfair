<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApplicationStage;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use RealRashid\SweetAlert\Facades\Alert;

class ApplicationStageController extends Controller
{
    public function index()
    {

        $data = ApplicationStage::orderBy('is_default', 'desc')
            ->orderBy('nama', 'asc')
            ->get();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus kategori ini?');
        }
        return view('admin.lamaran.tahapan.index', compact('data'));
    }

    public function create()
    {
        return view('admin.lamaran.tahapan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => ['required', 'string', 'max:150', 'unique:application_stages,nama'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $isDefault = (bool)($validated['is_default'] ?? false);

        DB::transaction(function () use ($validated, $isDefault) {
            if ($isDefault) {
                // pastikan hanya satu default
                ApplicationStage::where('is_default', true)->update(['is_default' => false]);
            }

            ApplicationStage::create([
                'nama'       => $validated['nama'],
                'is_default' => $isDefault,
            ]);
        });

        Alert::success('Tahapan berhasil ditambahkan.');
        return redirect()
            ->route('lamaran.tahapan.index');
    }


    public function edit(ApplicationStage $tahapan)
    {
        return view('admin.lamaran.tahapan.edit', compact('tahapan'));
    }

    public function update(Request $request, ApplicationStage $tahapan)
    {
        $validated = $request->validate([
            'nama'       => ['required', 'string', 'max:150', 'unique:application_stages,nama,' . $tahapan->id],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $isDefault = (bool)($validated['is_default'] ?? false);

        DB::transaction(function () use ($tahapan, $validated, $isDefault) {
            if ($isDefault) {
                ApplicationStage::where('is_default', true)
                    ->where('id', '!=', $tahapan->id)
                    ->update(['is_default' => false]);
            }
            $tahapan->update([
                'nama'       => $validated['nama'],
                'is_default' => $isDefault,
            ]);
        });

        Alert::success('Tahapan berhasil diperbarui.');
        return redirect()
            ->route('lamaran.tahapan.index');
    }

    public function destroy(ApplicationStage $tahapan)
    {
        try {
            if ($tahapan->is_default) {
                Alert::error('Gagal menghapus: tahapan default tidak dapat dihapus.');
                return back();
            }

            $tahapan->delete();

            Alert::success('Tahapan berhasil dihapus.');
            return back();
        } catch (QueryException $e) {
            Alert::error('Gagal menghapus: tahapan masih digunakan di data lamaran.');
            return back();
        } catch (\Throwable $e) {
            Alert::error('Terjadi kesalahan saat menghapus tahapan.');
            return back();
        }
    }
}
