@extends('layout.app')

@section('content')

<div class="container py-4 px-3">

    {{-- HEADER --}}
    <div class="text-center mb-5">

        <h1 class="fw-bold"
            style="color:#ff4f8b;">

            📖 Riwayat Pengeluaran

        </h1>

        <p class="text-muted">

            Semua pengeluaran kamu tersimpan rapi di sini ✨

        </p>

    </div>

    {{-- CARD TABLE --}}
    <div class="card border-0 shadow-lg rounded-4 mb-13">

        <div class="card-body p-3 p-md-4">

            {{-- MOBILE CARD VIEW --}}
            <div class="d-block d-md-none">

                @foreach($data as $d)

                <div class="card border-0 shadow-sm rounded-4 mb-3">

                    <div class="card-body">

                        {{-- TANGGAL --}}
                        <div class="mb-2">

                            <small class="text-muted d-block">
                                📅 Tanggal
                            </small>

                            <span class="fw-semibold">
                                {{ $d->tanggal }}
                            </span>

                        </div>

                        {{-- KATEGORI --}}
                        <div class="mb-2">

                            <small class="text-muted d-block">
                                🏷 Kategori
                            </small>

                            <span class="badge rounded-pill px-3 py-2"
                                  style="background:#ffd6e8;color:#d63384;">

                                {{ $d->kategori }}

                            </span>

                        </div>

                        {{-- NOMINAL --}}
                        <div class="mb-2">

                            <small class="text-muted d-block">
                                💸 Nominal
                            </small>

                            <span class="fw-bold"
                                  style="color:#ff4f8b;">

                                Rp {{ number_format($d->nominal) }}

                            </span>

                        </div>

                        {{-- CATATAN --}}
                        <div class="mb-3">

                            <small class="text-muted d-block">
                                📝 Catatan
                            </small>

                            <span class="text-muted">

                                {{ $d->catatan ?: '-' }}

                            </span>

                        </div>

                        {{-- BUTTON --}}
                        <a href="/hapus/{{ $d->id }}"
                           class="btn w-100 rounded-4 text-white py-2"
                           style="background:#ff6b81;">

                            🗑 Hapus

                        </a>

                    </div>

                </div>

                @endforeach

            </div>

            {{-- DESKTOP TABLE VIEW --}}
            <div class="table-responsive d-none d-md-block">

                <table class="table align-middle">

                    <thead>

                        <tr style="color:#ff4f8b;">

                            <th>📅 Tanggal</th>
                            <th>🏷 Kategori</th>
                            <th>💸 Nominal</th>
                            <th>📝 Catatan</th>
                            <th>⚡ Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($data as $d)

                        <tr class="border-bottom">

                            <td class="fw-semibold">

                                {{ $d->tanggal }}

                            </td>

                            <td>

                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#ffd6e8;color:#d63384;">

                                    {{ $d->kategori }}

                                </span>

                            </td>

                            <td class="fw-bold"
                                style="color:#ff4f8b;">

                                Rp {{ number_format($d->nominal) }}

                            </td>

                            <td class="text-muted">

                                {{ $d->catatan }}

                            </td>

                            <td>

                                <a href="/hapus/{{ $d->id }}"
                                   class="btn btn-sm rounded-4 text-white px-3"
                                   style="background:#ff6b81;">

                                    🗑 Hapus

                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


        </div>

    </div>

</div>

<style>

@media (max-width:576px){

    h1{
        font-size:2rem;
    }

}

</style>

@endsection
