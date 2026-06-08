@extends('layout.app')

@section('content')

<div class="container py-4 px-3">

    {{-- HEADER --}}
    <div class="text-center mb-5">

        <h1 class="fw-bold"
            style="color:#ff4f8b;">

            💖 Budget Tracker

        </h1>

        <p class="text-muted">

            Kelola pengeluaranmu dengan cantik dan rapi ✨

        </p>

    </div>

    {{-- CARD STATISTIK --}}
    <div class="row g-4 mb-4">

        {{-- HARIAN --}}
        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-lg rounded-4 h-100"
                 style="background: linear-gradient(135deg,#ff9ecf,#ffbfdc);">

                <div class="card-body text-white p-4">

                    <h6 class="fw-light">
                        🌸 Pengeluaran Hari Ini
                    </h6>

                    <h2 class="fw-bold fs-3 fs-md-2">

                        Rp {{ number_format($harian) }}

                    </h2>

                </div>

            </div>

        </div>

        {{-- BULANAN --}}
        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-lg rounded-4 h-100"
                 style="background: linear-gradient(135deg,#c084fc,#e9d5ff);">

                <div class="card-body text-white p-4">

                    <h6 class="fw-light">
                        🛍 Pengeluaran Bulan Ini
                    </h6>

                    <h2 class="fw-bold fs-3 fs-md-2">

                        Rp {{ number_format($bulanan) }}

                    </h2>

                </div>

            </div>

        </div>

        {{-- LIMIT --}}
        <div class="col-12 col-md-4">

            <div class="card border-0 shadow-lg rounded-4 h-100"
                 style="background: linear-gradient(135deg,#ffb86b,#ffd6a5);">

                <div class="card-body text-white p-4">

                    <div class="d-flex
                                justify-content-between
                                align-items-center">

                        <h6 class="fw-light mb-0">

                            💰 Limit Harian

                        </h6>

                        <div class="d-flex gap-2">

                            {{-- BUTTON SET --}}
                            <button
                                class="btn btn-sm btn-light rounded-circle"
                                data-bs-toggle="modal"
                                data-bs-target="#budgetModal">

                                ⚙️

                            </button>

                            {{-- BUTTON EDIT --}}
                            <button
                                class="btn btn-sm btn-light rounded-circle"

                                @if(!$budgetSudahDiatur)
                                    disabled
                                @else
                                    data-bs-toggle="modal"
                                    data-bs-target="#editBudgetModal"
                                @endif>

                                <i class="bi bi-pencil-fill"></i>

                            </button>

                        </div>

                    </div>

                    <h2 class="fw-bold mt-3">

                        Rp {{ number_format($limit) }}

                    </h2>

                    <small>

                        Budget:
                        Rp {{ number_format($budgetBulanan) }}

                    </small>

                    <br>

                    <small>

                        Dana Darurat:
                        Rp {{ number_format($danaDarurat) }}

                    </small>

                    <hr>

                    @if(!$pengajuan)

                        <button
                            class="btn btn-danger w-100 mt-2"
                            data-bs-toggle="modal"
                            data-bs-target="#danaDaruratModal">

                            🚑 Ajukan Dana Darurat

                        </button>

                    @elseif(!$danaDaruratCair)

                        <button
                            class="btn btn-warning w-100 mt-2"
                            disabled>

                            ⏳ Menunggu Pencairan

                        </button>

                    @else

                        <button
                            class="btn btn-success w-100 mt-2"
                            disabled>

                            ✅ Dana Darurat Cair

                        </button>

                    @endif
                    @if($pengajuan && !$danaDaruratCair)

                        <small class="text-white">

                            Cair pada:
                            {{ \Carbon\Carbon::parse($pengajuan->tanggal_cair)->format('d M Y') }}

                        </small>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- ALERT --}}
    @if($harian > $limit)

        <div class="alert border-0 rounded-4 shadow-sm py-3"
             style="background:#ffe0e6;color:#d63384;">

            🚨 Pengeluaran hari ini melebihi limit!

        </div>

    @elseif($harian > ($limit * 0.8))

        <div class="alert border-0 rounded-4 shadow-sm py-3"
             style="background:#fff4d6;color:#b08900;">

            ⚠️ Pengeluaran hampir mencapai limit!

        </div>

    @else

        <div class="alert border-0 rounded-4 shadow-sm py-3"
             style="background:#d1ffe8;color:#198754;">

            ✅ Pengeluaran masih aman~

        </div>

    @endif

    {{-- FORM --}}
    <div class="card border-0 shadow-lg rounded-4 mb-3">

        <div class="card-body p-4 p-md-5">

            <h4 class="fw-bold mb-4"
                style="color:#ff4f8b;">

                ✨ Tambah Pengeluaran

            </h4>

            <form action="/tambah" method="POST">

                @csrf

                {{-- NOMINAL --}}
                <div class="mb-3">

                    <label class="form-label fw-semibold">

                        Nominal

                    </label>

                    <input type="number"
                           name="nominal"
                           class="form-control rounded-4 border-0 shadow-sm p-3"
                           placeholder="Masukkan nominal..."
                           required>

                </div>

                {{-- KATEGORI --}}
                <div class="mb-3">

                    <label class="form-label fw-semibold">

                        Kategori

                    </label>

                    <select name="kategori"
                            class="form-select rounded-4 border-0 shadow-sm p-3">

                        <option>🍜 Makanan</option>
                        <option>🚌 Transportasi</option>
                        <option>🛍 Belanja</option>
                        <option>🎮 Hiburan</option>
                        <option>✨ Lainnya</option>

                    </select>

                </div>

                {{-- CATATAN --}}
                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Catatan

                    </label>

                    <textarea name="catatan"
                              class="form-control rounded-4 border-0 shadow-sm p-3"
                              rows="3"
                              placeholder="Tulis catatan lucu di sini..."></textarea>

                </div>

                {{-- BUTTON --}}
                <button class="btn text-white fw-bold rounded-4 py-3 px-4 w-100"
                        style="background:#ff4f8b;">

                    💖 Simpan Pengeluaran

                </button>

            </form>

        </div>

    </div>

    {{-- CHART --}}
    <div class="card border-0 shadow-lg rounded-4 mb-15">

        <div class="card-body p-4">

            <h4 class="fw-bold text-center mb-4"
                style="color:#ff4f8b;">

                📊 Analisis Pengeluaran

            </h4>

            <div class="chart-container mx-auto">

                <canvas
                    id="pieChart"
                    data-labels='@json($chart->pluck("kategori"))'
                    data-values='@json($chart->pluck("total"))'>
                </canvas>

            </div>

        </div>

    </div>

    {{-- BUTTON RIWAYAT --}}


