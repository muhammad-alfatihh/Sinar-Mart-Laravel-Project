import React, { useState } from 'react';
import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import { RotateCcw, Send } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { formatDateTime, formatRp } from '@/lib/utils';

function VerifikasiReturForm({ returId }) {
    const [keputusan, setKeputusan] = useState('disetujui');
    const [catatan, setCatatan] = useState('');

    const submit = (e) => {
        e.preventDefault();
        router.post(`/retur/${returId}/verifikasi`, {
            keputusan,
            catatan_pemilik: catatan,
        });
    };

    return (
        <form onSubmit={submit} className="mt-3 flex flex-wrap items-center gap-2 border-t border-border pt-3">
            <select
                value={keputusan}
                onChange={(e) => setKeputusan(e.target.value)}
                className="flex h-8 rounded-md border border-input bg-background px-2.5 text-xs shadow-xs"
            >
                <option value="disetujui">Setujui Retur</option>
                <option value="ditolak">Tolak Retur</option>
            </select>
            <Input
                value={catatan}
                onChange={(e) => setCatatan(e.target.value)}
                placeholder="Catatan persetujuan pemilik..."
                className="h-8 min-w-[200px] flex-1 text-xs"
                required
            />
            <Button type="submit" size="sm" className="h-8 text-xs">
                Proses
            </Button>
        </form>
    );
}

