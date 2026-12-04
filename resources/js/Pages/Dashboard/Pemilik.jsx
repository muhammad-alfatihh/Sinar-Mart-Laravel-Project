import React from 'react';
import { Head, Link } from '@inertiajs/react';
import {
    AlertTriangle,
    ArrowRight,
    Award,
    Banknote,
    BellRing,
    Clock,
    Plus,
    RotateCcw,
    TrendingUp,
    Truck,
} from 'lucide-react';
import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatRp } from '@/lib/utils';

export default function Pemilik({
    penjualanHariIni,
    transaksiHariIni,
    totalPenjualan,
    totalTransaksi,
    labaKotor,
    barangTerlaris,
    stokMenipis,
    penerimaanMenunggu,
    returMenunggu,
    jumlahDidugaDuplikat,
    shiftSelisih,
}) {
    const chartData = (barangTerlaris || []).map((b) => ({
        name: b.nama_barang,
        terjual: Number(b.total_terjual),
    }));

    return (
        <AppLayout header="Dashboard Pemilik">
            <Head title="Dashboard Pemilik" />

            {/* KPI Cards */}
            <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Penjualan Hari Ini</CardTitle>
                        <Banknote className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold tracking-tight">{formatRp(penjualanHariIni)}</div>
                        <p className="mt-1 text-xs text-muted-foreground">
                            {transaksiHariIni} transaksi hari ini &bull; Total {formatRp(totalPenjualan)} ({totalTransaksi} trx)
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Laba Kotor (Lunas)</CardTitle>
                        <TrendingUp className="size-4 text-emerald-600" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold tracking-tight text-emerald-600">{formatRp(labaKotor)}</div>
                        <Link href="/laporan/laba-kotor" className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            Lihat rincian margin <ArrowRight className="size-3" />
                        </Link>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Stok Menipis (Aturan 8)</CardTitle>
                        <AlertTriangle className={`size-4 ${stokMenipis.length > 0 ? 'text-red-600' : 'text-muted-foreground'}`} />
                    </CardHeader>
                    <CardContent>
                        <div className={`text-2xl font-bold tracking-tight ${stokMenipis.length > 0 ? 'text-red-600' : ''}`}>
                            {stokMenipis.length} Barang
                        </div>
                        <Link href="/barang/stok-menipis" className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            Daftar restock <ArrowRight className="size-3" />
                        </Link>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Perlu Tindakan Pemilik</CardTitle>
                        <BellRing className="size-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold tracking-tight">
                            {penerimaanMenunggu.length + returMenunggu.length + jumlahDidugaDuplikat} Item
                        </div>
                        <p className="mt-1 text-xs text-muted-foreground">
                            {penerimaanMenunggu.length} penerimaan &bull; {returMenunggu.length} retur &bull; {jumlahDidugaDuplikat} duplikat
                        </p>
                    </CardContent>
                </Card>
            </div>

            {/* Actionable Alerts */}
            <div className="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-3">
                        <CardTitle className="flex items-center gap-2">
                            <Truck className="size-4" /> Penerimaan Menunggu
                        </CardTitle>
                        <Badge variant="warning">{penerimaanMenunggu.length}</Badge>
                    </CardHeader>
                    <CardContent className="space-y-2.5">
                        {penerimaanMenunggu.length === 0 ? (
                            <p className="text-xs text-muted-foreground">Tidak ada penerimaan menunggu verifikasi.</p>
                        ) : (
                            penerimaanMenunggu.map((p) => (
                                <div key={p.id} className="rounded-lg border border-border bg-muted/40 p-3 text-xs">
                                    <div className="font-semibold">{p.no_faktur} — {p.pemasok?.nama}</div>
                                    <div className="mt-1 space-y-0.5 text-muted-foreground">
                                        {p.details?.map((d) => (
                                            <div key={d.id}>
                                                {d.barang?.nama || d.kode_barang}: {d.jumlah_baik} baik,{' '}
                                                <span className="font-semibold text-red-600">{d.jumlah_rusak} rusak</span>
                                            </div>
                                        ))}
                                    </div>
                                    <Button asChild size="sm" className="mt-2.5 h-7 text-xs">
                                        <Link href={`/penerimaan/${p.id}`}>
                                            Verifikasi <ArrowRight className="size-3" />
                                        </Link>
                                    </Button>
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-3">
                        <CardTitle className="flex items-center gap-2">
                            <RotateCcw className="size-4" /> Retur Menunggu
                        </CardTitle>
                        <Badge variant="secondary">{returMenunggu.length}</Badge>
                    </CardHeader>
                    <CardContent className="space-y-2.5">
                        {returMenunggu.length === 0 ? (
                            <p className="text-xs text-muted-foreground">Tidak ada retur menunggu persetujuan.</p>
                        ) : (
                            returMenunggu.map((r) => (
                                <div key={r.id} className="rounded-lg border border-border bg-muted/40 p-3 text-xs">
                                    <div className="font-semibold">
                                        {r.no_retur} <span className="font-mono text-muted-foreground">({r.transaksi?.no_transaksi})</span>
                                    </div>
                                    <div className="mt-1 text-muted-foreground">
                                        {r.barang?.nama || r.kode_barang} &times; {r.jumlah} —{' '}
                                        <span className={r.layak_jual ? 'font-medium text-emerald-700' : 'font-semibold text-red-600'}>
                                            {r.layak_jual ? 'Layak Jual' : 'Tidak Layak Jual (Rusak)'}
                                        </span>
                                    </div>
                                    <Button asChild variant="outline" size="sm" className="mt-2.5 h-7 text-xs">
                                        <Link href="/retur">
                                            Proses Retur <ArrowRight className="size-3" />
                                        </Link>
                                    </Button>
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-3">
                        <CardTitle className="flex items-center gap-2">
                            <Clock className="size-4" /> Selisih & Klarifikasi Shift
                        </CardTitle>
                        <Link href="/shift" className="text-xs font-medium text-muted-foreground hover:text-foreground">
                            Semua Shift
                        </Link>
                    </CardHeader>
                    <CardContent className="space-y-2.5">
                        {shiftSelisih.length === 0 ? (
                            <p className="text-xs text-muted-foreground">Semua shift cocok tanpa selisih.</p>
                        ) : (
                            shiftSelisih.map((s) => (
                                <div key={s.id} className="rounded-lg border border-red-200 bg-red-50/40 p-3 text-xs">
                                    <div className="flex justify-between font-semibold">
                                        <span>Kasir: {s.kasir?.nama}</span>
                                        <span className={s.selisih < 0 ? 'text-red-600' : 'text-emerald-700'}>
                                            Selisih: {formatRp(s.selisih)}
                                        </span>
                                    </div>
                                    <div className="mt-1 text-muted-foreground">
                                        {s.catatan_klarifikasi || 'Perlu klarifikasi selisih kas.'}
                                    </div>
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>
            </div>

            {/* Chart & Low Stock */}
            <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0">
                        <div>
                            <CardTitle>Barang Terlaris (Top 5)</CardTitle>
                            <CardDescription>Berdasarkan kuantitas terjual pada transaksi lunas</CardDescription>
                        </div>
                        <Award className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="mb-4 h-52 w-full">
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={chartData}>
                                    <CartesianGrid strokeDasharray="3 3" stroke="#f4f4f5" vertical={false} />
                                    <XAxis dataKey="name" tick={{ fontSize: 11 }} />
                                    <YAxis allowDecimals={false} tick={{ fontSize: 11 }} />
                                    <Tooltip />
                                    <Bar dataKey="terjual" fill="#18181b" radius={[6, 6, 0, 0]} />
                                </BarChart>
                            </ResponsiveContainer>
                        </div>
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Barang</TableHead>
                                    <TableHead className="text-right">Terjual</TableHead>
                                    <TableHead className="text-right">Omzet</TableHead>
                                    <TableHead className="text-right">Laba Kotor</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {barangTerlaris.length === 0 ? (
                                    <TableRow>
                                        <TableCell colSpan={4} className="text-center text-muted-foreground">
                                            Belum ada data penjualan.
                                        </TableCell>
                                    </TableRow>
                                ) : (
                                    barangTerlaris.map((bt) => (
                                        <TableRow key={bt.kode_barang}>
                                            <TableCell className="font-medium">
                                                {bt.nama_barang}{' '}
                                                <span className="font-mono text-muted-foreground">({bt.kode_barang})</span>
                                            </TableCell>
                                            <TableCell className="text-right">{bt.total_terjual}</TableCell>
                                            <TableCell className="text-right">{formatRp(bt.total_omzet)}</TableCell>
                                            <TableCell className="text-right font-semibold text-emerald-600">
                                                {formatRp(bt.total_laba)}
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
                            <CardTitle>Peringatan Stok Menipis</CardTitle>
                            <CardDescription>Barang dengan stok &le; batas stok minimum</CardDescription>
                        </div>
                        <Button asChild variant="outline" size="sm">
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
                                        <TableCell colSpan={5} className="text-center text-emerald-600">
                                            Semua stok berada di atas batas minimum.
                                        </TableCell>
                                    </TableRow>
                                ) : (
                                    stokMenipis.map((b) => (
                                        <TableRow key={b.id}>
                                            <TableCell className="font-mono">{b.kode}</TableCell>
                                            <TableCell className="font-medium">{b.nama}</TableCell>
                                            <TableCell className="text-right font-semibold text-red-600">
                                                {b.stok} {b.satuan}
                                            </TableCell>
                                            <TableCell className="text-right text-muted-foreground">
                                                {b.stok_minimum} {b.satuan}
                                            </TableCell>
                                            <TableCell className="text-right">
                                                <Button asChild size="sm" className="h-7 text-[11px]">
                                                    <Link href={`/po/create?kode_barang=${b.kode}`}>Buat PO</Link>
                                                </Button>
                                            </TableCell>
                                        </TableRow>
                                    ))
                                )}
                            </TableBody>
                        </Table>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
