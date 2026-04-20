<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Dental Clinic') }} — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50">

<div class="flex h-screen overflow-hidden">
    {{-- SIDEBAR --}}
    <aside id="sidebar" class="w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white flex flex-col flex-shrink-0 transition-all duration-300">
        {{-- Logo --}}
        <div class="flex flex-col items-center px-4 py-5 border-b border-blue-700">
            @php $logo = \App\Models\Setting::get('clinic_logo'); @endphp
            @if($logo)
                <img src="{{ Storage::url($logo) }}" alt="Logo" class="w-full max-h-20 object-contain mb-2">
            @else
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full max-h-20 object-contain mb-2">
            @endif
            <div class="text-center">
                <div class="font-bold text-sm leading-tight">{{ \App\Models\Setting::get('clinic_name','Dental Clinic') }}</div>
                <div class="text-blue-300 text-xs">Management System</div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie w-5"></i><span>Dashboard</span>
            </a>

            @canany(['view-doctors','manage-patients','view-patients','manage-appointments','view-appointments'])
            <div class="pt-2 pb-1 px-3 text-xs text-blue-400 uppercase tracking-wider">Clinic</div>

            @can('view-doctors')
            <a href="{{ route('doctors.index') }}" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                <i class="fas fa-user-md w-5"></i><span>Doctors</span>
            </a>
            @endcan
            @canany(['manage-patients','view-patients'])
            <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                <i class="fas fa-users w-5"></i><span>Patients</span>
            </a>
            @endcanany
            @canany(['manage-appointments','view-appointments'])
            <a href="{{ route('appointments.index') }}" class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check w-5"></i><span>Appointments</span>
            </a>
            <a href="{{ route('appointments.calendar') }}" class="nav-link {{ request()->routeIs('appointments.calendar') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt w-5"></i><span>Calendar</span>
            </a>
            @endcanany
            @endcanany

            @canany(['manage-prescriptions','view-prescriptions','manage-diseases','manage-treatments'])
            <div class="pt-2 pb-1 px-3 text-xs text-blue-400 uppercase tracking-wider">Medical</div>

            @canany(['manage-prescriptions','view-prescriptions'])
            <a href="{{ route('prescriptions.index') }}" class="nav-link {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}">
                <i class="fas fa-prescription w-5"></i><span>Prescriptions</span>
            </a>
            @endcanany
            @can('manage-diseases')
            <a href="{{ route('diseases.index') }}" class="nav-link {{ request()->routeIs('diseases.*') ? 'active' : '' }}">
                <i class="fas fa-viruses w-5"></i><span>Diseases</span>
            </a>
            @endcan
            @can('manage-treatments')
            <a href="{{ route('treatments.index') }}" class="nav-link {{ request()->routeIs('treatments.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-medical w-5"></i><span>Treatments</span>
            </a>
            @endcan

            <a href="{{ route('consent-forms.index') }}" class="nav-link {{ request()->routeIs('consent-forms.*') ? 'active' : '' }}">
                <i class="fas fa-file-signature w-5"></i><span>Consent Forms</span>
            </a>
            @endcanany

            @canany(['manage-invoices','view-invoices'])
            <div class="pt-2 pb-1 px-3 text-xs text-blue-400 uppercase tracking-wider">Finance</div>

            <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar w-5"></i><span>Invoices</span>
            </a>
            @endcanany

            @can('view-reports')
            <div class="pt-2 pb-1 px-3 text-xs text-blue-400 uppercase tracking-wider">Reports</div>

            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar w-5"></i><span>Reports</span>
            </a>
            @endcan

            @can('manage-settings')
            <div class="pt-2 pb-1 px-3 text-xs text-blue-400 uppercase tracking-wider">System</div>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog w-5"></i><span>User Management</span>
            </a>
            <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog w-5"></i><span>Settings</span>
            </a>
            @endcan
        </nav>

        {{-- User footer --}}
        <div class="border-t border-blue-700 px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium truncate">{{ Auth::user()->name }}</div>
                    <div class="text-blue-300 text-xs">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-blue-400 hover:text-white transition-colors" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Top bar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700 lg:hidden">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <h1 class="text-lg font-semibold text-gray-800">{{ $title }}</h1>
            </div>
            <div class="flex items-center gap-3 text-sm text-gray-500">
                <span><i class="fas fa-calendar-day mr-1"></i>{{ now()->format('D, M d Y') }}</span>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 hover:text-blue-600 transition-colors">
                    <div class="h-7 w-7 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="mb-3 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 text-sm">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-3 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-3 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm">
                    <div class="flex items-center gap-2 font-medium mb-1"><i class="fas fa-exclamation-triangle"></i> Please fix the errors below:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto px-6 pb-6">
            {{ $slot }}
        </main>
    </div>
</div>

<style>
    body { font-family: 'Inter', sans-serif; }
    .nav-link { display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:8px; font-size:14px; color:#bfdbfe; transition:all .15s; }
    .nav-link:hover { background:rgba(255,255,255,.1); color:#fff; }
    .nav-link.active { background:rgba(255,255,255,.15); color:#fff; font-weight:600; }
</style>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('hidden');
    }
</script>

@stack('scripts')
</body>
</html>
