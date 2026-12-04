import React from 'react';
import { Head, Link, useForm, usePage } from '@inertiajs/react';
import { Save } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const KATEGORI = ['Sembako', 'Minuman', 'Makanan Ringan', 'Perlengkapan Mandi', 'Kebutuhan Rumah Tangga', 'Umum'];

export default function BarangEdit({ barang }) {
    const { auth } = usePage().props;
    const isPemilik = auth?.user?.is_pemilik;

    const { data, setData, put, processing } = useForm({
        kode: barang.kode,
        nama: barang.nama,
        kategori: barang.kategori,
        satuan: barang.satuan,
        harga_beli: barang.harga_beli,
        harga_jual: barang.harga_jual,
        stok_minimum: barang.stok_minimum,
        otorisasi_harga_rendah: false,
        alasan_perubahan: '',
    });

    const submit = (e) => {
        e.preventDefault();
        put(`/barang/${barang.id}`);
    };

    return (
        <AppLayout header="Ubah Data Barang & Harga">
            <Head title={`Ubah ${barang.nama}`} />
            <Card className="max-w-2xl">
                <CardHeader>
                    <CardTitle className="text-base">Edit {barang.nama}</CardTitle>
                    <CardDescription>
                        Perubahan harga jual hanya berlaku untuk transaksi mendatang tanpa mengubah riwayat lama.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form onSubmit={submit} className="space-y-4">
                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div className="space-y-1.5">
                                <Label>Kode Barang / Barcode *</Label>
                                <Input value={data.kode} onChange={(e) => setData('kode', e.target.value)} className="font-mono" required />
                            </div>
                            <div className="space-y-1.5">
                                <Label>Nama Barang *</Label>
                                <Input value={data.nama} onChange={(e) => setData('nama', e.target.value)} required />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div className="space-y-1.5">
                                <Label>Kategori *</Label>
                                <select
                                    value={data.kategori}
                                    onChange={(e) => setData('kategori', e.target.value)}
                                    className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                >
                                    {KATEGORI.map((k) => (
                                        <option key={k} value={k}>{k}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="space-y-1.5">
                                <Label>Satuan *</Label>
                                <Input value={data.satuan} onChange={(e) => setData('satuan', e.target.value)} required />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div className="space-y-1.5">
                                <Label>Harga Beli (Rp) *</Label>
                                <Input type="number" min="0" value={data.harga_beli} onChange={(e) => setData('harga_beli', e.target.value)} required />
                            </div>
                            <div className="space-y-1.5">
                                <Label>Harga Jual (Rp) *</Label>
                                <Input type="number" min="0" value={data.harga_jual} onChange={(e) => setData('harga_jual', e.target.value)} required />
                            </div>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div className="space-y-1.5">
                                <Label>Stok Saat Ini</Label>
                                <Input value={`${barang.stok} ${barang.satuan}`} disabled />
                                <p className="text-[11px] text-muted-foreground">Stok hanya berubah melalui verifikasi penerimaan, transaksi, atau retur.</p>
                            </div>
                            <div className="space-y-1.5">
                                <Label>Batas Stok Minimum (Aturan 8)</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    value={data.stok_minimum}
                                    onChange={(e) => setData('stok_minimum', e.target.value)}
                                    readOnly={!isPemilik}
                                />
                            </div>
                        </div>

                        {isPemilik && (
                            <div className="rounded-lg border border-amber-200 bg-amber-50/70 p-3">
                                <label className="inline-flex cursor-pointer items-center gap-2 text-xs text-amber-950">
                                    <input
                                        type="checkbox"
                                        checked={data.otorisasi_harga_rendah}
                                        onChange={(e) => setData('otorisasi_harga_rendah', e.target.checked)}
                                    />
                                    <span>
                                        <strong>Otorisasi Khusus Pemilik:</strong> Izinkan harga jual lebih rendah dari harga beli.
                                    </span>
                                </label>
                            </div>
                        )}

                        <div className="space-y-1.5">
                            <Label>Alasan Perubahan (opsional)</Label>
                            <Input
                                value={data.alasan_perubahan}
                                onChange={(e) => setData('alasan_perubahan', e.target.value)}
                                placeholder="Contoh: Penyesuaian harga distributor"
                            />
                        </div>

                        <div className="flex gap-2.5 pt-2">
                            <Button type="submit" disabled={processing}>
                                <Save className="size-4" /> Simpan Perubahan
                            </Button>
                            <Button asChild variant="outline">
                                <Link href="/barang">Kembali</Link>
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
