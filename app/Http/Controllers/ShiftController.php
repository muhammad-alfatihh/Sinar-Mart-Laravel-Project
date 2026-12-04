<?php

namespace App\Http\Controllers;

use App\Models\JejakPerubahan;
use App\Models\Shift;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activeShift = $user->activeShift();

        $shiftsQuery = Shift::with(['kasir', 'transaksi'])->orderByDesc('waktu_buka');
        if ($user->isKasir()) {
            $shiftsQuery->where('kasir_id', $user->id);
        }

        $shifts = $shiftsQuery->get()->map(function (Shift $shift) {
            $shift->ringkasan_data = $shift->ringkasan();

            return $shift;
        });

        $activeRingkasan = $activeShift ? $activeShift->ringkasan() : null;

        return Inertia::render('Shift/Index', compact('shifts', 'activeShift', 'activeRingkasan'));
    }

    public function buka(Request $request)
    {
        $user = $request->user();

        // Aturan 9 & UAT #14: Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu
        if ($user->activeShift()) {
            return back()->withErrors([
                'shift' => 'Anda masih memiliki shift yang aktif. Tutup shift aktif terlebih dahulu sebelum membuka shift baru.',
            ]);
        }

        $validated = $request->validate([
            'nama_shift' => ['required', 'string', 'max:50'],
            'modal_awal' => ['required', 'integer', 'min:0'],
        ]);

        $shift = Shift::create([
            'kasir_id' => $user->id,
            'nama_shift' => $validated['nama_shift'],
            'waktu_buka' => now(),
            'modal_awal' => $validated['modal_awal'],
            'pengeluaran_kas' => 0,
            'izin_pengeluaran_pemilik' => false,
            'terkunci' => false,
        ]);

        JejakPerubahan::catat(
            'shift',
            'buka_shift',
            null,
            ['shift_id' => $shift->id, 'kasir' => $user->nama, 'modal_awal' => $shift->modal_awal],
            "Pembukaan {$shift->nama_shift} oleh {$user->nama}."
        );

        return redirect()->route('shift.index')->with('success', "Shift {$shift->nama_shift} berhasil dibuka dengan modal awal Rp" . number_format($shift->modal_awal, 0, ',', '.') . '.');
    }

    public function tutup(Request $request, Shift $shift)
    {
        $user = $request->user();

        if ($shift->terkunci) {
            return back()->withErrors(['shift' => 'Shift ini sudah ditutup dan terkunci, tidak dapat diubah.']);
        }

        if ($user->isKasir() && $shift->kasir_id !== $user->id) {
            return Inertia::render('Errors/Forbidden', [
                'message' => 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini',
            ])->toResponse($request)->setStatusCode(403);
        }

        $validated = $request->validate([
            'uang_fisik' => ['required', 'integer', 'min:0'],
            'pengeluaran_kas' => ['nullable', 'integer', 'min:0'],
            'izin_pengeluaran_pemilik' => ['nullable', 'boolean'],
            'catatan_klarifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $pengeluaranKas = (int) ($validated['pengeluaran_kas'] ?? 0);
        $izinPemilik = $request->boolean('izin_pengeluaran_pemilik');

        $shift->pengeluaran_kas = $pengeluaranKas;
        $shift->izin_pengeluaran_pemilik = $izinPemilik;

        $ringkasan = $shift->ringkasan();
        $uangSeharusnya = $ringkasan['uang_seharusnya'];
        $selisih = (int) $validated['uang_fisik'] - $uangSeharusnya;

        $shift->update([
            'waktu_tutup' => now(),
            'pengeluaran_kas' => $pengeluaranKas,
            'izin_pengeluaran_pemilik' => $izinPemilik,
            'uang_fisik' => (int) $validated['uang_fisik'],
            'selisih' => $selisih,
            'terkunci' => true,
            'catatan_klarifikasi' => $validated['catatan_klarifikasi'] ?? null,
        ]);

        JejakPerubahan::catat(
            'shift',
            'tutup_shift',
            ['shift_id' => $shift->id, 'terkunci' => false],
            [
                'shift_id' => $shift->id,
                'uang_seharusnya' => $uangSeharusnya,
                'uang_fisik' => $shift->uang_fisik,
                'selisih' => $selisih,
                'terkunci' => true,
            ],
            $validated['catatan_klarifikasi'] ?: 'Penutupan shift kasir.'
        );

        return redirect()->route('shift.index')->with('success', 'Shift berhasil ditutup dan dikunci. Selisih kas: Rp' . number_format($selisih, 0, ',', '.') . '.');
    }

    public function klarifikasi(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'catatan_klarifikasi' => ['required', 'string', 'max:500'],
        ]);

        $lama = $shift->catatan_klarifikasi;
        $shift->update([
            'catatan_klarifikasi' => $validated['catatan_klarifikasi'],
        ]);

        JejakPerubahan::catat(
            'shift',
            'klarifikasi_shift',
            ['shift_id' => $shift->id, 'catatan_klarifikasi' => $lama],
            ['shift_id' => $shift->id, 'catatan_klarifikasi' => $shift->catatan_klarifikasi],
            'Pemilik menambahkan catatan klarifikasi selisih shift.'
        );

        return back()->with('success', 'Catatan klarifikasi shift berhasil disimpan ke jejak perubahan.');
    }
}
