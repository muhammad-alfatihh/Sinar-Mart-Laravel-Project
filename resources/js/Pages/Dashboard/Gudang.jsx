import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { AlertTriangle, ArrowRight, ClipboardList, Clock, Package, Plus } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

export default function Gudang({
    totalBarangAktif,
    totalBarangNonaktif,
    stokMenipis,
    poMenunggu,
    penerimaanMenunggu,
}) {
    return (
        <AppLayout header="Dashboard Admin Gudang">
            <Head title="Dashboard Admin Gudang" />

            <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Barang Aktif</CardTitle>
                        <Package className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{totalBarangAktif}</div>
                        <p className="mt-1 text-xs text-muted-foreground">{totalBarangNonaktif} barang dinonaktifkan</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Stok Menipis</CardTitle>
                        <AlertTriangle className="size-4 text-red-600" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold text-red-600">{stokMenipis.length} Barang</div>
                        <Link href="/barang/stok-menipis" className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            Lihat daftar restock <ArrowRight className="size-3" />
                        </Link>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">PO Menunggu</CardTitle>
                        <ClipboardList className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{poMenunggu.length}</div>
                        <Link href="/po" className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            Kelola PO <ArrowRight className="size-3" />
                        </Link>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Menunggu Verifikasi</CardTitle>
                        <Clock className="size-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold text-amber-600">{penerimaanMenunggu.length}</div>
                        <Link href="/penerimaan" className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            Lihat penerimaan <ArrowRight className="size-3" />
                        </Link>
                    </CardContent>
                </Card>
            </div>

            <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0">
                        <div>
                            <CardTitle>Daftar Barang Perlu Dipesan</CardTitle>
                            <CardDescription>Stok di bawah atau sama dengan batas minimum</CardDescription>
                        </div>
                        <Button asChild size="sm">
                            <Link href="/po/create">
                                <Plus className="size-3.5" /> Buat PO
                            </Link>
                        </Button>
                    </CardHeader>
                    <CardContent>
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Kode</TableHead>
                                    <TableHead>Nama Barang</TableHead>
                                    <TableHead className="text-right">Stok</TableHead>
                                    <TableHead className="text-right">Min</TableHead>
                                    <TableHead className="text-right">Aksi</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {stokMenipis.length === 0 ? (
                                    <TableRow>
                                        <TableCell colSpan={5} className="text-center text-emerald-600">Semua stok aman.</TableCell>
                                    </TableRow>
                                ) : (
                                    stokMenipis.map((b) => (
                                        <TableRow key={b.id}>
                                            <TableCell className="font-mono">{b.kode}</TableCell>
                                            <TableCell className="font-medium">{b.nama}</TableCell>
                                            <TableCell className="text-right font-semibold text-red-600">{b.stok}</TableCell>
                                            <TableCell className="text-right text-muted-foreground">{b.stok_minimum}</TableCell>
                                            <TableCell className="text-right">
                                                <Link href={`/po/create?kode_barang=${b.kode}`} className="font-medium underline-offset-4 hover:underline">
                                                    Pesan
                                                </Link>
                                            </TableCell>
                                        </TableRow>
                                    ))
                                )}
                            </TableBody>
                        </Table>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0">
                        <div>
                            <CardTitle>Penerimaan Menunggu Verifikasi</CardTitle>
                            <CardDescription>Stok jual belum bertambah hingga disetujui Pemilik</CardDescription>
                        </div>
                        <Button asChild variant="outline" size="sm">
                            <Link href="/penerimaan/create">
                                <Plus className="size-3.5" /> Catat Penerimaan
                            </Link>
                        </Button>
                    </CardHeader>
                    <CardContent className="space-y-2.5">
                        {penerimaanMenunggu.length === 0 ? (
                            <p className="text-xs text-muted-foreground">Tidak ada penerimaan yang tertahan.</p>
                        ) : (
                            penerimaanMenunggu.map((p) => (
                                <div key={p.id} className="rounded-lg border border-amber-200 bg-amber-50/50 p-3.5 text-xs">
                                    <div className="flex items-center justify-between font-semibold">
                                        <span>{p.no_faktur} — {p.pemasok?.nama}</span>
                                        <Badge variant="warning">Menunggu</Badge>
                                    </div>
                                    <div className="mt-1.5 space-y-0.5 text-muted-foreground">
                                        {p.details?.map((d) => (
                                            <div key={d.id}>
                                                {d.barang?.nama || d.kode_barang}: Faktur {d.jumlah_faktur} ({d.jumlah_baik} baik, {d.jumlah_rusak} rusak)
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
