<li><a href="{{ route('home') }}" @class(['menu-active' => request()->routeIs('home')])>Avaleht</a></li>
<li><a href="{{ route('buttons') }}" @class(['menu-active' => request()->routeIs('buttons')])>Buttons</a></li>
@auth
    <li>
        <details>
            <summary @class(['menu-active' => request()->routeIs('admin.posts.*')])>Haldus</summary>
            <ul class="z-10 min-w-36 rounded-box bg-base-100 p-2">
                <li><a href="{{ route('admin.posts.index') }}" @class(['menu-active' => request()->routeIs('admin.posts.index', 'admin.posts.show', 'admin.posts.edit')])>Postitused</a></li>
                <li><a href="{{ route('admin.posts.create') }}" @class(['menu-active' => request()->routeIs('admin.posts.create')])>Uus postitus</a></li>
            </ul>
        </details>
    </li>
    <li><a href="{{ route('dashboard') }}" @class(['menu-active' => request()->routeIs('dashboard')])>Dashboard</a></li>
    <li><a href="{{ route('profile.edit') }}" @class(['menu-active' => request()->routeIs('profile.*')])>Profiil</a></li>
    <li>
        <form class="p-0" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full cursor-pointer px-3 py-1 text-start">Logi välja</button>
        </form>
    </li>
@endauth
@guest
    <li><a href="{{ route('login') }}" @class(['menu-active' => request()->routeIs('login')])>Logi sisse</a></li>
    <li><a href="{{ route('register') }}" @class(['menu-active' => request()->routeIs('register')])>Registreeru</a></li>
@endguest
