<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\User;
use App\Models\Company;
use App\Models\Province;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::verified()->latest()->get();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus data ini?');
        }

        return view('admin.companies.index', [
            'data' => $companies,
        ]);
    }

    public function request()
    {
        $companies = Company::unverified()->latest()->get();

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus data ini?');
        }

        return view('admin.companies.request', [
            'data' => $companies,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        $data = $request->validated();

        $plainPassword = $this->randomLettersPassword(5);

        DB::transaction(function () use ($request, $data, $plainPassword) {
            $user = User::create([
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'password' => Hash::make($plainPassword),
                'role'     => 'company',
            ]);

            $payload = [
                'nama'          => $data['nama'],
                'slug'          => $this->makeUniqueSlug($data['nama']),
                'deskripsi'     => $data['deskripsi'] ?? null,
                'nomor_telepon' => $data['nomor_telepon'] ?? null,
                'website'       => $data['website'] ?? null,
                'alamat'        => $data['alamat'] ?? null,
                'owner_user_id' => $user->id,
                'is_verified'   => true,          // auto verify by admin
                'verified_at'   => now(),  // simpan siapa adminnya (kalau ada kolomnya)
            ];

            if ($request->hasFile('logo')) {
                $payload['logo'] = $request->file('logo')->store('companies', 'public');
            }

            Company::create($payload);

            // (opsional) kirim email reset / password sementara ke user->email
            // Mail::to($user->email)->send(new CompanyAccountCreated($user, $plainPassword));
        });

        Alert::success('Berhasil!', 'Perusahaan & akun owner dibuat');
        return redirect('/admin/perusahaan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $perusahaan)
    {
        return view('admin.companies.edit', [
            'perusahaan' => $perusahaan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $perusahaan)
    {
        $data = $request->validated();

        if ($request->boolean('regenerate_slug')) {
            $data['slug'] = $this->makeUniqueSlug($data['nama']);
        }

        if ($request->boolean('hapus_logo')) {
            if ($perusahaan->logo && Storage::disk('public')->exists($perusahaan->logo)) {
                Storage::disk('public')->delete($perusahaan->logo);
            }
            $data['logo'] = null;
        }

        if ($request->hasFile('logo')) {
            if ($perusahaan->logo && Storage::disk('public')->exists($perusahaan->logo)) {
                Storage::disk('public')->delete($perusahaan->logo);
            }
            $data['logo'] = $request->file('logo')->store('companies', 'public');
        }

        unset($data['hapus_logo'], $data['regenerate_slug']);

        $perusahaan->update($data);

        Alert::success('Berhasil!', 'Data perusahaan berhasil diperbarui.');
        return redirect()->route('perusahaan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $perusahaan)
    {
        if (request()->boolean('force')) {
            if ($perusahaan->logo && Storage::disk('public')->exists($perusahaan->logo)) {
                Storage::disk('public')->delete($perusahaan->logo);
            }

            $perusahaan->forceDelete();

            Alert::success('Berhasil!', 'Perusahaan dihapus permanen.');
            return redirect()->route('perusahaan.index');
        }

        $perusahaan->delete();

        Alert::success('Berhasil!', 'Perusahaan dipindahkan ke trash.');
        return redirect()->route('perusahaan.index');
    }

    private function randomLettersPassword(int $length = 5): string
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $pw = '';
        for ($i = 0; $i < $length; $i++) {
            $pw .= $letters[random_int(0, strlen($letters) - 1)];
        }
        return $pw;
    }

    public function restore($id)
    {
        $perusahaan = Company::withTrashed()->findOrFail($id);
        $perusahaan->restore();
        Alert::success('Berhasil!', 'Perusahaan berhasil direstore.');
        return redirect()->route('perusahaan.index');
    }


    private function makeUniqueSlug(string $nama): string
    {
        $base = Str::slug($nama);
        $slug = $base;
        $i = 2;
        while (Company::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
