import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { Info, Plus, Save } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Alert, AlertDescription } from '@/components/ui/alert';

export default function PenerimaanCreate({ pemasoks, barangs, pos, selectedPoId }) {
    const today = new Date().toISOString().slice(0, 10);
    const in30Days = new Date(Date.now() + 30 * 86400000).toISOString().slice(0, 10);

    const { data, setData, post, processing } = useForm({
        no_faktur: `FKT-${today.replaceAll('-', '')}-${Math.floor(100 + Math.random() * 900)}`,
        purchase_order_id: selectedPoId || '',
        pemasok_id: '',
        tanggal: today,
        status_bayar: 'tunai',
        jatuh_tempo: in30Days,
        items: [
            {
                kode_barang: barangs[0]?.kode || '',
                jumlah_faktur: 24,
                jumlah_baik: 22,
                jumlah_rusak: 2,
                catatan: '',
            },
        ],
    });

    const addRow = () => {
        setData('items', [
            ...data.items,
            { kode_barang: barangs[0]?.kode || '', jumlah_faktur: 10, jumlah_baik: 10, jumlah_rusak: 0, catatan: '' },
        ]);
    };

    const updateRow = (idx, field, val) => {
        const next = [...data.items];
        next[idx][field] = val;
        setData('items', next);
    };

    const submit = (e) => {
        e.preventDefault();
        post('/penerimaan');
    };

    return (
        <AppLayout header="Catat Penerimaan Barang Masuk (P2)">
            <Head title="Catat Penerimaan Barang" />
            <Card className="max-w-4xl">
                <CardHeader>
                    <CardTitle className="text-base">Formulir Penerimaan Barang</CardTitle>
                </CardHeader>
                <CardContent>
                    <Alert variant="warning" className="mb-5">
                        <Info />
                        <AlertDescription>
                            <strong>Catatan Penting (Bukti Kejadian 3 &amp; Tugas 3):</strong> Penerimaan barang akan berstatus{' '}
                            <strong>Menunggu Verifikasi Pemilik</strong> dan <strong>belum menambah stok jual</strong> hingga disetujui oleh Pemilik.
                        </AlertDescription>
                    </Alert>

                    <form onSubmit={submit} className="space-y-4">
                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div className="space-y-1.5">
                                <Label>No Faktur Pemasok *</Label>
                                <Input value={data.no_faktur} onChange={(e) => setData('no_faktur', e.target.value)} className="font-mono" required />
                            </div>
                            <div className="space-y-1.5">
                                <Label>Referensi PO (Opsional)</Label>
                                <select
                                    value={data.purchase_order_id}
                                    onChange={(e) => setData('purchase_order_id', e.target.value)}
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="">-- Tanpa PO --</option>
                                    {pos.map((po) => (
                                        <option key={po.id} value={po.id}>
                                            {po.no_po} — {po.pemasok?.nama}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="space-y-1.5">
                                <Label>Tanggal Penerimaan *</Label>
                                <Input type="date" value={data.tanggal} onChange={(e) => setData('tanggal', e.target.value)} required />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div className="space-y-1.5">
                                <Label>Pemasok *</Label>
                                <select
                                    value={data.pemasok_id}
                                    onChange={(e) => setData('pemasok_id', e.target.value)}
                                    required
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="">-- Pilih Pemasok --</option>
                                    {pemasoks.map((p) => (
                                        <option key={p.id} value={p.id}>{p.nama}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="space-y-1.5">
                                <Label>Status Pembayaran *</Label>
                                <select
                                    value={data.status_bayar}
                                    onChange={(e) => setData('status_bayar', e.target.value)}
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="tunai">Tunai</option>
                                    <option value="utang_dagang">Utang Dagang (Kredit / Tempo)</option>
                                </select>
                            </div>
                            {data.status_bayar === 'utang_dagang' && (
                                <div className="space-y-1.5">
                                    <Label>Tanggal Jatuh Tempo *</Label>
                                    <Input
                                        type="date"
                                        value={data.jatuh_tempo}
                                        onChange={(e) => setData('jatuh_tempo', e.target.value)}
                                        required
                                    />
                                </div>
                            )}
                        </div>

                        <div className="space-y-2.5 pt-2">
                            <div className="flex items-center justify-between">
                                <Label>Rincian Pengecekan Fisik Barang (Baik + Rusak = Faktur) *</Label>
                                <Button type="button" variant="outline" size="sm" onClick={addRow}>
                                    <Plus className="size-3.5" /> Tambah Barang
                                </Button>
                            </div>

                            {data.items.map((item, idx) => (
                                <div key={idx} className="grid grid-cols-1 gap-2.5 rounded-lg border border-border bg-muted/40 p-3.5 sm:grid-cols-12">
                                    <div className="sm:col-span-4">
                                        <label className="mb-1 block text-[11px] text-muted-foreground">Barang</label>
                                        <select
                                            value={item.kode_barang}
                                            onChange={(e) => updateRow(idx, 'kode_barang', e.target.value)}
                                            className="flex h-8 w-full rounded-md border border-input bg-background px-2 text-xs"
                                        >
                                            {barangs.map((b) => (
                                                <option key={b.kode} value={b.kode}>{b.kode} — {b.nama}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="sm:col-span-2">
                                        <label className="mb-1 block text-[11px] text-muted-foreground">Jml Faktur</label>
                                        <Input type="number" min="1" className="h-8 text-xs" value={item.jumlah_faktur} onChange={(e) => updateRow(idx, 'jumlah_faktur', e.target.value)} required />
                                    </div>
                                    <div className="sm:col-span-2">
                                        <label className="mb-1 block text-[11px] font-medium text-emerald-700">Jml Baik</label>
                                        <Input type="number" min="0" className="h-8 border-emerald-300 text-xs" value={item.jumlah_baik} onChange={(e) => updateRow(idx, 'jumlah_baik', e.target.value)} required />
                                    </div>
                                    <div className="sm:col-span-2">
                                        <label className="mb-1 block text-[11px] font-medium text-red-600">Jml Rusak</label>
                                        <Input type="number" min="0" className="h-8 border-red-300 text-xs" value={item.jumlah_rusak} onChange={(e) => updateRow(idx, 'jumlah_rusak', e.target.value)} required />
                                    </div>
                                    <div className="sm:col-span-2">
                                        <label className="mb-1 block text-[11px] text-muted-foreground">Catatan Kondisi</label>
                                        <Input className="h-8 text-xs" value={item.catatan} onChange={(e) => updateRow(idx, 'catatan', e.target.value)} placeholder="Mis. 2 penyok" />
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="flex gap-2.5 pt-2">
                            <Button type="submit" disabled={processing}>
                                <Save className="size-4" /> Simpan Penerimaan
                            </Button>
                            <Button asChild variant="outline">
                                <Link href="/penerimaan">Batal</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
