import React, { useState } from 'react';
import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import { ClipboardCheck, Lock, Play, ShoppingCart, Unlock } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatRp } from '@/lib/utils';

function KlarifikasiForm({ shiftId }) {
    const [catatan, setCatatan] = useState('');
    const submit = (e) => {
        e.preventDefault();
        if (!catatan.trim()) return;
        router.post(`/shift/${shiftId}/klarifikasi`, { catatan_klarifikasi: catatan }, {
            onSuccess: () => setCatatan(''),
        });
    };
    return (
        <form onSubmit={submit} className="mt-2 flex gap-1.5">
            <Input
                value={catatan}
                onChange={(e) => setCatatan(e.target.value)}
                placeholder="Tambah klarifikasi pemilik..."
                className="h-7 px-2 text-[11px]"
                required
            />
            <Button type="submit" size="sm" className="h-7 shrink-0 px-2.5 text-[11px]">
                Simpan
            </Button>
        </form>
    );
}

export default function ShiftIndex({ shifts, activeShift, activeRingkasan }) {
    const { auth } = usePage().props;
    const user = auth?.user;

    const bukaForm = useForm({
        nama_shift: 'Shift 1 (07:00 - 14:00)',
        modal_awal: 200000,
    });

    const tutupForm = useForm({
        uang_fisik: '',
        pengeluaran_kas: 0,
        izin_pengeluaran_pemilik: false,
        catatan_klarifikasi: '',
    });

    const submitBuka = (e) => {
        e.preventDefault();
        bukaForm.post('/shift/buka');
    };

    const submitTutup = (e) => {
        e.preventDefault();
        if (!confirm('Setelah ditutup, rekap shift akan dikunci dan tidak dapat diubah. Lanjutkan?')) return;
        tutupForm.post(`/shift/${activeShift.id}/tutup`);
    };

    return (
        <AppLayout header="Shift Kasir & Rekonsiliasi Tutup Kasir (P6)">
            <Head title="Shift & Tutup Kasir" />

            {(user?.is_kasir || user?.is_pemilik) && (
                <div className="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    {!activeShift ? (
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <Unlock className="size-4" /> Buka Shift Kasir Baru
                                </CardTitle>
                                <CardDescription>
                                    Aturan 9: Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu.
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <form onSubmit={submitBuka} className="space-y-3">
                                    <div className="space-y-1">
                                        <Label>Pilih Shift *</Label>
                                        <select
                                            value={bukaForm.data.nama_shift}
                                            onChange={(e) => bukaForm.setData('nama_shift', e.target.value)}
                                            className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                        >
                                            <option value="Shift 1 (07:00 - 14:00)">Shift 1 (07:00 – 14:00 WIB)</option>
                                            <option value="Shift 2 (14:00 - 21:00)">Shift 2 (14:00 – 21:00 WIB)</option>
                                        </select>
                                    </div>
                                    <div className="space-y-1">
                                        <Label>Modal Awal Laci Kas (Rp) *</Label>
                                        <Input
                                            type="number"
                                            min="0"
                                            value={bukaForm.data.modal_awal}
                                            onChange={(e) => bukaForm.setData('modal_awal', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <Button type="submit" disabled={bukaForm.processing}>
                                        <Play className="size-4" /> Buka Shift Sekarang
                                    </Button>
                                </form>
                            </CardContent>
                        </Card>
                    ) : (
                        <Card className="lg:col-span-2">
                            <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-2 space-y-0">
                                <div>
                                    <Badge variant="success">SHIFT AKTIF</Badge>
                                    <CardTitle className="mt-1.5 text-base">
                                        {activeShift.nama_shift} — {user?.nama}
                                    </CardTitle>
                                    <CardDescription>Dibuka: {formatDateTime(activeShift.waktu_buka)}</CardDescription>
                                </div>
                                <Button asChild variant="outline" size="sm">
                                    <Link href="/pos">
                                        <ShoppingCart className="size-3.5" /> Ke POS Kasir
                                    </Link>
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div className="mb-5 grid grid-cols-2 gap-3 text-xs sm:grid-cols-5">
                                    <div className="rounded-lg border border-border bg-muted/40 p-3">
                                        <div className="text-muted-foreground">Modal Awal</div>
                                        <div className="mt-0.5 text-sm font-semibold">{formatRp(activeShift.modal_awal)}</div>
                                    </div>
                                    <div className="rounded-lg border border-border bg-muted/40 p-3">
                                        <div className="text-muted-foreground">Penjualan Tunai</div>
                                        <div className="mt-0.5 text-sm font-semibold">{formatRp(activeRingkasan?.total_tunai)}</div>
                                    </div>
                                    <div className="rounded-lg border border-border bg-muted/40 p-3">
                                        <div className="text-muted-foreground">QRIS</div>
                                        <div className="mt-0.5 text-sm font-semibold">{formatRp(activeRingkasan?.total_qris)}</div>
                                    </div>
                                    <div className="rounded-lg border border-border bg-muted/40 p-3">
                                        <div className="text-muted-foreground">Transfer Bank</div>
                                        <div className="mt-0.5 text-sm font-semibold">{formatRp(activeRingkasan?.total_transfer)}</div>
                                    </div>
                                    <div className="rounded-lg border border-emerald-200 bg-emerald-50 p-3">
                                        <div className="font-medium text-emerald-700">Uang Seharusnya</div>
                                        <div className="mt-0.5 text-sm font-bold text-emerald-800">{formatRp(activeRingkasan?.uang_seharusnya)}</div>
                                    </div>
                                </div>

                                <form onSubmit={submitTutup} className="grid grid-cols-1 gap-4 border-t border-border pt-4 sm:grid-cols-2">
                                    <div className="space-y-1">
                                        <Label>Uang Fisik di Laci Kas (Rp) *</Label>
                                        <Input
                                            type="number"
                                            min="0"
                                            value={tutupForm.data.uang_fisik}
                                            onChange={(e) => tutupForm.setData('uang_fisik', e.target.value)}
                                            placeholder="Hitung total uang tunai di laci"
                                            required
                                        />
                                    </div>
                                    <div className="space-y-1">
                                        <Label>Pengeluaran Kas Laci (Rp, opsional)</Label>
                                        <Input
                                            type="number"
                                            min="0"
                                            value={tutupForm.data.pengeluaran_kas}
                                            onChange={(e) => tutupForm.setData('pengeluaran_kas', e.target.value)}
                                        />
                                        <label className="mt-1 inline-flex cursor-pointer items-center gap-1.5 text-xs text-muted-foreground">
                                            <input
                                                type="checkbox"
                                                checked={tutupForm.data.izin_pengeluaran_pemilik}
                                                onChange={(e) => tutupForm.setData('izin_pengeluaran_pemilik', e.target.checked)}
                                            />
                                            Pengeluaran ini sudah mendapat izin Pemilik
                                        </label>
                                    </div>
                                    <div className="space-y-1 sm:col-span-2">
                                        <Label>Catatan Klarifikasi (jika ada selisih / pengeluaran)</Label>
                                        <Input
                                            value={tutupForm.data.catatan_klarifikasi}
                                            onChange={(e) => tutupForm.setData('catatan_klarifikasi', e.target.value)}
                                            placeholder="Contoh: Pengeluaran beli plastik Rp5.000 dengan izin Pemilik"
                                        />
                                    </div>
                                    <div className="sm:col-span-2">
                                        <Button type="submit" variant="destructive" disabled={tutupForm.processing}>
                                            <Lock className="size-4" /> Tutup & Kunci Shift
                                        </Button>
                                    </div>
                                </form>
                            </CardContent>
                        </Card>
                    )}
                </div>
            )}

            <Card>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <ClipboardCheck className="size-4" /> Ringkasan Tutup Shift & Rekonsiliasi Kas
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Kasir & Shift</TableHead>
                                <TableHead className="text-right">Modal Awal</TableHead>
                                <TableHead className="text-right">Tunai / QRIS / Transfer</TableHead>
                                <TableHead className="text-right">Uang Seharusnya</TableHead>
                                <TableHead className="text-right">Uang Fisik</TableHead>
                                <TableHead className="text-right">Selisih</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Catatan Klarifikasi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {shifts.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={8} className="p-6 text-center text-muted-foreground">
                                        Belum ada riwayat shift.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                shifts.map((s) => (
                                    <TableRow key={s.id} className={s.selisih !== null && s.selisih !== 0 ? 'bg-red-50/30' : ''}>
                                        <TableCell>
                                            <div className="font-semibold">{s.kasir?.nama}</div>
                                            <div className="text-muted-foreground">{s.nama_shift}</div>
                                            <div className="text-[11px] text-muted-foreground">
                                                {formatDateTime(s.waktu_buka)} — {s.waktu_tutup ? formatDateTime(s.waktu_tutup) : 'Aktif'}
                                            </div>
                                        </TableCell>
                                        <TableCell className="text-right">{formatRp(s.modal_awal)}</TableCell>
                                        <TableCell className="text-right">
                                            <div>Tunai: {formatRp(s.ringkasan_data?.total_tunai)}</div>
                                            <div className="text-muted-foreground">QRIS: {formatRp(s.ringkasan_data?.total_qris)}</div>
                                            <div className="text-muted-foreground">Trf: {formatRp(s.ringkasan_data?.total_transfer)}</div>
                                        </TableCell>
                                        <TableCell className="text-right font-semibold">{formatRp(s.ringkasan_data?.uang_seharusnya)}</TableCell>
                                        <TableCell className="text-right font-semibold">
                                            {s.uang_fisik !== null ? formatRp(s.uang_fisik) : '-'}
                                        </TableCell>
                                        <TableCell className={`text-right font-bold ${s.selisih < 0 ? 'text-red-600' : s.selisih > 0 ? 'text-amber-600' : 'text-emerald-600'}`}>
                                            {s.selisih !== null ? formatRp(s.selisih) : '-'}
                                        </TableCell>
                                        <TableCell>
                                            <Badge variant={s.terkunci ? 'default' : 'success'} className="gap-1">
                                                {s.terkunci ? <Lock className="size-3" /> : <Unlock className="size-3" />}
                                                {s.terkunci ? 'Terkunci' : 'Terbuka'}
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="max-w-xs">
                                            <div>{s.catatan_klarifikasi || '-'}</div>
                                            {user?.is_pemilik && s.terkunci && <KlarifikasiForm shiftId={s.id} />}
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
