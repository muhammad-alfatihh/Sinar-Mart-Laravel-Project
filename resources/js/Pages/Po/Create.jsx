import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { Plus, Send, Trash2 } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

export default function PoCreate({ pemasoks, barangs, preselectedKode }) {
    const defaultKode = preselectedKode || barangs[0]?.kode || '';
    const { data, setData, post, processing } = useForm({
        pemasok_id: '',
        tanggal: new Date().toISOString().slice(0, 10),
        catatan: '',
        items: [{ kode_barang: defaultKode, jumlah_pesan: 24 }],
    });

    const addRow = () => {
        setData('items', [...data.items, { kode_barang: barangs[0]?.kode || '', jumlah_pesan: 10 }]);
    };

    const updateRow = (idx, field, val) => {
        const next = [...data.items];
        next[idx][field] = val;
        setData('items', next);
    };

    const removeRow = (idx) => {
        if (data.items.length === 1) return;
        setData('items', data.items.filter((_, i) => i !== idx));
    };

    const submit = (e) => {
        e.preventDefault();
        post('/po');
    };

    return (
        <AppLayout header="Buat Purchase Order (PO) Baru">
            <Head title="Buat Purchase Order" />
            <Card className="max-w-3xl">
                <CardHeader>
                    <CardTitle className="text-base">Formulir Pesanan Pembelian</CardTitle>
                </CardHeader>
                <CardContent>
                    <form onSubmit={submit} className="space-y-4">
                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div className="space-y-1.5">
                                <Label>Pemasok (12 Pemasok Tetap) *</Label>
                                <select
                                    value={data.pemasok_id}
                                    onChange={(e) => setData('pemasok_id', e.target.value)}
                                    required
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    <option value="">-- Pilih Pemasok --</option>
                                    {pemasoks.map((p) => (
                                        <option key={p.id} value={p.id}>
                                            {p.nama} ({p.kategori_produk})
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="space-y-1.5">
                                <Label>Tanggal PO *</Label>
                                <Input
                                    type="date"
                                    value={data.tanggal}
                                    onChange={(e) => setData('tanggal', e.target.value)}
                                    required
                                />
                            </div>
                        </div>

                        <div className="space-y-2">
                            <div className="flex items-center justify-between">
                                <Label>Daftar Barang yang Dipesan *</Label>
                                <Button type="button" variant="outline" size="sm" onClick={addRow}>
                                    <Plus className="size-3.5" /> Tambah Baris
                                </Button>
                            </div>
                            {data.items.map((item, idx) => (
                                <div key={idx} className="grid grid-cols-12 items-center gap-2">
                                    <div className="col-span-8">
                                        <select
                                            value={item.kode_barang}
                                            onChange={(e) => updateRow(idx, 'kode_barang', e.target.value)}
                                            className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs shadow-xs"
                                        >
                                            {barangs.map((b) => (
                                                <option key={b.kode} value={b.kode}>
                                                    {b.kode} — {b.nama} (Stok: {b.stok} / Min: {b.stok_minimum})
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="col-span-3">
                                        <Input
                                            type="number"
                                            min="1"
                                            value={item.jumlah_pesan}
                                            onChange={(e) => updateRow(idx, 'jumlah_pesan', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <div className="col-span-1 text-right">
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon"
                                            className="size-8 text-muted-foreground hover:text-red-600"
                                            onClick={() => removeRow(idx)}
                                        >
                                            <Trash2 className="size-4" />
                                        </Button>
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="space-y-1.5">
                            <Label>Catatan</Label>
                            <Textarea
                                value={data.catatan}
                                onChange={(e) => setData('catatan', e.target.value)}
                                placeholder="Catatan tambahan untuk pemasok..."
                            />
                        </div>

                        <div className="flex gap-2.5 pt-2">
                            <Button type="submit" disabled={processing}>
                                <Send className="size-4" /> Terbitkan PO
                            </Button>
                            <Button asChild variant="outline">
                                <Link href="/po">Batal</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
