<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_title' => 'required|string|max:255|unique:job_positions,job_title',
            'job_description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Job::create([
            'job_title' => $request->job_title,
            'job_description' => $request->job_description,
        ]);

        return redirect()->back()->with('success', 'Job position added successfully.');
    }
}


