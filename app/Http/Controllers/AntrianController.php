<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function guest()
    {
        return view('guest');
    }

    public function daftar(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
        ]);

        $nomorTerakhir = Antrian::max('nomor') ?? 0;
        $nomorBaru = $nomorTerakhir + 1;

        $antrian = Antrian::create([
            'nomor' => $nomorBaru,
            'nama' => $request->nama,
            'status' => 'menunggu',
        ]);

        return redirect()->route('guest.nomor', $antrian->id);
    }

    public function nomor($id)
    {
        $antrian = Antrian::findOrFail($id);

        return view('nomor', compact('antrian'));
    }

    public function admin()
{
    $menunggu = Antrian::where('status', 'menunggu')
        ->orderBy('nomor', 'asc')
        ->get();

    $terlambat = Antrian::where('status', 'terlambat')
        ->orderBy('nomor', 'asc')
        ->get();

    $dipanggil = Antrian::where('status', 'dipanggil')
        ->latest('called_at')
        ->first();

    return view('admin', compact('menunggu', 'terlambat', 'dipanggil'));
}

public function statistik(Request $request)
{
    $validated = $request->validate([
        'tanggal' => 'nullable|date_format:Y-m-d',
    ]);

    $tanggal = $validated['tanggal'] ?? now()->toDateString();
    $adalahHariIni = $tanggal === now()->toDateString();

    $baseQuery = Antrian::whereDate('created_at', $tanggal);

    $totalTiket = (clone $baseQuery)->count();
    $sudahDilayani = (clone $baseQuery)
        ->whereIn('status', ['dipanggil', 'selesai'])
        ->count();
    $terlambat = (clone $baseQuery)
        ->where('status', 'terlambat')
        ->count();

    $tiketDipanggil = (clone $baseQuery)
        ->whereNotNull('called_at')
        ->get(['created_at', 'called_at']);

    $durasiTungguMenit = $tiketDipanggil
        ->filter(fn ($item) => $item->created_at && $item->called_at && $item->called_at->greaterThanOrEqualTo($item->created_at))
        ->map(fn ($item) => ($item->called_at->getTimestamp() - $item->created_at->getTimestamp()) / 60);

    $jumlahSampelTunggu = $durasiTungguMenit->count();
    $rataRataWaktuTunggu = $jumlahSampelTunggu > 0
        ? round($durasiTungguMenit->avg(), 1)
        : null;

    $jumlahPerJam = (clone $baseQuery)
        ->selectRaw('HOUR(created_at) as jam, COUNT(*) as total')
        ->whereRaw('HOUR(created_at) BETWEEN 8 AND 16')
        ->groupBy('jam')
        ->pluck('total', 'jam');

    $tiketPerJam = [];
    for ($jam = 8; $jam <= 16; $jam++) {
        $tiketPerJam[] = [
            'jam' => sprintf('%02d.00', $jam),
            'total' => (int) ($jumlahPerJam[$jam] ?? 0),
        ];
    }

    $maksPerJam = max(array_column($tiketPerJam, 'total') ?: [0]);
    $totalJamOperasional = array_sum(array_column($tiketPerJam, 'total'));

    return view('statistik', compact(
        'tanggal',
        'adalahHariIni',
        'totalTiket',
        'sudahDilayani',
        'terlambat',
        'rataRataWaktuTunggu',
        'jumlahSampelTunggu',
        'tiketPerJam',
        'maksPerJam',
        'totalJamOperasional'
    ));
}