export default function ReturIndex({ returs, transaksiList, status }) {
    const { auth } = usePage().props;
    const isPemilik = auth?.user?.is_pemilik;

    const { data, setData, post, processing, reset } = useForm({
        no_transaksi: '',
        kode_barang: '',
        jumlah: 1,
        tindakan: 'refund',
        layak_jual: '0',
        alasan: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post('/retur', {
            onSuccess: () => reset(),
        });
    };

    return (
        <AppLayout header="Retur Pelanggan (P5 — Maksimal 2 Hari & Wajib Struk)">
            <Head title="Retur Pelanggan" />

            <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <Card className="h-fit lg:col-span-4">
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <RotateCcw className="size-4" /> Ajukan Retur Pelanggan
                        </CardTitle>
                        <CardDescription>
                            Aturan 7: Wajib menyertakan nomor transaksi sah dan maksimal 2 hari setelah pembelian.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={submit} className="space-y-3">
                            <div className="space-y-1">
                                <Label>No Transaksi (Struk) *</Label>
                                <Input
                                    list="trxSuggestions"
                                    value={data.no_transaksi}
                                    onChange={(e) => setData('no_transaksi', e.target.value)}
                                    placeholder="Contoh: TRX-20261205-0007"
                                    className="font-mono"
                                    required
                                />
                                <datalist id="trxSuggestions">
                                    {transaksiList.map((t) => (
                                        <option key={t.id} value={t.no_transaksi}>
                                            {t.no_transaksi} ({formatDateTime(t.waktu)})
                                        </option>
                                    ))}
                                </datalist>
                            </div>

                            <div className="space-y-1">
                                <Label>Kode Barang *</Label>
                                <Input
                                    value={data.kode_barang}
                                    onChange={(e) => setData('kode_barang', e.target.value)}
                                    placeholder="Contoh: B003"
                                    className="font-mono"
                                    required
                                />
                            </div>

                            <div className="grid grid-cols-2 gap-3">
                                <div className="space-y-1">
                                    <Label>Jumlah Retur *</Label>
                                    <Input
                                        type="number"
                                        min="1"
                                        value={data.jumlah}
                                        onChange={(e) => setData('jumlah', e.target.value)}
                                        required
                                    />
                                </div>
                                <div className="space-y-1">
                                    <Label>Tindakan *</Label>
                                    <select
                                        value={data.tindakan}
                                        onChange={(e) => setData('tindakan', e.target.value)}
                                        className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    >
                                        <option value="refund">Refund (Uang)</option>
                                        <option value="tukar_barang">Tukar Barang</option>
                                    </select>
                                </div>
                            </div>

                            <div className="space-y-1">
                                <Label>Kondisi Barang *</Label>
                                <select
                                    value={data.layak_jual}
                                    onChange={(e) => setData('layak_jual', e.target.value)}
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="0">Tidak Layak Jual / Rusak / Bocor (Kerugian)</option>
                                    <option value="1">Layak Jual (Kembali ke Stok Jual)</option>
                                </select>
                            </div>

                            <div className="space-y-1">
                                <Label>Alasan Retur *</Label>
                                <Textarea
                                    value={data.alasan}
                                    onChange={(e) => setData('alasan', e.target.value)}
                                    placeholder="Contoh: Kemasan botol bocor saat dibawa pulang"
                                    required
                                    className="text-xs"
                                />
                            </div>

                            <Button type="submit" className="w-full" size="sm" disabled={processing}>
                                <Send className="size-3.5" /> Kirim ke Persetujuan Pemilik
                            </Button>
                        </form>
                    </CardContent>
                </Card>

                <Card className="lg:col-span-8">
                    <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-2 space-y-0">
                        <CardTitle>Daftar Nota Retur Pelanggan</CardTitle>
                        <div className="inline-flex gap-1 rounded-lg bg-muted p-1 text-xs">
                            {[
                                { key: null, label: 'Semua', href: '/retur' },
                                { key: 'menunggu', label: 'Menunggu', href: '/retur?status=menunggu' },
                                { key: 'disetujui', label: 'Disetujui', href: '/retur?status=disetujui' },
                            ].map((t) => (
                                <Link
                                    key={t.label}
                                    href={t.href}
                                    className={`rounded-md px-2.5 py-1 font-medium ${
                                        (status || null) === t.key ? 'bg-background text-foreground shadow-xs' : 'text-muted-foreground'
                                    }`}
                                >
                                    {t.label}
                                </Link>
                            ))}
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        {returs.length === 0 ? (
                            <p className="py-8 text-center text-xs text-muted-foreground">Belum ada data retur pelanggan.</p>
                        ) : (
                            returs.map((r) => (
                                <div
                                    key={r.id}
                                    className={`rounded-lg border p-4 text-xs ${
                                        r.status === 'menunggu' ? 'border-amber-200 bg-amber-50/30' : 'border-border bg-background'
                                    }`}
                                >
                                    <div className="mb-2 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span className="font-mono font-bold">{r.no_retur}</span>
                                            <span className="mx-1.5 text-zinc-300">|</span>
                                            <span className="font-mono text-muted-foreground">{r.transaksi?.no_transaksi}</span>
                                        </div>
                                        <Badge variant={r.status === 'menunggu' ? 'warning' : r.status === 'disetujui' ? 'success' : 'destructive'}>
                                            {r.status.toUpperCase()}
                                        </Badge>
                                    </div>
                                    <div className="mb-2 grid grid-cols-1 gap-2 sm:grid-cols-3">
                                        <div>Barang: <strong>{r.barang?.nama || r.kode_barang}</strong> (&times;{r.jumlah})</div>
                                        <div>Nilai: <strong>{formatRp(r.nilai_retur)}</strong> ({r.tindakan.replace('_', ' ').toUpperCase()})</div>
                                        <div>
                                            Kondisi:{' '}
                                            <span className={r.layak_jual ? 'font-semibold text-emerald-700' : 'font-semibold text-red-600'}>
                                                {r.layak_jual ? 'Layak Jual (+Stok)' : 'Tidak Layak Jual (Kerugian)'}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="mb-2 text-muted-foreground"><strong>Alasan:</strong> {r.alasan}</div>
                                    {r.penyetuju && (
                                        <div className="text-[11px] text-muted-foreground">
                                            Diproses oleh <strong>{r.penyetuju.nama}</strong>: "{r.catatan_pemilik}"
                                        </div>
                                    )}
                                    {r.status === 'menunggu' && isPemilik && <VerifikasiReturForm returId={r.id} />}
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