</div>

{{-- RESPONSIVE STYLE --}}
<style>

.chart-container{
    position: relative;
    width: 100%;
    max-width: 350px;
    height: 350px;
}

@media (max-width:576px){

    .chart-container{
        height:280px;
    }

    h1{
        font-size: 2rem;
    }

    h2{
        font-size: 1.5rem !important;
    }

    h4{
        font-size: 1.2rem;
    }

}

</style>

<div class="modal fade"
     id="budgetModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    💖 Pengaturan Budget

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form
                action="/budget/update"
                method="POST">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">

                        <label>

                            Budget Bulanan

                        </label>

                        <input
                            type="number"
                            id="budgetBulanan"
                            name="budget_bulanan"
                            class="form-control"
                            value="{{ $budgetBulanan }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>

                            Dana Darurat

                        </label>

                        <input
                            type="number"
                            id="danaDarurat"
                            name="dana_darurat"
                            class="form-control"
                            value="{{ $danaDarurat }}"
                            required>

                    </div>

                    <hr>

                    <div>

                        <strong>

                            Budget Efektif:

                        </strong>

                        <span id="budgetEfektif">

                            Rp 0

                        </span>

                    </div>

                    <div>

                        <strong>

                            Estimasi Limit Harian:

                        </strong>

                        <span id="estimasiLimit">

                            Rp 0

                        </span>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn text-white"
                        style="background:#ff4f8b;">

                        Simpan 💖

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade"
     id="editBudgetModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    ✏️ Edit Budget

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form action="/budget/update"
                  method="POST">

                @csrf

                <div class="modal-body">

                    <div class="mb-3">

                        <label>
                            Budget Bulanan
                        </label>

                        <input
                            type="number"
                            name="budget_bulanan"
                            class="form-control"
                            value="{{ $budgetBulanan }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>
                            Dana Darurat
                        </label>

                        <input
                            type="number"
                            name="dana_darurat"
                            class="form-control"
                            value="{{ $danaDarurat }}"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn text-white"
                        style="background:#ff4f8b;">

                        Simpan Perubahan 💖

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade"
     id="bulanBaruModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-body text-center p-5">

                <h3 class="mb-3">

                    🌸 Bulan Baru Telah Tiba

                </h3>

                <p>

                    Saatnya mengatur budget bulan ini
                    agar pengeluaranmu tetap terkendali 💖

                </p>

                <div class="d-flex gap-2">

                    <button
                        class="btn flex-fill text-white"
                        style="background:#ff4f8b;"
                        id="btnAturBudget">

                        Atur Sekarang

                    </button>

                    <button
                        class="btn btn-light flex-fill"
                        data-bs-dismiss="modal">

                        Nanti Dulu

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="modal fade"
     id="danaDaruratModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content rounded-4 border-0">

            <div class="modal-header">

                <h5 class="modal-title">

                    🚑 Pengajuan Dana Darurat

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Anda akan menggunakan dana darurat sebesar

                <strong>

                    Rp {{ number_format($danaDarurat) }}

                </strong>

                <br><br>

                Dana akan diproses selama
                <strong>2 Hari</strong>.

                Setelah masa tunggu selesai,
                dana akan otomatis ditambahkan
                ke budget bulan ini sehingga
                limit harian meningkat.

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-light"
                    data-bs-dismiss="modal">

                    Batal

                </button>

                <form
                    action="/dana-darurat/ajukan"
                    method="POST">

                    @csrf

                    <button
                        class="btn text-white"
                        style="background:#ff4f8b;">

                        Saya Mengerti & Ajukan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener(
    'DOMContentLoaded',
    () => {

        const budget =
            document.getElementById(
                'budgetBulanan'
            );

        const darurat =
            document.getElementById(
                'danaDarurat'
            );

        function hitung()
        {
            const budgetValue =
                Number(
                    budget.value || 0
                );

            const daruratValue =
                Number(
                    darurat.value || 0
                );

            const efektif =
                budgetValue -
                daruratValue;

            const hari =
                new Date(
                    new Date().getFullYear(),
                    new Date().getMonth() + 1,
                    0
                ).getDate();

            const limit =
                Math.floor(
                    efektif / hari
                );

            document.getElementById(
                'budgetEfektif'
            ).innerText =
                'Rp ' +
                efektif.toLocaleString();

            document.getElementById(
                'estimasiLimit'
            ).innerText =
                'Rp ' +
                limit.toLocaleString();
        }

        budget.addEventListener(
            'input',
            hitung
        );

        darurat.addEventListener(
            'input',
            hitung
        );

        hitung();

    });

