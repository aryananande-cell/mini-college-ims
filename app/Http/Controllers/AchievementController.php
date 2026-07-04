<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Auth::user()
            ->achievements()
            ->latest()
            ->get();

        $stats = [
            'total' => $achievements->count(),
            'pending' => $achievements->where('status', 'Pending')->count(),
            'approved' => $achievements->where('status', 'Approved')->count(),
            'rejected' => $achievements->where('status', 'Rejected')->count(),
        ];

        return view('achievements.index', compact('achievements', 'stats'));
    }

    public function create()
    {
        return view('achievements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Internship,Certificate,Competition,Paper Publication'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('achievements', 'public');
        }

        Auth::user()->achievements()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'file_original_name' => $fileName,
            'status' => 'Pending',
        ]);

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement submitted successfully! It is now pending faculty review.');
    }
}
