<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\PushNotificationController;

class KeuanganController extends Controller
{
    private function appNow()
    {
        return env('APP_TEST_DATE')
            ? Carbon::parse(env('APP_TEST_DATE'))
            : now();
    }

    public function dashboard()
    {
        $currentDate = $this->appNow();

        $today =
            $currentDate->format('Y-m-d');

        $month =
            $currentDate->month;

        $year =
            $currentDate->year;

        $bulanSekarang =
    $currentDate->format('Y-m');

        $harian = DB::table('pengeluaran')
        ->where('user_id', auth()->id())
            ->whereDate('tanggal', $today)
            ->sum('nominal');

        $bulanan = DB::table('pengeluaran')
        ->where('user_id', auth()->id())
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->sum('nominal');

        $setting = DB::table('settings')
        ->where('user_id', auth()->id())
        ->first();

        $budgetExpired = false;

if (
    !$setting ||
    $setting->bulan_budget != $currentDate->month ||
    $setting->tahun_budget != $currentDate->year
)
{
    $budgetExpired = true;

    if (
    $setting &&
    (
        !$setting->bulan_notif ||
        $setting->bulan_notif != $bulanSekarang
    )
)
    {
        PushNotificationController::kirimPush(

            auth()->id(),

            '🌸 Bulan Baru',

            'Saatnya mengatur budget bulan ini 💖'

        );

        DB::table('settings')
            ->where(
                'user_id',
                auth()->id()
            )
            ->update([
                'bulan_notif' => $bulanSekarang
            ]);
    }

    $budgetBulanan = 0;

    $danaDarurat = 0;
}
else
{
    $budgetBulanan =
        $setting->budget_bulanan;

    $danaDarurat =
        $setting->dana_darurat;
}

        $pengajuan =
            DB::table(
                'pengajuan_dana_darurat'
            )
            ->where(
                'user_id',
                auth()->id()
            )
            ->latest()
            ->first();

        $danaDaruratCair =
            false;

        if (
    $pengajuan &&
    !$pengajuan->sudah_cair &&
    $currentDate >=
    Carbon::parse(
        $pengajuan->tanggal_cair
    )
)
{
    DB::table(
        'pengajuan_dana_darurat'
    )
    ->where(
        'id',
        $pengajuan->id
    )
    ->update([

        'sudah_cair' => true,

        'updated_at' => now()

    ]);

    PushNotificationController::kirimPush(

        auth()->id(),

        '💖 Dana Darurat Cair',

        'Dana darurat telah berhasil dicairkan.'

    );

    $danaDaruratCair = true;
}
elseif (
    $pengajuan &&
    $pengajuan->sudah_cair
)
{
    $danaDaruratCair = true;
}

        if ($danaDaruratCair)
        {
            $budgetEfektif =
                $budgetBulanan;
        }
        else
        {
            $budgetEfektif =
                max(
                    0,
                    $budgetBulanan -
                    $danaDarurat
                );
        }

        $jumlahHari = $currentDate->daysInMonth;

        $limit =
            floor(
                $budgetEfektif /
                $jumlahHari
            );

            if (
    $setting &&
    $setting->tanggal_notif_hampir != $today &&
    $limit > 0 &&
    $harian >= ($limit * 0.8) &&
    $harian <= $limit
)
{
    PushNotificationController::kirimPush(

        auth()->id(),

        '⚠️ Limit Hampir Habis',

        'Pengeluaran hari ini sudah mencapai 80% dari limit harian.'

    );

    DB::table('settings')
        ->where('user_id', auth()->id())
        ->update([
            'tanggal_notif_hampir' => $today
        ]);
}

if (
    $setting &&
    $setting->tanggal_notif_terlampaui != $today &&
    $limit > 0 &&
    $harian > $limit
)
{
    PushNotificationController::kirimPush(

        auth()->id(),

        '🚨 Limit Terlampaui',

        'Pengeluaran hari ini telah melebihi limit harian.'

    );

    DB::table('settings')
        ->where('user_id', auth()->id())
        ->update([
            'tanggal_notif_terlampaui' => $today
        ]);
}

        $chart = DB::table('pengeluaran')
        ->where('user_id', auth()->id())
            ->select(
                'kategori',
                DB::raw('SUM(nominal) as total')
            )
            ->groupBy('kategori')
            ->get();

        $budgetSudahDiatur = $budgetBulanan > 0;

        return view('dashboard', compact(
            'harian',
            'bulanan',
            'limit',
            'budgetBulanan',
            'danaDarurat',
            'budgetExpired',
            'budgetSudahDiatur',
            'pengajuan',
            'danaDaruratCair',
            'chart'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nominal' => 'required|numeric',
            'kategori' => 'required',
        ]);

        DB::table('pengeluaran')->insert([

            'user_id' => auth()->id(),

            'tanggal' => date('Y-m-d'),

            'nominal' => $request->nominal,

            'kategori' => $request->kategori,

            'catatan' => $request->catatan,

            'created_at' => now(),

            'updated_at' => now()

        ]);

        return redirect('/')->with('success', 'Data berhasil ditambahkan');
    }

    public function riwayat()
    {
        $data = DB::table('pengeluaran')
            ->where('user_id', auth()->id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('riwayat', compact('data'));
    }

    public function delete($id)
    {
        DB::table('pengeluaran')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect('/riwayat');
    }
    public function updateBudget(Request $request)
    {
        $request->validate([
            'budget_bulanan' => 'required|numeric|min:0',
            'dana_darurat' => 'required|numeric|min:0'
        ]);

        $budgetBulanan = $request->budget_bulanan;

        $danaDarurat = $request->dana_darurat;

        DB::table('settings')
        ->updateOrInsert(

            ['user_id' => auth()->id()],

            [
    'budget_bulanan' => $budgetBulanan,

    'dana_darurat' => $danaDarurat,

    'bulan_budget' => now()->month,

    'tahun_budget' => now()->year,

    'bulan_notif' => $bulanSekarang ?? now()->format('Y-m'),

    'tanggal_notif_hampir' => null,

    'tanggal_notif_terlampaui' => null,

    'updated_at' => now(),

    'created_at' => now()
]

        );

        return redirect('/')
            ->with(
                'success',
                'Budget berhasil diperbarui 💖'
            );
    }

    public function ajukanDanaDarurat()
    {
        $setting =
            DB::table('settings')
            ->where(
                'user_id',
                auth()->id()
            )
            ->first();

        if (!$setting) {

            return back();

        }

        $cek =
    DB::table(
        'pengajuan_dana_darurat'
    )
    ->where(
        'user_id',
        auth()->id()
    )
    ->where(
        'sudah_cair',
        false
    )
    ->exists();

if ($cek)
{
    return back()->with(
        'error',
        'Masih ada pengajuan dana darurat yang diproses.'
    );
}

        DB::table(
            'pengajuan_dana_darurat'
        )->insert([

            'user_id' =>
                auth()->id(),

            'nominal' =>
                $setting->dana_darurat,

            'tanggal_pengajuan' =>
                now(),

            'tanggal_cair' =>
                now()->addDays(1),

            'created_at' =>
                now(),

            'updated_at' =>
                now()

        ]);

        return back()->with(
            'success',
            'Dana darurat berhasil diajukan 💖'
        );
    }
}
