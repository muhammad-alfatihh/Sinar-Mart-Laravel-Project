import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { AlertTriangle, Plus, Search } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatRp } from '@/lib/utils';

export default function BarangIndex({ barangs, filter, search, jumlahMenipis }) {
    const [q, setQ] = useState(search || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get('/barang', { filter, q }, { preserveState: true });
    };

    const handleToggle = (b) => {
        if (!confirm(`Yakin ingin ${b.aktif ? 'menonaktifkan' : 'mengaktifkan'} barang ${b.nama}?`)) return;
        router.patch(`/barang/${b.id}/toggle-status`);
    };

    return (
        <AppLayout header="Master Barang & Harga (P1)">
            <Head title="Master Barang & Harga" />
            <Card>
                <CardContent className="p-5">
                    <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div className="inline-flex flex-wrap items-center gap-1 rounded-lg bg-muted p-1 text-xs">
                            {[
                                { key: 'semua', label: 'Semua' },
                                { key: 'aktif', label: 'Aktif' },
                                { key: 'nonaktif', label: 'Nonaktif' },
                            ].map((t) => (
                                <Link
                                    key={t.key}
                                    href={`/barang?filter=${t.key}`}
                                    className={`rounded-md px-3 py-1.5 font-medium transition ${
                                        filter === t.key ? 'bg-background text-foreground shadow-xs' : 'text-muted-foreground hover:text-foreground'
                                    }`}
                                >
                                    {t.label}
                                </Link>
                            ))}
                            <Link
                                href="/barang?filter=menipis"
                                className={`inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 font-medium transition ${
                                    filter === 'menipis' ? 'bg-background text-red-600 shadow-xs' : 'text-red-600 hover:bg-red-50'
                                }`}
                            >
                                <AlertTriangle className="size-3.5" /> Stok Menipis ({jumlahMenipis})
                            </Link>
                        </div>

                        <div className="flex flex-wrap items-center gap-2">
                            <form onSubmit={handleSearch} className="flex gap-2">
                                <div className="relative">
                                    <Search className="absolute left-2.5 top-1/2 size-3.5 -translate-y-1/2 text-muted-foreground" />
                                    <Input
                                        value={q}
                                        onChange={(e) => setQ(e.target.value)}
                                        placeholder="Cari kode / barcode / nama..."
                                        className="h-8 w-56 pl-8 text-xs"
                                    />
                                </div>
                                <Button type="submit" variant="outline" size="sm">Cari</Button>
                            </form>
                            <Button asChild size="sm">
                                <Link href="/barang/create">
                                    <Plus className="size-3.5" /> Tambah Barang
                                </Link>
                            </Button>
                        </div>
                    </div>

                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Kode / Barcode</TableHead>
                                <TableHead>Nama Barang</TableHead>
                                <TableHead>Kategori</TableHead>
                                <TableHead className="text-right">Harga Beli</TableHead>
                                <TableHead className="text-right">Harga Jual</TableHead>
                                <TableHead className="text-right">Stok</TableHead>
                                <TableHead className="text-right">Stok Min</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead className="text-right">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {barangs.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={9} className="p-6 text-center text-muted-foreground">
                                        Tidak ada data barang yang ditemukan.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                barangs.map((b) => {
                                    const menipis = b.aktif && b.stok <= b.stok_minimum;
                                    return (
                                        <TableRow key={b.id} className={!b.aktif ? 'bg-muted/40 text-muted-foreground' : ''}>
                                            <TableCell className="font-mono font-semibold">{b.kode}</TableCell>
                                            <TableCell className="font-medium">
                                                {b.nama} <span className="text-[11px] text-muted-foreground">({b.satuan})</span>
                                                {menipis && (
                                                    <Badge variant="destructive" className="ml-1.5 text-[10px]">
                                                        STOK MENIPIS
                                                    </Badge>
                                                )}
                                            </TableCell>
                                            <TableCell>{b.kategori}</TableCell>
                                            <TableCell className="text-right">{formatRp(b.harga_beli)}</TableCell>
                                            <TableCell className="text-right font-semibold">{formatRp(b.harga_jual)}</TableCell>
                                            <TableCell className={`text-right font-semibold ${menipis ? 'text-red-600' : ''}`}>
                                                {b.stok}
                                            </TableCell>
                                            <TableCell className="text-right text-muted-foreground">{b.stok_minimum}</TableCell>
                                            <TableCell>
                                                <Badge variant={b.aktif ? 'success' : 'secondary'}>
                                                    {b.aktif ? 'Aktif' : 'Nonaktif'}
                                                </Badge>
                                            </TableCell>
                                            <TableCell className="space-x-2 text-right whitespace-nowrap">
                                                <Link href={`/barang/${b.id}/edit`} className="font-medium hover:underline">
                                                    Ubah
                                                </Link>
                                                <button
                                                    type="button"
                                                    onClick={() => handleToggle(b)}
                                                    className={`font-medium hover:underline cursor-pointer ${b.aktif ? 'text-red-600' : 'text-emerald-600'}`}
                                                >
                                                    {b.aktif ? 'Nonaktifkan' : 'Aktifkan'}
                                                </button>
                                            </TableCell>
                                        </TableRow>
                                    );
                                })
                            )}
                        </TableBody>
                    </Table>
                    <p className="mt-3 text-[11px] text-muted-foreground">
                        Sesuai Aturan Bisnis &amp; P1, barang tidak dihapus melainkan dinonaktifkan agar riwayat transaksi lama tetap utuh.
                    </p>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
