<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AdminController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $password = (string) $request->input('password');
        $adminPassword = (string) config('app.admin_password');

        // Password diambil dari config (ADMIN_PASSWORD di .env), tanpa default
        if ($adminPassword !== '' && hash_equals($adminPassword, $password)) {
            $request->session()->regenerate();
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang di CMS Indonesia SEZ Outlook 2026');
        }

        return back()->with('error', 'Kata sandi salah. Silakan coba lagi.');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('admin.login')->with('info', 'Anda telah keluar dari CMS.');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard(Request $request)
    {
        if (!session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $query = Registration::query();

        // Filter search
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('organization', 'like', "%{$search}%")
                  ->orWhere('reg_code', 'like', "%{$search}%");
            });
        }

        // Filter type
        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('type', $type);
            }
        }

        // Filter status
        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $registrations = $query->latest()->paginate(20)->withQueryString();

        // Metrics
        $metrics = [
            'total' => Registration::count(),
            'umum' => Registration::where('type', 'umum')->count(),
            'investor' => Registration::where('type', 'investor')->count(),
            'confirmed' => Registration::where('status', 'confirmed')->count(),
            'under_review' => Registration::where('status', 'under_review')->count(),
            'approved' => Registration::where('status', 'approved')->count(),
            'checked_in' => Registration::where('is_checked_in', true)->count(),
        ];

        return view('admin.dashboard', compact('registrations', 'metrics'));
    }

    /**
     * Update status (e.g. approve / reject)
     */
    public function updateStatus(Request $request, $id)
    {
        if (!session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $registration = Registration::findOrFail($id);
        $status = $request->input('status');

        if (in_array($status, ['confirmed', 'under_review', 'approved', 'rejected'])) {
            $registration->status = $status;
            $registration->save();
            return response()->json([
                'success' => true,
                'message' => "Status pendaftar {$registration->reg_code} berhasil diubah menjadi " . strtoupper($status)
            ]);
        }

        return response()->json(['error' => 'Status tidak valid'], 400);
    }

    /**
     * Toggle Check In
     */
    public function toggleCheckIn($id)
    {
        if (!session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $registration = Registration::findOrFail($id);
        $registration->is_checked_in = !$registration->is_checked_in;
        $registration->checked_in_at = $registration->is_checked_in ? now() : null;
        $registration->save();

        return response()->json([
            'success' => true,
            'is_checked_in' => $registration->is_checked_in,
            'message' => $registration->is_checked_in 
                ? "{$registration->full_name} berhasil check-in on-site." 
                : "Check-in {$registration->full_name} dibatalkan."
        ]);
    }

    /**
     * Delete Registration
     */
    public function destroy($id)
    {
        if (!session('admin_authenticated')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $registration = Registration::findOrFail($id);
        $code = $registration->reg_code;
        $registration->delete();

        return response()->json([
            'success' => true,
            'message' => "Data pendaftaran {$code} berhasil dihapus."
        ]);
    }

    /**
     * Export to Excel (.xlsx) using PhpSpreadsheet
     */
    public function exportExcel(Request $request)
    {
        if (!session('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        $query = Registration::query();

        if ($type = $request->input('type')) {
            if ($type !== 'all') {
                $query->where('type', $type);
            }
        }

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $items = $query->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peserta SEZ 2026');

        // Header Styling
        $headers = [
            'A1' => 'No',
            'B1' => 'Kode Registrasi',
            'C1' => 'Kategori',
            'D1' => 'Nama Lengkap',
            'E1' => 'Jabatan',
            'F1' => 'Instansi / Perusahaan',
            'G1' => 'Email',
            'H1' => 'No Kontak / WhatsApp',
            'I1' => 'Kategori / Sektor Usaha',
            'J1' => 'Tipe Kehadiran',
            'K1' => '1-on-1 Matching',
            'L1' => 'Status Verifikasi',
            'M1' => 'Check-in Onsite',
            'N1' => 'Waktu Pendaftaran',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        // Style the header row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF0B1E4F'], // Navy SEZ
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFCBD5E1'],
                ],
            ],
        ];

        $sheet->getStyle('A1:N1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Fill data
        $row = 2;
        foreach ($items as $index => $item) {
            $detailKategori = $item->type === 'investor' 
                ? ($item->business_sector ?? '-') 
                : ($item->category_type ?? '-');

            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $item->reg_code);
            $sheet->setCellValue("C{$row}", strtoupper($item->type));
            $sheet->setCellValue("D{$row}", $item->full_name);
            $sheet->setCellValue("E{$row}", $item->job_title);
            $sheet->setCellValue("F{$row}", $item->organization);
            $sheet->setCellValue("G{$row}", $item->email);
            $sheet->setCellValue("H{$row}", "'".$item->phone);
            $sheet->setCellValue("I{$row}", $detailKategori);
            $sheet->setCellValue("J{$row}", strtoupper($item->attendance_type ?? 'LURING'));
            $sheet->setCellValue("K{$row}", $item->business_matching_need ? 'YA' : 'TIDAK');
            $sheet->setCellValue("L{$row}", strtoupper($item->status));
            $sheet->setCellValue("M{$row}", $item->is_checked_in ? 'HADIR (' . ($item->checked_in_at ? $item->checked_in_at->format('H:i') : '') . ')' : 'BELUM');
            $sheet->setCellValue("N{$row}", $item->created_at->format('Y-m-d H:i:s'));

            // Alternating zebra color
            if ($row % 2 == 0) {
                $sheet->getStyle("A{$row}:N{$row}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF8FAFC');
            }

            $row++;
        }

        // Auto-fit column widths
        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Output file using Laravel StreamedResponse
        $fileName = 'Pendaftar_Indonesia_SEZ_Outlook_2026_' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
