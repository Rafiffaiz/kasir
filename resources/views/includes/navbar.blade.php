<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/dashboard">
            <span class="badge bg-primary">K</span>
            <span>KASIR</span>
        </a>

        {{-- Toggle mobile --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-1
                        {{ request()->is('dashboard') ? 'active fw-semibold text-primary' : '' }}"
                        href="/dashboard">
                        🏠 Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-1
                        {{ request()->is('pelanggan*') ? 'active fw-semibold text-primary' : '' }}"
                        href="/pelanggan">
                        👤 Pelanggan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-1
                        {{ request()->is('produk*') ? 'active fw-semibold text-primary' : '' }}"
                        href="/produk">
                        📦 Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-1
                        {{ request()->is('transaksi*') ? 'active fw-semibold text-primary' : '' }}"
                        href="/transaksi/create">
                        💳 Transaksi
                    </a>
                </li>

            </ul>

            {{-- Logout --}}
            <form action="/logout" method="post" class="d-flex">
                @csrf
                <button class="btn btn-outline-danger btn-sm px-3">
                    🚪 Logout
                </button>
            </form>
        </div>
    </div>
</nav>
