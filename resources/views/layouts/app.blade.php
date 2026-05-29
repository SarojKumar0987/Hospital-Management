<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.0/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; }
    </style>
</head>
<body class="bg-base-200">
<div class="flex">

    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar w-64 bg-base-100 shadow-xl flex flex-col fixed left-0 top-0 z-50">

        <!-- Logo -->
        <div class="p-5 border-b border-base-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-lg">H</span>
                </div>
                <div>
                    <h1 class="font-bold text-base-content text-sm">MediCare HMS</h1>
                    <p class="text-xs text-base-content/50">Hospital Management</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 overflow-y-auto">
            <ul class="menu menu-sm gap-1">

                <li class="menu-title text-xs mt-2">MAIN MENU</li>
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18M3 12h18M3 17h18"/>
                        </svg>
                        Dashboard
                    </a>
                </li>

                <li class="menu-title text-xs mt-3">HOSPITAL</li>
                <li>
                    <a href="{{ route('departments.index') }}"
                        class="{{ request()->routeIs('departments.*') ? 'active' : '' }}">
                        🏥 Departments
                    </a>
                </li>
                <li>
                    <a href="{{ route('doctors.index') }}"
                        class="{{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                        👨‍⚕️ Doctors
                    </a>
                </li>
                <li>
                    <a href="{{ route('patients.index') }}"
                        class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
                        🧑‍🤝‍🧑 Patients
                    </a>
                </li>
                <li>
                    <a href="{{ route('appointments.index') }}"
                        class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                        📅 Appointments
                    </a>
                </li>

                <li class="menu-title text-xs mt-3">CLINICAL</li>
                <li>
                    <a href="{{ route('medical-records.index') }}"
                        class="{{ request()->routeIs('medical-records.*') ? 'active' : '' }}">
                        📋 Medical Records
                    </a>
                </li>
                <li>
                    <a href="{{ route('invoices.index') }}"
                        class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                        💰 Billing
                    </a>
                </li>

            </ul>
        </nav>

        <!-- ✅ User + Logout — FIXED HERE -->
        <div class="p-4 border-t border-base-200">
            <div class="flex items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}"
                    class="w-8 h-8 rounded-full object-cover" alt="">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-base-content/50 capitalize">
                        {{ auth()->user()->getRoleNames()->first() ?? 'User' }}
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="btn btn-ghost btn-xs tooltip tooltip-left"
                        data-tip="Logout">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </aside>
    <!-- ==================== END SIDEBAR ==================== -->

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="flex-1 ml-64 min-h-screen">

        <!-- Top Bar -->
        <header class="bg-base-100 shadow-sm sticky top-0 z-40 px-6 py-3 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-base-content">{{ $header ?? 'Dashboard' }}</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="badge badge-primary badge-outline text-xs">
                    {{ now()->format('D, d M Y') }}
                </div>
                <div class="flex items-center gap-2">
                    <img src="{{ auth()->user()->avatar_url }}"
                        class="w-7 h-7 rounded-full object-cover" alt="">
                    <span class="text-sm font-medium hidden md:block">
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 pt-4">
            @if (session('success'))
                <div class="alert alert-success mb-4 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error mb-4 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning mb-4 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.864-.833-2.634 0L4.168 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <div class="p-6">
            {{ $slot }}
        </div>

    </main>
    <!-- ==================== END MAIN CONTENT ==================== -->

</div>
@livewireScripts
</body>
</html>
