<?php

namespace App\Http\Controllers;

use App\Models\EvaluationSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationSubmissionController extends Controller
{
    public function store(
        Request $request,
        string $evaluationType
    ) {
        $allowedTypes = [
            'creative_thinking',
            'scientific_literacy',
        ];

        if (! in_array($evaluationType, $allowedTypes, true)) {
            abort(404);
        }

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

        EvaluationSubmission::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'evaluation_type' => $evaluationType,
            ],
            [
                'file_url' => $request->file_url,
            ]
        );

        return back()->with(
            'success',
            'Link jawaban evaluasi berhasil dikumpulkan.'
        );
    }
}