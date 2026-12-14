<nav lang="et" aria-label="Peamenüü" class="navbar justify-between gap-2 bg-base-200 px-4 shadow-sm">
    <a class="btn btn-ghost text-xl" href="{{ route('home') }}">Blogi</a>

    <details class="dropdown dropdown-end lg:hidden">
        <summary class="btn btn-ghost">Menüü</summary>
        <ul class="menu dropdown-content z-10 w-56 rounded-box bg-base-100 p-2 shadow">
            @include('partials.nav-items')
        </ul>
    </details>

    <ul class="menu menu-horizontal hidden lg:flex">
        @include('partials.nav-items')
    </ul>
</nav>