</script>

<script>

document.addEventListener(
    'DOMContentLoaded',
    () => {

        const budgetExpired =
            @json($budgetExpired);

        if (budgetExpired)
        {
            const bulanBaru =
                new bootstrap.Modal(
                    document.getElementById(
                        'bulanBaruModal'
                    )
                );

            bulanBaru.show();
        }

        document
            .getElementById(
                'btnAturBudget'
            )
            ?.addEventListener(
                'click',
                () => {

                    bootstrap.Modal
                        .getInstance(
                            document.getElementById(
                                'bulanBaruModal'
                            )
                        )
                        .hide();

                    const budgetModal =
                        new bootstrap.Modal(
                            document.getElementById(
                                'budgetModal'
                            )
                        );

                    budgetModal.show();

                }
            );

    });

</script>

<script>

async function initPush()
{
    if (
        !("serviceWorker" in navigator)
    ) {
        return;
    }

    const registration =
        await navigator
            .serviceWorker
            .register('/sw.js');

    const permission =
        await Notification
            .requestPermission();

    if (
        permission !== 'granted'
    ) {
        return;
    }

    const vapidKey =
    "{{ env('VAPID_PUBLIC_KEY') }}";

console.log(vapidKey);
console.log(vapidKey.length);

    const subscription =
        await registration.pushManager
            .subscribe({

                userVisibleOnly: true,

                applicationServerKey:
                urlBase64ToUint8Array(
                    "{{ env('VAPID_PUBLIC_KEY') }}"
                )

            });

    await fetch(
        '/push/subscribe',
        {
            method: 'POST',

            headers: {

                'Content-Type':
                    'application/json',

                'X-CSRF-TOKEN':
                    '{{ csrf_token() }}'

            },

            body:
                JSON.stringify(
                    subscription
                )
        }
    );
}

function urlBase64ToUint8Array(
    base64String
)
{
    const padding =
        '='.repeat(
            (4 - base64String.length % 4) % 4
        );

    const base64 =
        (
            base64String + padding
        )
        .replace(/\-/g, '+')
        .replace(/_/g, '/');

    const rawData =
        window.atob(base64);

    return Uint8Array.from(
        [...rawData].map(
            char =>
                char.charCodeAt(0)
        )
    );
}

initPush();

</script>

@endsection
