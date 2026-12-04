import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { AlertTriangle, Plus } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

export default function StokMenipis({ barangs }) {
    return (
        <AppLayout header="Peringatan Stok Menipis (Aturan 8)">
            <Head title="Peringatan Stok Menipis" />
            <Card>
                <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-3 space-y-0">
                    <div className="flex items-start gap-2.5">
                        <div className="rounded-md border border-red-200 bg-red-50 p-2 text-red-600">
                            <AlertTriangle className="size-4" />
                        </div>
                        <div>
                            <CardTitle>Daftar Barang di Bawah / Sama Dengan Batas Minimum</CardTitle>
                            <CardDescription>Segera buat Purchase Order (PO) ke pemasok untuk mencegah kekosongan barang.</CardDescription>
                        </div>
                    </div>
                    <Button asChild size="sm">
                        <Link href="/po/create">
                            <Plus className="size-3.5" /> Buat Purchase Order
                        </Link>
                    </Button>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Kode</TableHead>
                                <TableHead>Nama Barang</TableHead>
                                <TableHead>Kategori</TableHead>
                                <TableHead className="text-right">Stok Saat Ini</TableHead>
                                <TableHead className="text-right">Batas Minimum</TableHead>
                                <TableHead className="text-right">Kekurangan</TableHead>
                                <TableHead className="text-right">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {barangs.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7} className="p-6 text-center font-medium text-emerald-600">
                                        Semua stok barang berada di atas batas minimum.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                barangs.map((b) => (
                                    <TableRow key={b.id}>
                                        <TableCell className="font-mono font-semibold">{b.kode}</TableCell>
                                        <TableCell className="font-medium">{b.nama}</TableCell>
                                        <TableCell>{b.kategori}</TableCell>
                                        <TableCell className="text-right font-semibold text-red-600">
                                            {b.stok} {b.satuan}
                                        </TableCell>
                                        <TableCell className="text-right">{b.stok_minimum} {b.satuan}</TableCell>
                                        <TableCell className="text-right font-semibold text-amber-700">
                                            {Math.max(0, b.stok_minimum - b.stok)} {b.satuan}
                                        </TableCell>
                                        <TableCell className="text-right">
                                            <Button asChild size="sm" className="h-7 text-[11px]">
                                                <Link href={`/po/create?kode_barang=${b.kode}`}>Pesan (PO)</Link>
                                            </Button>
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
