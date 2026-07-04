<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacultyController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Achievement::with('student')->latest();

        // Optional extra: simple search/filter on the faculty dashboard
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('roll_number', 'like', "%{$search}%");
                    });
            });
        }

        $achievements = $query->paginate(10)->withQueryString();

        $stats = [
            'pending' => Achievement::where('status', 'Pending')->count(),
            'approved' => Achievement::where('status', 'Approved')->count(),
            'rejected' => Achievement::where('status', 'Rejected')->count(),
        ];

        return view('faculty.dashboard', compact('achievements', 'stats'));
    }

    public function show(Achievement $achievement)
    {
        $achievement->load('student');

        return view('faculty.show', compact('achievement'));
    }

    public function review(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:Approved,Rejected'],
            'remark' => ['nullable', 'string', 'max:1000'],
        ]);

        $achievement->update([
            'status' => $validated['action'],
            'remark' => $validated['remark'] ?? null,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->route('faculty.dashboard')
            ->with('success', "Achievement \"{$achievement->title}\" has been {$validated['action']}.");
    }
}
