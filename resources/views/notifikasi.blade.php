@extends('layout.app')

@section('content')

<div class="container py-4">

    <h2
        class="fw-bold mb-4"
        style="color:#ff4f8b;">

        🔔 Notifikasi

    </h2>

    @forelse(
        $notifications
        as $item
    )

        <div
    class="card border-0 shadow-sm rounded-4 mb-3
    {{ $item->is_read ? '' : 'border border-danger' }}">

    <div class="card-body">

        <div
            class="d-flex justify-content-between align-items-start">

            <div>

                <h5 class="fw-bold">

                    {{ $item->title }}

                </h5>

                <p class="mb-1">

                    {{ $item->message }}

                </p>

                <small class="text-muted">

                    {{ \Carbon\Carbon::parse(
                        $item->created_at
                    )->format(
                        'd M Y H:i'
                    ) }}

                </small>

            </div>

            @if(!$item->is_read)

                <a
                    href="/notifikasi/baca/{{ $item->id }}"
                    class="btn btn-sm btn-success rounded-pill">

                    ✓ Baca

                </a>

            @else

                <span
                    class="badge bg-success">

                    Dibaca

                </span>

            @endif

        </div>

    </div>

</div>

    @empty

        <div
            class="card border-0 shadow rounded-4">

            <div
                class="card-body text-center">

                <h4>

                    💖

                </h4>

                <p
                    class="mb-0">

                    Belum ada notifikasi

                </p>

            </div>

        </div>

    @endforelse

</div>

@endsection
