<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alexa Medika')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-teal-700 tracking-tight">
                    Alexa Medika
                </a>

                <div class="flex items-center gap-2">
                    @if (auth()->user()->can_view_charts || auth()->user()->can_view_table)
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Dashboard
                        </a>
                    @endif

                    @if (auth()->user()->can_view_components)
                        <a href="{{ route('components') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('components') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Component Library
                        </a>
                    @endif

                    @if (auth()->user()->can_manage_users)
                        <a href="{{ route('users.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            User Management
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">
                        Kantor: <span class="font-semibold uppercase text-teal-700">{{ auth()->user()->office_access }}</span>
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button type="submit" variant="secondary">Logout</x-button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>