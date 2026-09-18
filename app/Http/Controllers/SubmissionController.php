<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function store(
        Request $request,
        int $lkmPart
    ) {
        $request->validate([
            'file_url' => [
                'required',
                'url:https',
                'starts_with:https://drive.google.com/',
            ],
        ], [
            'file_url.required' => 'Link Google Drive wajib diisi.',
            'file_url.url' => 'Link yang dimasukkan tidak valid.',
            'file_url.starts_with' => 'Link harus berasal dari Google Drive.',
        ]);

        $existingSubmission = Submission::where('user_id', Auth::id())
            ->where('lkm_part', $lkmPart)
            ->first();

        if ($existingSubmission) {
            $existingSubmission->update([
                'file_url' => $request->file_url,
            ]);
        } else {
            Submission::create([
                'user_id' => Auth::id(),
                'lkm_part' => $lkmPart,
                'file_url' => $request->file_url,
            ]);
        }

        return back()->with(
            'success',
            "Link jawaban LKM {$lkmPart} berhasil dikumpulkan."
        );
    }
}