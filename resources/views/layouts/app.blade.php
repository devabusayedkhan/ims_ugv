<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'IMS') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">
    <!-- Sidebar -->
    <nav class="w-72 bg-white/80 backdrop-blur border-r border-slate-200 flex flex-col">
        <!-- Brand -->
        <div class="px-5 py-5 border-b border-slate-200">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('ims_logo.png') }}" alt="IMS" class="w-[200px] h-[50px] object-cover">
            </a>
        </div>

        @php
            $navItem = "group flex items-center gap-3 text-sm px-3 py-2.5 rounded-xl transition
                                                   hover:bg-slate-100 hover:text-slate-900";
            $active = "bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-soft";
            $iconCls = "h-5 w-5 opacity-80 group-hover:opacity-100";
        @endphp

        <!-- Menu -->
        <div class="flex-1 px-4 py-5 space-y-1">
            @auth
                <a class="{{ $navItem }} {{ request()->routeIs('dashboard') ? $active : 'text-slate-700' }}"
                    href="{{ route('dashboard') }}">
                    <!-- icon -->
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12l9-9 9 9" />
                        <path d="M9 21V9h6v12" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('sales.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('sales.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3v18h18" />
                        <path d="M7 14l4-4 3 3 6-6" />
                    </svg>
                    <span>Sales</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('products.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('products.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 7l-8-4-8 4 8 4 8-4z" />
                        <path d="M4 7v10l8 4 8-4V7" />
                    </svg>
                    <span>Products</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('categories.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('categories.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 7h8v14H3z" />
                        <path d="M13 3h8v18h-8z" />
                    </svg>
                    <span>Categories</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('customers.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('customers.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    <span>Customers</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('stock.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('stock.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                        <path d="M3.29 7L12 12l8.71-5" />
                        <path d="M12 22V12" />
                    </svg>
                    <span>Stock</span>
                </a>

                <a class="{{ $navItem }} {{ request()->routeIs('invoice.*') ? $active : 'text-slate-700' }}"
                    href="{{ route('invoice.index') }}">
                    <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13h8" />
                        <path d="M8 17h8" />
                    </svg>
                    <span>Invoice</span>
                </a>
            @endauth
        </div>

        <!-- Footer -->
        <div class="px-4 py-4 border-t border-slate-200">
            @auth
                <div class="mb-3 flex items-center justify-between rounded-xl bg-slate-100 px-3 py-2">
                    <div class="text-xs">
                        <div class="font-medium text-slate-800">{{ auth()->user()->name ?? 'User' }}</div>
                        <div class="text-slate-500">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                    <span
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white shadow-sm text-slate-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5z" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-full text-sm px-3 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 transition shadow-soft">
                        Logout
                    </button>
                </form>
            @else
                <a class="block text-center text-sm px-3 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 transition shadow-soft"
                    href="{{ route('login') }}">
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1">
        <div class="px-6 py-6">
            <div class="max-w-6xl mx-auto">
                @if(session('success'))
                    <div
                        class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div
                                class="mt-0.5 h-8 w-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 6L9 17l-5-5" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold">Success</div>
                                <div class="text-sm">{{ session('success') }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-8 w-8 rounded-xl bg-rose-600 text-white flex items-center justify-center">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold mb-1">Please fix the following:</div>
                                <ul class="list-disc ml-5 text-sm">
                                    @foreach($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Main content card -->
                <div class="rounded-3xl bg-white shadow-soft border border-slate-200 p-5 md:p-6">
                    @yield('content')
                </div>

                <!-- Footer note -->
                <div class="mt-6 text-center text-xs text-slate-500">
                    © {{ date('Y') }} {{ config('app.name', 'IMS') }} • Built with Laravel + Tailwind
                </div>
            </div>
        </div>
    </main>

</body>


</html>