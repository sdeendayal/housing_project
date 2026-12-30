@extends('layouts.mmsayDepartmentAuth')
@section('title', 'MMSAY Department Dashboard')
@section('content')
    <main class="ml-52 min-h-screen bg-slate-50 px-3 sm:px-4 pb-4 pt-[72px]">
        <div class="mx-auto max-w-4xl space-y-2.5">
            <!-- Compact Top Bar -->
            <div class="flex flex-wrap items-center justify-between gap-2">
                <!-- Breadcrumb -->
                <nav aria-label="Breadcrumb" class="flex">
                    <ol class="inline-flex items-center space-x-1">
                        <li class="inline-flex items-center">
                            <a class="inline-flex items-center text-xs font-medium text-slate-500 hover:text-primary"
                                href="{{ route('mmsay.dashboard') }}">
                                <span class="material-symbols-outlined text-[15px] mr-1">home</span>
                                Dashboard
                            </a>
                        </li>

                        <li aria-current="page">
                            <div class="flex items-center">
                                <span class="material-symbols-outlined text-[15px] text-slate-400">
                                    chevron_right
                                </span>
                                <span class="ml-1 text-xs font-semibold text-primary">
                                    Add Site Engineer
                                </span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <!-- View List Button -->
                <a href="{{ route('mmsay.officers.list') }}"
                    class="inline-flex h-8 items-center gap-1.5 px-3 bg-primary text-white text-[11px] font-semibold rounded-lg shadow-sm hover:shadow transition-all duration-200 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                    View Officers
                </a>
            </div>

            <!-- Form Container -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center gap-2 bg-primary-container px-4 py-2.5">
                    <span class="material-symbols-outlined text-[16px] text-white/80">badge</span>
                    <h3 class="text-white text-xs font-bold uppercase tracking-wider">
                        Officer Details &amp; Regional Assignment
                    </h3>
                </div>

                <form method="POST" action="{{ route('officers.store') }}" class="p-4 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <!-- Officer Name -->
                        <div class="space-y-1">
                            <label class="block text-[11px] font-bold text-slate-700" for="officer-name">
                                Officer Name <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400"
                                    data-icon="person">person</span>
                                <input
                                    class="h-9 w-full pl-9 pr-3 text-xs border border-slate-200 rounded-lg custom-input-focus transition-all bg-slate-50/70 focus:bg-white"
                                    name="officer_name" value="{{ old('officer_name') }}" required
                                    placeholder="Full Legal Name" required="" type="text" />
                                @error('officer_name')
                                    <p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <p class="text-[10px] text-slate-400">As per government identification records.</p>
                        </div>
                        <!-- District Name -->
                        <div class="space-y-1">
                            <label class="block text-[11px] font-bold text-slate-700" for="district">
                                District Assignment <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400"
                                    data-icon="location_on">location_on</span>
                                <select name="district_id" id="district"
                                    class="h-9 w-full appearance-none pl-9 pr-8 text-xs border border-slate-200 rounded-lg bg-slate-50/70 focus:bg-white focus:border-primary focus:ring-2 focus:ring-blue-100"
                                    required>
                                    <option value="">Select District</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->DistrictId }}"
                                            {{ old('district_id') == $district->DistrictId ? 'selected' : '' }}>
                                            {{ $district->DistrictName }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                    <p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>
                                @enderror
                                <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400 pointer-events-none"
                                    data-icon="keyboard_arrow_down">keyboard_arrow_down</span>
                            </div>
                        </div>
                        <!-- Email Address -->
                        <div class="space-y-1">
                            <label class="block text-[11px] font-bold text-slate-700" for="email">
                                Email Address <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400"
                                    data-icon="mail">mail</span>
                                <input
                                    class="h-9 w-full pl-9 pr-3 text-xs border border-slate-200 rounded-lg custom-input-focus transition-all bg-slate-50/70 focus:bg-white"
                                    name="email" value="{{ old('email') }}" required placeholder="officer@haryana.gov.in"
                                    type="email" />
                                @error('email')
                                    <p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <!-- Mobile Number -->
                        <div class="space-y-1">
                            <label class="block text-[11px] font-bold text-slate-700" for="mobile">
                                Mobile Number <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-[17px] text-slate-400"
                                    data-icon="smartphone">smartphone</span>
                                <input
                                    class="h-9 w-full pl-9 pr-3 text-xs border border-slate-200 rounded-lg custom-input-focus transition-all bg-slate-50/70 focus:bg-white"
                                    name="mobile" value="{{ old('mobile') }}" required placeholder="+91 00000-00000"
                                    type="tel" />
                                @error('mobile')
                                    <p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button
                            class="h-8 px-4 text-xs text-slate-600 hover:text-primary font-semibold transition-all hover:bg-slate-100 rounded-lg"
                            type="button">
                            Cancel
                        </button>
                        <button
                            class="h-8 px-5 bg-primary text-white text-xs font-semibold rounded-lg shadow-sm hover:shadow active:scale-[0.98] transition-all inline-flex items-center gap-1.5"
                            type="submit">
                            <span class="material-symbols-outlined text-[15px]" data-icon="person_add">person_add</span>
                            Save Officer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <!-- Success Notification (Hidden by default) -->
    <div class="fixed bottom-8 right-8 bg-surface-container-highest border border-outline shadow-2xl rounded-xl p-4 flex items-center gap-4 translate-y-24 opacity-0 transition-all duration-500 z-[100]"
        id="toast">
        <div
            class="w-10 h-10 bg-tertiary-container text-on-tertiary-container rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined" data-icon="check_circle"
                style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>
        <div>
            <p class="font-bold text-on-surface">Officer Added Successfully</p>
            <p class="text-sm text-on-surface-variant">Profile sync in progress.</p>
        </div>
    </div>
    <!-- Success Notification -->
    <div id="successToast"
        class="fixed top-5 right-5 bg-green-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 transform -translate-y-24 opacity-0 transition-all duration-500 z-[9999]">

        <span class="material-symbols-outlined">check_circle</span>

        <div>
            <p class="font-semibold">Success</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    </div>

    <!-- Error Notification -->
    <div id="errorToast"
        class="fixed top-5 right-5 bg-red-600 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 transform -translate-y-24 opacity-0 transition-all duration-500 z-[9999]">

        <span class="material-symbols-outlined">error</span>

        <div>
            <p class="font-semibold">Error</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            @if (session('success'))
                const successToast = document.getElementById('successToast');

                successToast.classList.remove('-translate-y-24', 'opacity-0');
                successToast.classList.add('translate-y-0', 'opacity-100');

                setTimeout(() => {
                    successToast.classList.remove('translate-y-0', 'opacity-100');
                    successToast.classList.add('-translate-y-24', 'opacity-0');
                }, 4000);
            @endif

            @if (session('error'))
                const errorToast = document.getElementById('errorToast');

                errorToast.classList.remove('-translate-y-24', 'opacity-0');
                errorToast.classList.add('translate-y-0', 'opacity-100');

                setTimeout(() => {
                    errorToast.classList.remove('translate-y-0', 'opacity-100');
                    errorToast.classList.add('-translate-y-24', 'opacity-0');
                }, 4000);
            @endif

        });
    </script>
@endsection
