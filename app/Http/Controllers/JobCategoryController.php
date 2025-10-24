<?php

namespace App\Http\Controllers;

use App\Models\JobCategory;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\StoreJobCategoryRequest;
use App\Http\Requests\UpdateJobCategoryRequest;

class JobCategoryController extends Controller
{
    public function index()
    {
        $q = JobCategory::query()->orderBy('nama');
        if ($s = request('q')) {
            $q->where('nama', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%");
        }
        $categories = $q->paginate(20)->withQueryString();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus kategori ini?');
        }

        return view('admin.lowongan.kategori.index', [
            'data' => $categories,
        ]);
    }

    public function create()
    {
        return view('admin.lowongan.kategori.create');
    }

    public function store(StoreJobCategoryRequest $request)
    {
        $nama = $request->validated()['nama'];

        JobCategory::create([
            'nama' => $nama,
            'slug' => $this->makeUniqueSlug($nama),
        ]);

        Alert::success('Berhasil!', 'Kategori berhasil ditambahkan.');
        return redirect()->route('lowongan.kategori.index');
    }

    public function edit(JobCategory $kategori)
    {
        return view('admin.lowongan.kategori.edit', [
            'kategori' => $kategori,
        ]);
    }

    public function update(UpdateJobCategoryRequest $request, JobCategory $kategori)
    {
        $data = $request->validated();

        if ($kategori->nama !== $data['nama']) {
            $data['slug'] = $this->makeUniqueSlug($data['nama'], $kategori->id);
        }

        $kategori->update($data);

        Alert::success('Berhasil!', 'Kategori berhasil diperbarui.');
        return redirect()->route('lowongan.kategori.index');
    }

    public function destroy(JobCategory $kategori)
    {
        // Tabel jobs sudah nullOnDelete di FK, jadi aman untuk dihapus.
        $kategori->delete();
        Alert::success('Berhasil!', 'Kategori dihapus.');
        return redirect()->route('lowongan.kategori.index');
    }

    private function makeUniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama);
        $slug = $base;
        $i = 2;

        $query = JobCategory::query();
        if ($ignoreId) $query->where('id', '!=', $ignoreId);

        while ($query->clone()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