public function riwayat(Request $request)
{
    $validated = $request->validate([
        'tanggal' => 'nullable|date_format:Y-m-d',
        'status' => 'nullable|in:semua,menunggu,dipanggil,selesai,terlambat,batal',
    ]);

    $tanggal = $validated['tanggal'] ?? now()->toDateString();
    $status = $validated['status'] ?? 'semua';
    $adalahHariIni = $tanggal === now()->toDateString();

    $riwayat = Antrian::whereDate('created_at', $tanggal)
        ->when($status !== 'semua', function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->orderBy('nomor', 'asc')
        ->paginate(10)
        ->withQueryString();

    return view('riwayat', compact(
        'riwayat',
        'tanggal',
        'status',
        'adalahHariIni'
    ));
}

public function batalkan(Request $request, $id)
{
    $antrian = Antrian::findOrFail($id);

    $redirectParams = array_filter([
        'tanggal' => $request->input('tanggal'),
        'status' => $request->input('status'),
    ], fn ($value) => $value !== null && $value !== '');

    if (!in_array($antrian->status, ['menunggu', 'terlambat'], true)) {
        return redirect()
            ->route('admin.riwayat', $redirectParams)
            ->with('error', 'Hanya antrian berstatus Menunggu atau Terlambat yang dapat dibatalkan.');
    }

    $antrian->update([
        'status' => 'batal',
    ]);

    return redirect()
        ->route('admin.riwayat', $redirectParams)
        ->with('success', 'Antrian nomor ' . str_pad($antrian->nomor, 3, '0', STR_PAD_LEFT) . ' berhasil dibatalkan.');
}

public function panggilBerikutnya()
{
    // Ambil antrian pertama yang masih menunggu
    $antrian = Antrian::where('status', 'menunggu')
        ->orderBy('nomor', 'asc')
        ->first();

    // Kalau tidak ada antrian menunggu
    if (!$antrian) {
        return redirect()->route('admin')->with('error', 'Tidak ada antrian yang menunggu.');
    }

    // Antrian yang sebelumnya dipanggil dianggap selesai
    Antrian::where('status', 'dipanggil')
        ->update([
            'status' => 'selesai',
        ]);

    // Update antrian baru menjadi dipanggil
    $antrian->update([
        'status' => 'dipanggil',
        'called_at' => now(),
    ]);

    return redirect()->route('admin')->with('success', 'Nomor antrian berhasil dipanggil.');
}

public function tandaiTerlambat($id)
{
    $antrian = Antrian::findOrFail($id);

    if ($antrian->status !== 'menunggu') {
        return redirect()->route('admin')->with('error', 'Antrian ini tidak bisa ditandai terlambat.');
    }

    $antrian->update([
        'status' => 'terlambat',
    ]);

    return redirect()->route('admin')->with('success', 'Antrian berhasil dimasukkan ke list terlambat.');
}

public function panggilTerlambat($id)
{
    $antrian = Antrian::findOrFail($id);

    if ($antrian->status !== 'terlambat') {
        return redirect()->route('admin')->with('error', 'Antrian ini bukan antrian terlambat.');
    }

    Antrian::where('status', 'dipanggil')
        ->update([
            'status' => 'selesai',
        ]);

    $antrian->update([
        'status' => 'dipanggil',
        'called_at' => now(),
    ]);

    return redirect()->route('admin')->with('success', 'Antrian terlambat berhasil dipanggil.');
}

public function papan()
{
    $dipanggil = Antrian::where('status', 'dipanggil')
        ->latest('called_at')
        ->first();

    $menunggu = Antrian::where('status', 'menunggu')
        ->orderBy('nomor', 'asc')
        ->limit(5)
        ->get();

    return view('papan', compact('dipanggil', 'menunggu'));
}

public function stream()
{
    $dipanggil = Antrian::where('status', 'dipanggil')
        ->latest('called_at')
        ->first();

    $menunggu = Antrian::where('status', 'menunggu')
        ->orderBy('nomor', 'asc')
        ->limit(10)
        ->get();

    $terlambat = Antrian::where('status', 'terlambat')
        ->orderBy('nomor', 'asc')
        ->get();

    $data = [
        'dipanggil' => $dipanggil ? [
            'id' => $dipanggil->id,
            'nomor' => $dipanggil->nomor,
            'nomor_format' => str_pad($dipanggil->nomor, 3, '0', STR_PAD_LEFT),
            'nama' => $dipanggil->nama,
            'status' => $dipanggil->status,
            'called_at' => $dipanggil->called_at,
        ] : null,

        'menunggu' => $menunggu->map(function ($item) {
            return [
                'id' => $item->id,
                'nomor' => $item->nomor,
                'nomor_format' => str_pad($item->nomor, 3, '0', STR_PAD_LEFT),
                'nama' => $item->nama,
                'status' => $item->status,
            ];
        })->values(),

        'terlambat' => $terlambat->map(function ($item) {
            return [
                'id' => $item->id,
                'nomor' => $item->nomor,
                'nomor_format' => str_pad($item->nomor, 3, '0', STR_PAD_LEFT),
                'nama' => $item->nama,
                'status' => $item->status,
            ];
        })->values(),
    ];

    return response(
        "retry: 3000\n" .
        "event: queue-update\n" .
        "data: " . json_encode($data) . "\n\n",
        200,
        [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'close',
            'X-Accel-Buffering' => 'no',
        ]
    );
}

}