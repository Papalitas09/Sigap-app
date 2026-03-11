<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // 1. Menampilkan Form Lapor
    public function index()
    {
        // Query: "Tampilkan laporan milik SAYA saja"
        // Logika: WHERE user_id = ID Saya yang sedang login
        $reports = Report::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.lapor', compact('reports'));
    }

    // 2. Memproses Data & Foto (Jantung Materi Hari Ini)
    public function store(Request $request)
    {
        // A. Validasi (Cek Kelengkapan)
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maks
        ]);
        // B. Logika Upload Foto (Anti-Error)
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Simpan foto ke folder 'storage/app/public/reports'
            $imagePath = $request->file('image')->store('reports', 'public');
        }
        // C. Simpan ke Database
        Report::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location, // Nama Lokasi (Opsional)
            'latitude' => $request->latitude, // [BARU] Koordinat Lat
            'longitude' => $request->longitude, // [BARU] Koordinat Long
            'image' => $imagePath,
            'status' => '0',
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil
dikirim!');
    }

    public function show(Report $report)
    {
        // Mengambil data detail laporan beserta User (pelapor)
        // dan Responses (tanggapan) jika ada.
        // Konsep: Route Model Binding (Otomatis cari ID)
        $report->load(['user', 'responses.user']);

        return view('admin.detail', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        // Validasi input status
        $data = $request->validate([
            'status' => 'required|in:0,proses,selesai',
        ]);
        // Update data di database
        $report->update($data);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    // 5 Fungsi Cetak PDF
    public function exportPdf()
    {
        // Ambil semua data laporan
        $reports = Report::all();
        // Load View khusus PDF (nanti kita buat)
        $pdf = Pdf::loadView('admin.print', ['reports' => $reports]);

        // Download file
        return $pdf->download('laporan-pengaduan.pdf');
    }
}
