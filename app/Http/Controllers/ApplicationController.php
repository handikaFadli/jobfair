<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Candidate;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\ApplicationStage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $r)
    {
        $q = Application::with([
            'job:id,title,slug,company_id',
            'job.company:id,nama',
            'candidateUser:id,nama,email',
            'candidateUser.candidate:id,user_id,nama,cv',
            'stage:id,nama'
        ])->latest('submitted_at');

        if ($r->filled('job'))   $q->where('job_id', $r->job);
        if ($r->filled('stage')) $q->where('stage_id', $r->stage);
        if ($r->filled('q')) {
            $q->whereHas('candidateUser', function ($w) use ($r) {
                $w->where('nama', 'like', '%' . $r->q . '%')
                    ->orWhere('email', 'like', '%' . $r->q . '%');
            });
        }

        $data   = $q->get();
        $jobs   = Job::orderBy('title')->get(['id', 'title']);
        $stages = ApplicationStage::orderBy('nama')->get(['id', 'nama']);

        if (function_exists('confirmDelete')) {
            confirmDelete('Konfirmasi Penghapusan!', 'Apakah Anda yakin ingin menghapus kategori ini?');
        }

        return view('admin.lamaran.index', compact('data', 'jobs', 'stages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
    {
        $data = $r->validate([
            'job_id'         => ['required', 'exists:jobs,id'],
            'nama'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255'],
            'tempat_lahir'   => ['nullable', 'string', 'max:255'],
            'tanggal_lahir'  => ['nullable', 'date'],
            'no_telepon'     => ['nullable', 'string', 'max:30'],
            'status'         => ['nullable', 'string', 'max:100'],
            'alamat'         => ['nullable', 'string'],
            'cv'             => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        // dd($data);

        $cvPath = null;
        if ($r->hasFile('cv')) {
            $cvPath = $r->file('cv')->store('cv', 'public');
        }

        try {
            $application = DB::transaction(function () use ($data, $cvPath) {

                $user = User::where('email', $data['email'])->first();

                if (! $user) {

                    $plainPassword = $this->randomLettersPassword(5);

                    $user = User::create([
                        'nama'     => $data['nama'],
                        'email'    => $data['email'],
                        'password' => Hash::make($plainPassword),
                        'role'     => 'company',
                    ]);
                }

                $candidate = Candidate::firstOrNew(['user_id' => $user->id]);
                $candidate->nama          = $data['nama'];
                $candidate->tempat_lahir  = $data['tempat_lahir'] ?? $candidate->tempat_lahir;
                $candidate->tanggal_lahir = $data['tanggal_lahir'] ?? $candidate->tanggal_lahir;
                $candidate->no_telepon    = $data['no_telepon'] ?? $candidate->no_telepon;
                $candidate->status        = $data['status'] ?? $candidate->status;
                $candidate->alamat        = $data['alamat'] ?? $candidate->alamat;
                if ($cvPath) {
                    $candidate->cv = $cvPath;
                }

                $candidate->save();

                // 3) Cegah double-apply (unique by job_id + candidate_user_id)
                $already = Application::where('job_id', $data['job_id'])
                    ->where('candidate_user_id', $user->id)
                    ->exists();

                if ($already) {
                    // bisa lempar exception atau balikin null
                    Alert::warning('Anda sudah mengirim lamaran untuk lowongan ini sebelumnya.');
                }

                $defaultStageId = ApplicationStage::where('is_default', true)->value('id');

                // dd($defaultStageId);

                // 4) Buat application
                $application = Application::create([
                    'job_id'             => $data['job_id'],
                    'candidate_user_id'  => $user->id,
                    'cv'                 => $cvPath,
                    'stage_id' => $defaultStageId,
                    'submitted_at'       => now(),
                ]);

                return $application;
            });
        } catch (\RuntimeException $e) {
            Alert::error('Gagal mengirim lamaran. Silakan coba lagi.');
            return back();
        }

        Alert::success('Berhasil mengirim lamaran. Semoga sukses!');
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $lamaran)
    {
        $lamaran->load([
            'job:id,title',
            'candidateUser:id,nama,email',
            'stage:id,nama',
        ]);

        // daftar stage untuk select
        $stages = ApplicationStage::orderBy('nama')->get(['id', 'nama']);

        return view('admin.lamaran.edit', compact('lamaran', 'stages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $lamaran)
    {
        $validated = $request->validate([
            // hanya field editable
            'stage_id' => ['nullable', 'exists:application_stages,id'],
            'cv'       => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        if ($request->hasFile('cv')) {
            if ($lamaran->cv && Storage::disk('public')->exists($lamaran->cv)) {
                Storage::disk('public')->delete($lamaran->cv);
            }
            $validated['cv'] = $request->file('cv')->store('cv', 'public');
        }


        $lamaran->update($validated);

        Alert::success('Berhasil memperbarui lamaran.');
        return redirect()
            ->route('lamaran.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $lamaran)
    {

        if ($lamaran->cv && Storage::disk('public')->exists($lamaran->cv)) {
            Storage::disk('public')->delete($lamaran->cv);
        }

        $lamaran->delete();
        Alert::success('Berhasil menghapus lamaran.');
        return redirect()
            ->route('lamaran.index');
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
}
