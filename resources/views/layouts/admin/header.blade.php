{{-- Start Header --}}
<nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between w-100" id="navbarSupportedContent">
            <div class="d-flex align-items-center">
                <span class="text-gray-600 small">Panel Pengelola &mdash; Sistem Pemesanan &amp; Pemotongan Kertas</span>
            </div>
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle pt-1 px-0" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="media d-flex align-items-center">
                            <span class="avatar rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                                style="width:36px;height:36px;font-weight:700;">
                                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                            </span>
                            <div class="media-body ms-2 text-dark align-items-center d-none d-lg-block">
                                <span class="mb-0 font-small fw-bold text-gray-900">{{ auth()->user()->nama }}</span>
                                <span class="d-block small text-gray-500">{{ ucfirst(auth()->user()->role) }}</span>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dashboard-dropdown dropdown-menu-end mt-2 py-1">
                        <div class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-bold">{{ auth()->user()->nama }}</div>
                            <div class="small text-gray-500">{{ auth()->user()->email }}</div>
                        </div>
                        <form method="POST" action="{{ route('auth.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                Keluar / Log out
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
{{-- End Header --}}
