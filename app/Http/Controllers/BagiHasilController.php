<?php

namespace App\Http\Controllers;

use App\Models\BagiHasil;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class BagiHasilController extends Controller
{
    /**
     * Simpan slip bagi hasil baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
            'harga_jasa' => 'required|numeric|min:0',
            'persentase' => 'required|numeric|min:0|max:100',
            'total_bagi_hasil' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        $data = $request->only([
            'mechanic_id',
            'transaction_id',
            'invoice_number',
            'service_name',
            'harga_jasa',
            'persentase',
            'bonus_lembur',
            'potongan_bahan',
            'total_bagi_hasil',
            'tanggal',
            'catatan',
        ]);

        // Ambil invoice_number dari transaction jika tidak diisi manual
        if (empty($data['invoice_number']) && !empty($data['transaction_id'])) {
            $trx = \App\Models\Transaction::find($data['transaction_id']);
            $data['invoice_number'] = $trx?->invoice_number;
        }

        $data['bonus_lembur'] = $data['bonus_lembur'] ?? 0;
        $data['potongan_bahan'] = $data['potongan_bahan'] ?? 0;
        $data['status'] = 'pending';

        BagiHasil::create($data);

        return redirect()->route('dashboard', ['page' => 'bagi_hasil'])
            ->with('success', 'Slip bagi hasil berhasil disimpan.');
    }

    /**
     * Update slip bagi hasil
     */
    public function update(Request $request, BagiHasil $bagiHasil)
    {
        $request->validate([
            'mechanic_id' => 'required|exists:mechanics,id',
            'harga_jasa' => 'required|numeric|min:0',
            'persentase' => 'required|numeric|min:0|max:100',
            'total_bagi_hasil' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'status' => 'required|in:pending,dibayar',
        ]);

        $bagiHasil->update($request->only([
            'mechanic_id',
            'invoice_number',
            'service_name',
            'harga_jasa',
            'persentase',
            'bonus_lembur',
            'potongan_bahan',
            'total_bagi_hasil',
            'tanggal',
            'catatan',
            'status',
        ]));

        return redirect()->route('dashboard', ['page' => 'bagi_hasil'])
            ->with('success', 'Slip bagi hasil berhasil diperbarui.');
    }

    /**
     * Tandai slip sebagai sudah dibayar
     */
    public function bayar(BagiHasil $bagiHasil)
    {
        $bagiHasil->update([
            'status' => 'dibayar',
            'tanggal_bayar' => now()->toDateString(),
        ]);

        return redirect()->route('dashboard', ['page' => 'bagi_hasil'])
            ->with('success', 'Slip berhasil ditandai sebagai dibayar.');
    }

    /**
     * Hapus slip
     */
    public function destroy(BagiHasil $bagiHasil)
    {
        $bagiHasil->delete();

        return redirect()->route('dashboard', ['page' => 'bagi_hasil'])
            ->with('success', 'Slip berhasil dihapus.');
    }

    /**
     * Detail slip (API/JSON untuk modal cetak)
     */
    public function show(BagiHasil $bagiHasil)
    {
        return response()->json(
            $bagiHasil->load('mechanic')
        );
    }
}