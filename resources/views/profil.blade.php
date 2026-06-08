@extends('layout.app')

@section('content')

<div class="container py-4">

    <h2
        class="fw-bold mb-4"
        style="color:#ff4f8b;">

        👤 Profil

    </h2>

    {{-- NAMA --}}
    <div class="card border-0 shadow rounded-4 mb-4">

        <div class="card-body">

            <h5>

                ✏️ Ubah Nama

            </h5>

            <form
                action="/profil/update-name"
                method="POST">

                @csrf

                <input
                    type="text"
                    name="name"
                    class="form-control mb-3"
                    value="{{ auth()->user()->name }}">

                <button
                    class="btn text-white"
                    style="background:#ff4f8b;">

                    Simpan Nama

                </button>

            </form>

        </div>

    </div>

    {{-- PASSWORD --}}
    <div class="card border-0 shadow rounded-4 mb-4">

        <div class="card-body">

            <h5>

                🔒 Ganti Password

            </h5>

            <form
                action="/profil/update-password"
                method="POST">

                @csrf

                <input
                    type="password"
                    name="old_password"
                    class="form-control mb-3"
                    placeholder="Password lama">

                <input
                    type="password"
                    name="password"
                    class="form-control mb-3"
                    placeholder="Password baru">

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control mb-3"
                    placeholder="Konfirmasi password">

                <button
                    class="btn btn-warning">

                    Ganti Password

                </button>

            </form>

        </div>

    </div>

    {{-- LOGOUT --}}
    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <h5>

                🚪 Logout

            </h5>

            <form
                action="/logout"
                method="POST">

                @csrf

                <button
                    class="btn btn-danger">

                    Keluar dari Akun

                </button>

            </form>

        </div>

    </div>

</div>

@endsection
