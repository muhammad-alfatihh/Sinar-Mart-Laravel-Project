import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDate } from '@/lib/utils';

export default function PoIndex({ purchaseOrders }) {
    return (
        <AppLayout header="Purchase Order (PO) ke Pemasok (P2)">
            <Head title="Purchase Order (PO)" />
            <Card>
                <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-3 space-y-0">
                    <div>
                        <CardTitle>Daftar Pesanan Pembelian (PO)</CardTitle>
                        <CardDescription>Nomor PO dibuat otomatis dan berurutan per hari (PO-YYYYMMDD-XXXX).</CardDescription>
                    </div>
                    <Button asChild size="sm">
                        <Link href="/po/create">
                            <Plus className="size-3.5" /> Buat PO Baru
                        </Link>
                    </Button>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No PO</TableHead>
                                <TableHead>Tanggal</TableHead>
                                <TableHead>Pemasok</TableHead>
                                <TableHead>Rincian Barang</TableHead>
                                <TableHead>Dibuat Oleh</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead className="text-right">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {purchaseOrders.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7} className="p-6 text-center text-muted-foreground">
                                        Belum ada Purchase Order.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                purchaseOrders.map((po) => (
                                    <TableRow key={po.id}>
                                        <TableCell className="font-mono font-semibold">{po.no_po}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDate(po.tanggal)}</TableCell>
                                        <TableCell className="font-medium">{po.pemasok?.nama}</TableCell>
                                        <TableCell>
                                            {po.details?.map((d) => (
                                                <div key={d.id}>
                                                    {d.barang?.nama || d.kode_barang} (<strong>{d.jumlah_pesan}</strong>)
                                                </div>
                                            ))}
                                        </TableCell>
                                        <TableCell className="text-muted-foreground">{po.pembuat?.nama}</TableCell>
                                        <TableCell>
                                            <Badge variant={po.status === 'menunggu_penerimaan' ? 'warning' : po.status === 'diterima' ? 'success' : 'secondary'}>
                                                {po.status.replace('_', ' ')}
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="text-right">
                                            {po.status === 'menunggu_penerimaan' ? (
                                                <Button asChild variant="outline" size="sm" className="h-7 text-[11px]">
                                                    <Link href={`/penerimaan/create?po_id=${po.id}`}>Catat Penerimaan</Link>
                                                </Button>
                                            ) : (
                                                <span className="text-muted-foreground">Selesai</span>
                                            )}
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
