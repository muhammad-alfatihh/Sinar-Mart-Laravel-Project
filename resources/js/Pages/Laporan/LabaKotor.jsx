import React from 'react';
import { Head } from '@inertiajs/react';
import { AlertTriangle, Printer, TrendingUp } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatRp } from '@/lib/utils';

export default function LabaKotor({
    labaPerBarang,
    totalPenjualan,
    totalHpp,
    totalLabaKotor,
    kerugianRetur,
    kerugianPenerimaan,
    stokMenipis,
}) {
    return (
        <AppLayout header="Laporan Laba Kotor per Barang & Analisis Stok Menipis (Khusus Pemilik)">
            <Head title="Laporan Laba Kotor & Stok Menipis" />

            <div className="mb-4 flex justify-end no-print">
                <Button variant="outline" size="sm" onClick={() => window.print()}>
                    <Printer className="size-3.5" /> Cetak Laporan Laba Kotor
                </Button>
            </div>

            <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Total Penjualan (Bruto)</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-xl font-bold">{formatRp(totalPenjualan)}</div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Total Harga Pokok (HPP)</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-xl font-bold text-muted-foreground">{formatRp(totalHpp)}</div>
                    </CardContent>
                </Card>
                <Card className="border-emerald-200 bg-emerald-50/40">
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-semibold text-emerald-700">Total Laba Kotor</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold text-emerald-700">{formatRp(totalLabaKotor)}</div>
                    </CardContent>
                </Card>
                <Card className="border-red-200 bg-red-50/40">
                    <CardHeader className="pb-2">
                        <CardTitle className="text-xs font-semibold text-red-700">Kerugian Barang Rusak</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="text-xl font-bold text-red-700">{formatRp(kerugianRetur + kerugianPenerimaan)}</div>
                        <div className="mt-0.5 text-[11px] text-red-600">
                            Retur: {formatRp(kerugianRetur)} &bull; Penerimaan: {formatRp(kerugianPenerimaan)}
                        </div>
                    </CardContent>
                </Card>
            </div>

            <Card className="mb-6">
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <TrendingUp className="size-4" /> Margin & Laba Kotor per Barang (Harga Jual − Harga Beli)
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Kode</TableHead>
                                <TableHead>Nama Barang</TableHead>
                                <TableHead className="text-right">Qty Terjual</TableHead>
                                <TableHead className="text-right">Total HPP (Beli)</TableHead>
                                <TableHead className="text-right">Total Penjualan</TableHead>
                                <TableHead className="text-right">Laba Kotor</TableHead>
                                <TableHead className="text-right">Margin %</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {labaPerBarang.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7} className="p-6 text-center text-muted-foreground">
                                        Belum ada data penjualan.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                labaPerBarang.map((row) => {
                                    const margin = row.total_penjualan > 0 ? ((row.laba_kotor / row.total_penjualan) * 100).toFixed(1) : '0.0';
                                    return (
                                        <TableRow key={row.kode_barang}>
                                            <TableCell className="font-mono font-semibold">{row.kode_barang}</TableCell>
                                            <TableCell className="font-medium">{row.nama_barang}</TableCell>
                                            <TableCell className="text-right">{row.total_qty}</TableCell>
                                            <TableCell className="text-right text-muted-foreground">{formatRp(row.total_hpp)}</TableCell>
                                            <TableCell className="text-right">{formatRp(row.total_penjualan)}</TableCell>
                                            <TableCell className="text-right font-semibold text-emerald-700">{formatRp(row.laba_kotor)}</TableCell>
                                            <TableCell className="text-right font-semibold">{margin}%</TableCell>
                                        </TableRow>
                                    );
                                })
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <AlertTriangle className="size-4 text-red-600" /> Analisis Stok Menipis (Perlu Restock)
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Kode</TableHead>
                                <TableHead>Nama Barang</TableHead>
                                <TableHead className="text-right">Stok Saat Ini</TableHead>
                                <TableHead className="text-right">Stok Minimum</TableHead>
                                <TableHead className="text-right">Estimasi Biaya Restock</TableHead>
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
                                stokMenipis.map((b) => {
                                    const kekurangan = Math.max(0, b.stok_minimum - b.stok);
                                    return (
                                        <TableRow key={b.id}>
                                            <TableCell className="font-mono">{b.kode}</TableCell>
                                            <TableCell className="font-medium">{b.nama}</TableCell>
                                            <TableCell className="text-right font-semibold text-red-600">
                                                {b.stok} {b.satuan}
                                            </TableCell>
                                            <TableCell className="text-right">{b.stok_minimum} {b.satuan}</TableCell>
                                            <TableCell className="text-right font-semibold">
                                                {formatRp(kekurangan * b.harga_beli)}
                                            </TableCell>
                                        </TableRow>
                                    );
                                })
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
