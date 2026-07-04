<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Review Submission</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Student</p>
                    <p class="font-medium text-gray-800">
                        {{ $achievement->student->name }}
                        <span class="text-gray-400 text-sm">({{ $achievement->student->roll_number }}, {{ $achievement->student->branch }}, {{ $achievement->student->year }})</span>
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Title</p>
                    <p class="font-medium text-gray-800">{{ $achievement->title }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Category</p>
                    <p class="text-gray-700">{{ $achievement->category }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Description</p>
                    <p class="text-gray-700 whitespace-pre-line">{{ $achievement->description ?: '—' }}</p>
                </div>

                @if ($achievement->file_path)
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Attached File</p>
                        <a href="{{ asset('storage/' . $achievement->file_path) }}" target="_blank"
                           class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                            📎 {{ $achievement->file_original_name ?? 'View file' }}
                        </a>
                    </div>
                @endif

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Current Status</p>
                    @php
                        $badge = match($achievement->status) {
                            'Approved' => 'bg-green-100 text-green-700',
                            'Rejected' => 'bg-red-100 text-red-700',
                            default => 'bg-yellow-100 text-yellow-700',
                        };
                    @endphp
                    <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                        {{ $achievement->status }}
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Decision</h3>
                <form method="POST" action="{{ route('faculty.review', $achievement) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Remark (optional)</label>
                        <textarea name="remark" rows="3"
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $achievement->remark }}</textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" name="action" value="Approved"
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
                            Approve
                        </button>
                        <button type="submit" name="action" value="Rejected"
                                class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
                            Reject
                        </button>
                        <a href="{{ route('faculty.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 self-center">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
