<nav class="layout-navbar navbar navbar-expand-lg bg-navbar-theme">
    <div class="container-fluid">
        <span class="navbar-brand">UTS PPWL</span>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>
