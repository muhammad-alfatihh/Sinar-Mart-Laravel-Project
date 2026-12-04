import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import { Award, BarChart3, Printer } from 'lucide-react';
import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatRp } from '@/lib/utils';

export default function LaporanPenjualan({
    periode,
    tanggalMulai,
    tanggalSelesai,
    transaksis,
    totalOmzet,
    totalDiskon,
    jumlahTransaksi,
    rekapMetode,
    produkTerlaris,
}) {
    const [p, setP] = useState(periode || 'semua');
    const [mulai, setMulai] = useState(tanggalMulai || '');
    const [selesai, setSelesai] = useState(tanggalSelesai || '');

    const applyFilter = (e) => {
        e.preventDefault();
        router.get('/laporan/penjualan', {
            periode: p,
            tanggal_mulai: mulai,
            tanggal_selesai: selesai,
        });
    };

    const chartData = (produkTerlaris || []).map((item) => ({
        name: item.nama_barang,
        omzet: Number(item.total_omzet),
    }));

    return (
        <AppLayout header="Laporan Penjualan Berkala (Harian, Mingguan, Bulanan)">
            <Head title="Laporan Penjualan Berkala" />

            <Card className="mb-6 no-print">
                <CardContent className="p-4">
                    <form onSubmit={applyFilter} className="flex flex-wrap items-end gap-3 text-xs">
                        <div className="space-y-1">
                            <Label>Periode</Label>
                            <select
                                value={p}
                                onChange={(e) => setP(e.target.value)}
                                className="flex h-8 w-44 rounded-md border border-input bg-background px-2.5 text-xs shadow-xs"
                            >
                                <option value="semua">Semua Data</option>
                                <option value="harian">Harian</option>
                                <option value="mingguan">Mingguan (Minggu Ini)</option>
                                <option value="bulanan">Bulanan (Bulan Ini)</option>
                                <option value="custom">Rentang Tanggal Custom</option>
                            </select>
                        </div>
                        <div className="space-y-1">
                            <Label>Tanggal Mulai</Label>
                            <Input type="date" value={mulai} onChange={(e) => setMulai(e.target.value)} className="h-8 text-xs" />
                        </div>
                        <div className="space-y-1">
                            <Label>Tanggal Selesai</Label>
                            <Input type="date" value={selesai} onChange={(e) => setSelesai(e.target.value)} className="h-8 text-xs" />
                        </div>
                        <Button type="submit" size="sm">Terapkan Filter</Button>
                        <Button type="button" variant="outline" size="sm" className="ml-auto" onClick={() => window.print()}>
                            <Printer className="size-3.5" /> Cetak Laporan
                        </Button>
                    </form>
                </CardContent>
            </Card>

            <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Total Omzet (Lunas)</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{formatRp(totalOmzet)}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Jumlah Transaksi</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{jumlahTransaksi}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Total Diskon</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold text-amber-600">{formatRp(totalDiskon)}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Komposisi Metode Bayar</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-0.5 text-xs">
                        <div>Tunai: <strong>{formatRp(rekapMetode?.tunai?.total)}</strong> ({rekapMetode?.tunai?.jumlah})</div>
                        <div>QRIS: <strong>{formatRp(rekapMetode?.qris?.total)}</strong> ({rekapMetode?.qris?.jumlah})</div>
                        <div>Transfer: <strong>{formatRp(rekapMetode?.transfer?.total)}</strong> ({rekapMetode?.transfer?.jumlah})</div>
                    </CardContent>
                </Card>
            </div>

            <div className="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <BarChart3 className="size-4" /> Grafik Omzet Produk Terlaris
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="h-56 w-full">
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={chartData}>
                                    <CartesianGrid strokeDasharray="3 3" stroke="#f4f4f5" vertical={false} />
                                    <XAxis dataKey="name" tick={{ fontSize: 11 }} />
                                    <YAxis tick={{ fontSize: 11 }} />
                                    <Tooltip formatter={(val) => formatRp(val)} />
                                    <Bar dataKey="omzet" fill="#18181b" radius={[6, 6, 0, 0]} />
                                </BarChart>
                            </ResponsiveContainer>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <Award className="size-4" /> Rekap Produk Terlaris
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Kode</TableHead>
                                    <TableHead>Nama Barang</TableHead>
                                    <TableHead className="text-right">Qty</TableHead>
                                    <TableHead className="text-right">Omzet</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {produkTerlaris.length === 0 ? (
                                    <TableRow>
                                        <TableCell colSpan={4} className="text-center text-muted-foreground">Tidak ada data penjualan.</TableCell>
                                    </TableRow>
                                ) : (
                                    produkTerlaris.map((item) => (
                                        <TableRow key={item.kode_barang}>
                                            <TableCell className="font-mono">{item.kode_barang}</TableCell>
                                            <TableCell className="font-medium">{item.nama_barang}</TableCell>
                                            <TableCell className="text-right font-semibold">{item.total_qty}</TableCell>
                                            <TableCell className="text-right font-semibold">{formatRp(item.total_omzet)}</TableCell>
                                        </TableRow>
                                    ))
                                )}
                            </TableBody>
                        </Table>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Daftar Transaksi Periode Terpilih</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Transaksi</TableHead>
                                <TableHead>Waktu</TableHead>
                                <TableHead>Kasir</TableHead>
                                <TableHead>Metode</TableHead>
                                <TableHead className="text-right">Subtotal</TableHead>
                                <TableHead className="text-right">Diskon</TableHead>
                                <TableHead className="text-right">Total</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {transaksis.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7} className="text-center text-muted-foreground">Belum ada transaksi.</TableCell>
                                </TableRow>
                            ) : (
                                transaksis.map((t) => (
                                    <TableRow key={t.id}>
                                        <TableCell className="font-mono font-semibold">{t.no_transaksi}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDateTime(t.waktu)}</TableCell>
                                        <TableCell>{t.kasir?.nama}</TableCell>
                                        <TableCell className="uppercase">{t.metode_bayar}</TableCell>
                                        <TableCell className="text-right">{formatRp(t.subtotal)}</TableCell>
                                        <TableCell className="text-right text-amber-700">-{formatRp(t.diskon)}</TableCell>
                                        <TableCell className="text-right font-semibold">{formatRp(t.total)}</TableCell>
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
