<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    My Achievements
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Track, manage and showcase your academic journey.
                </p>
            </div>

            <a href="{{ route('achievements.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-lg shadow-indigo-200 transition duration-300 transform hover:-translate-y-0.5">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v16m8-8H4" />
                </svg>

                Submit Achievement
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl px-5 py-4 shadow-sm">

                    <div class="flex items-center justify-center w-9 h-9 rounded-full bg-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <span class="font-medium">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            {{-- Welcome Hero --}}
            <div class="relative overflow-hidden bg-gradient-to-r from-indigo-700 via-indigo-600 to-blue-500 rounded-3xl shadow-xl px-8 py-10 text-white">

                <div class="relative z-10 max-w-2xl">
                    <p class="text-indigo-100 text-sm font-semibold uppercase tracking-widest">
                        Student Achievement Portal
                    </p>

                    <h1 class="text-3xl md:text-4xl font-bold mt-3">
                        Build your achievement profile.
                    </h1>

                    <p class="text-indigo-100 mt-4 leading-relaxed">
                        Submit certificates, competitions, workshops and academic
                        accomplishments. Your faculty can review and verify every achievement.
                    </p>

                    <a href="{{ route('achievements.create') }}"
                       class="inline-flex items-center gap-2 mt-6 bg-white text-indigo-700 hover:bg-indigo-50 font-semibold px-5 py-3 rounded-xl shadow transition">

                        Add New Achievement

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="absolute -right-16 -top-16 w-72 h-72 bg-white opacity-10 rounded-full"></div>
                <div class="absolute right-24 -bottom-24 w-56 h-56 bg-blue-300 opacity-20 rounded-full"></div>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- Total --}}
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-lg border border-slate-100 p-6 transition duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Total Achievements
                            </p>

                            <p class="text-4xl font-bold text-slate-800 mt-3">
                                {{ $stats['total'] }}
                            </p>
                        </div>

                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 group-hover:scale-110 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        All submitted records
                    </p>
                </div>

                {{-- Pending --}}
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-lg border border-amber-100 p-6 transition duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Pending Review
                            </p>

                            <p class="text-4xl font-bold text-amber-500 mt-3">
                                {{ $stats['pending'] }}
                            </p>
                        </div>

                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-amber-100 text-amber-600 group-hover:scale-110 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Waiting for faculty review
                    </p>
                </div>

                {{-- Approved --}}
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-lg border border-emerald-100 p-6 transition duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Approved
                            </p>

                            <p class="text-4xl font-bold text-emerald-500 mt-3">
                                {{ $stats['approved'] }}
                            </p>
                        </div>

                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 group-hover:scale-110 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Successfully verified
                    </p>
                </div>

                {{-- Rejected --}}
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-lg border border-rose-100 p-6 transition duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Rejected
                            </p>

                            <p class="text-4xl font-bold text-rose-500 mt-3">
                                {{ $stats['rejected'] }}
                            </p>
                        </div>

                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-rose-100 text-rose-600 group-hover:scale-110 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Needs correction
                    </p>
                </div>

            </div>

            {{-- Achievement Table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Achievement History
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            View the status of your submitted achievements.
                        </p>
                    </div>

                    <div class="hidden sm:flex items-center justify-center w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m4 0V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10m14 0H5" />
                        </svg>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Achievement
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Category
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Faculty Remark
                                </th>

                                <th class="px-6 py-4 text-left font-semibold text-slate-600">
                                    Submitted
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($achievements as $achievement)

                                @php
                                    $badge = match($achievement->status) {
                                        'Approved' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        default => 'bg-amber-100 text-amber-700 border-amber-200',
                                    };

                                    $dot = match($achievement->status) {
                                        'Approved' => 'bg-emerald-500',
                                        'Rejected' => 'bg-rose-500',
                                        default => 'bg-amber-500',
                                    };
                                @endphp

                                <tr class="hover:bg-indigo-50/40 transition">

                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">

                                            <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 font-bold">
                                                {{ strtoupper(substr($achievement->title, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-slate-800">
                                                    {{ $achievement->title }}
                                                </p>

                                                <p class="text-xs text-slate-400 mt-1">
                                                    Achievement Record
                                                </p>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-6 py-5 text-slate-600">
                                        <span class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg text-xs font-medium">
                                            {{ $achievement->category }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-semibold {{ $badge }}">

                                            <span class="w-2 h-2 rounded-full {{ $dot }}"></span>

                                            {{ $achievement->status }}

                                        </span>
                                    </td>

                                    <td class="px-6 py-5 text-slate-500 max-w-xs">
                                        {{ $achievement->remark ?? 'No remark yet' }}
                                    </td>

                                    <td class="px-6 py-5 text-slate-500 whitespace-nowrap">
                                        {{ $achievement->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">

                                        <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-2xl bg-indigo-50 text-indigo-500">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-8 w-8"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M12 4v16m8-8H4" />
                                            </svg>

                                        </div>

                                        <h3 class="text-lg font-bold text-slate-700 mt-5">
                                            No achievements yet
                                        </h3>

                                        <p class="text-slate-400 text-sm mt-2">
                                            Submit your first achievement and start building your profile.
                                        </p>

                                        <a href="{{ route('achievements.create') }}"
                                           class="inline-flex mt-5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl transition">

                                            Submit Achievement

                                        </a>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>