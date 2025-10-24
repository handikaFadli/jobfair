<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $q = Job::query()
            ->with(['company:id,nama,logo,alamat','category:id,nama,slug'])
            ->where('status','published')
            ->where(function ($w) {
                // filter pencarian sederhana
                if ($s = request('q')) {
                    $w->where('title','like',"%{$s}%")
                      ->orWhere('deskripsi','like',"%{$s}%");
                }
            })
            ->when(request('tipe'), fn($w,$tipe) => $w->where('tipe',$tipe))
            ->when(request('kategori'), fn($w,$kat) => $w->whereHas('category', fn($c)=>$c->where('slug',$kat)))
            ->latest();

        $jobs = $q->paginate(10)->withQueryString();

        $categories = JobCategory::withCount(['jobs' => function ($j) {
                $j->where('status','published');
            }])
            ->orderBy('nama')
            ->get(['id','nama','slug']);

        return view('index', compact('jobs','categories'));
    }

    public function show(Job $job)
    {
        abort_unless($job->status === 'published', 404);

        $job->load(['company:id,nama,logo,alamat','category:id,nama,slug']);

        // sidebar kategori + jumlah published
        $categories = JobCategory::withCount(['jobs' => function ($q) {
            $q->where('status','published');
        }])->orderBy('nama')->get(['id','nama','slug']);

        // related jobs (opsional)
        $related = Job::with(['company:id,nama,logo'])
            ->where('status','published')
            ->where('id','!=',$job->id)
            ->when($job->job_category_id, fn($q)=>$q->where('job_category_id',$job->job_category_id))
            ->latest()->take(4)->get();

        return view('detail', compact('job','categories','related'));
    }
    

}
