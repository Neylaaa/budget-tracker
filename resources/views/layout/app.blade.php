<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Budget Tracker</title>

    {{-- BOOTSTRAP ICON --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body style="background:#fff5f8;">

    {{-- =========================
        DESKTOP NAVBAR
    ========================== --}}
    <nav class="navbar navbar-dark shadow-sm sticky-top desktop-navbar"
         style="background:linear-gradient(135deg,#ff4f8b,#ff7eb3);">

        <div class="container px-3">

            {{-- LOGO --}}
            <a href="/"
               class="navbar-brand fw-bold fs-4">

                💖 Budget Tracker

            </a>

            {{-- MENU --}}
            <div class="d-flex align-items-center gap-2">

                {{-- DASHBOARD --}}
                <a href="/"
                   class="nav-icon">

                    <i class="bi bi-house-fill"></i>

                </a>

                {{-- RIWAYAT --}}
                <a href="/riwayat"
                   class="nav-icon">

                    <i class="bi bi-clock-history"></i>

                </a>

                {{-- NOTIFIKASI --}}
                <a href="/notifikasi"
                   class="nav-icon position-relative">

                    <i class="bi bi-bell-fill"></i>

                    @if($jumlahNotifBelumDibaca > 0)

<span class="badge bg-danger">

    {{ $jumlahNotifBelumDibaca }}

</span>

@endif

                </a>

                {{-- PROFIL --}}
                <a href="/profil"
                   class="nav-icon">

                    <i class="bi bi-person-circle"></i>

                </a>

            </div>

        </div>

    </nav>

    {{-- =========================
        CONTENT
    ========================== --}}
    <main class="py-4 content-wrapper">

        @yield('content')

    </main>

    {{-- =========================
            MOBILE BOTTOM NAVIGATION
        ========================= --}}
        <nav class="bottom-nav d-md-none">

            {{-- HOME --}}
            <a href="/"
               class="bottom-link {{ request()->is('/') ? 'active' : '' }}">

                <i class="bi bi-house-fill"></i>

                <span>Home</span>

            </a>

            {{-- RIWAYAT --}}
            <a href="/riwayat"
               class="bottom-link {{ request()->is('riwayat') ? 'active' : '' }}">

                <i class="bi bi-clock-history"></i>

                <span>Riwayat</span>

            </a>

        {{-- NOTIFIKASI --}}
<a href="/notifikasi"
    class="bottom-link position-relative {{ request()->is('notifikasi') ? 'active' : '' }}">

    <i class="bi bi-bell-fill"></i>

    <span>Notif</span>

    @if($jumlahNotifBelumDibaca > 0)

        <small class="notif-badge">

            {{ $jumlahNotifBelumDibaca }}

        </small>

    @endif

</a>

        {{-- PROFIL --}}
            <a href="/profil"
               class="bottom-link {{ request()->is('profil') ? 'active' : '' }}">

                <i class="bi bi-person-circle"></i>

                <span>Profil</span>

            </a>


    </nav>

</body>

<style>

body{
    min-height:100vh;
}

/* =========================
    DESKTOP NAVBAR
========================= */

.desktop-navbar{
    display:block;
}

.nav-icon{
    width:45px;
    height:45px;
    border-radius:50%;
    background:rgba(255,255,255,0.2);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:1.2rem;
    text-decoration:none;
    transition:0.3s;
}

.nav-icon:hover{
    background:white;
    color:#ff4f8b;
    transform:translateY(-2px);
}

.navbar-brand{
    letter-spacing:0.5px;
}

/* =========================
    BOTTOM NAVIGATION
========================= */

.bottom-nav{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:white;
    box-shadow:0 -2px 20px rgba(0,0,0,0.08);
    display:flex;
    justify-content:space-around;
    align-items:center;
    padding:10px 0;
    z-index:999;
    border-top-left-radius:20px;
    border-top-right-radius:20px;
}

.bottom-link{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    color:#999;
    font-size:0.8rem;
    position:relative;
    transition:0.3s;
}

.bottom-link i{
    font-size:1.3rem;
    margin-bottom:3px;
}

/* halaman aktif */
.bottom-link.active{
    color:#ff4f8b;
}

.bottom-link.active i{
    transform:scale(1.1);
}

/* hover */
.bottom-link:hover{
    color:#ff4f8b;
}

.notif-badge{
    position:absolute;
    top:-2px;
    right:-8px;
    background:#ff4f8b;
    color:white;
    width:18px;
    height:18px;
    border-radius:50%;
    font-size:0.6rem;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* =========================
    MOBILE
========================= */

@media (max-width:768px){

    /* sembunyikan navbar atas */
    .desktop-navbar{
        display:none;
    }

    /* kasih ruang supaya content tidak ketutup nav bawah */
    .content-wrapper{
        padding-bottom:90px;
    }

}

/* =========================
    DESKTOP
========================= */

@media (min-width:769px){

    .bottom-nav{
        display:none;
    }

}

</style>

</html>
