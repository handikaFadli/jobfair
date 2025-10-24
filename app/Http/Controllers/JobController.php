<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Company;
use App\Models\JobCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use RealRashid\SweetAlert\Facades\Alert;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lowongans = Job::with(['company', 'category'])->latest()->get();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus data ini?');
        }

        return view('admin.lowongan.index', [
            'data' => $lowongans,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.lowongan.create', [
            'companies'  => Company::orderBy('nama')->get(['id', 'nama']),
            'categories' => JobCategory::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug($data['title']);

        Job::create($data);

        Alert::success('Berhasil!', 'Lowongan berhasil ditambahkan.');
        return redirect()->route('lowongan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $lowongan) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $lowongan)
    {
        return view('admin.lowongan.edit', [
            'job'        => $lowongan,
            'companies'  => Company::orderBy('nama')->get(['id', 'nama']),
            'categories' => JobCategory::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJobRequest $request, Job $lowongan)
    {
        $data = $request->validated();

        // optional: regenerate slug jika judul berubah & kamu mau
        if ($lowongan->title !== $data['title']) {
            $data['slug'] = $this->makeUniqueSlug($data['title'], $lowongan->id);
        }

        $lowongan->update($data);

        Alert::success('Berhasil!', 'Lowongan berhasil diperbarui.');
        return redirect()->route('lowongan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $lowongan)
    {
        $lowongan->delete();
        Alert::success('Berhasil!', 'Lowongan dihapus.');
        return redirect()->route('lowongan.index');
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;
        $query = Job::query();
        if ($ignoreId) $query->where('id', '!=', $ignoreId);

        while ($query->clone()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }

    public function kategoriStore(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|unique:job_categories,nama|max:100',
        ]);

        JobCategory::create([
            'nama' => $request->nama,
            'slug' => $this->makeSlug($request->nama),
        ]);

        Alert::success('Berhasil!', 'Kategori lowongan berhasil ditambahkan.');
        return redirect()->back();
    }

    private function makeSlug(string $text): string
    {
        $slug = Str::slug($text, '-');
        return $slug !== '' ? $slug : 'item';
    }
}
