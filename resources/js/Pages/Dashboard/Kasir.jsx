import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { ChevronRight, Clock, Lock, Printer, RotateCcw, ShoppingCart, Unlock } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatRp } from '@/lib/utils';

export default function Kasir({ activeShift, activeRingkasan, transaksiTerakhir }) {
    return (
        <AppLayout header="Dashboard Kasir">
            <Head title="Dashboard Kasir" />

            <div className="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <Card className="lg:col-span-2">
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <Clock className="size-4" /> Status Shift Kasir Anda
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        {activeShift ? (
                            <div className="rounded-lg border border-emerald-200 bg-emerald-50/50 p-4">
                                <div className="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <Badge variant="success">SHIFT AKTIF</Badge>
                                        <div className="mt-1.5 text-base font-semibold">{activeShift.nama_shift}</div>
                                        <div className="text-xs text-muted-foreground">
                                            Dibuka: {formatDateTime(activeShift.waktu_buka)} &bull; Modal Awal: {formatRp(activeShift.modal_awal)}
                                        </div>
                                    </div>
                                    <div className="flex gap-2">
                                        <Button asChild size="sm">
                                            <Link href="/pos">
                                                <ShoppingCart className="size-3.5" /> Buka POS Kasir
                                            </Link>
                                        </Button>
                                        <Button asChild variant="destructive" size="sm">
                                            <Link href="/shift">
                                                <Lock className="size-3.5" /> Tutup Shift
                                            </Link>
                                        </Button>
                                    </div>
                                </div>
                                <div className="mt-4 grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                                    <div className="rounded-md border border-border bg-background p-3">
                                        <div className="text-muted-foreground">Transaksi</div>
                                        <div className="mt-0.5 text-base font-bold">{activeRingkasan?.jumlah_transaksi || 0}</div>
                                    </div>
                                    <div className="rounded-md border border-border bg-background p-3">
                                        <div className="text-muted-foreground">Tunai</div>
                                        <div className="mt-0.5 text-base font-bold">{formatRp(activeRingkasan?.total_tunai)}</div>
                                    </div>
                                    <div className="rounded-md border border-border bg-background p-3">
                                        <div className="text-muted-foreground">QRIS / Transfer</div>
                                        <div className="mt-0.5 text-base font-bold">
                                            {formatRp((activeRingkasan?.total_qris || 0) + (activeRingkasan?.total_transfer || 0))}
                                        </div>
                                    </div>
                                    <div className="rounded-md border border-border bg-background p-3">
                                        <div className="text-muted-foreground">Uang Seharusnya</div>
                                        <div className="mt-0.5 text-base font-bold text-emerald-700">
                                            {formatRp(activeRingkasan?.uang_seharusnya)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ) : (
                            <div className="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50/60 p-4">
                                <div>
                                    <div className="text-sm font-semibold text-amber-950">Belum Ada Shift Aktif</div>
                                    <div className="mt-0.5 text-xs text-amber-800">
                                        Buka shift terlebih dahulu dan masukkan modal awal laci kas untuk memulai transaksi.
                                    </div>
                                </div>
                                <Button asChild size="sm">
                                    <Link href="/shift">
                                        <Unlock className="size-3.5" /> Buka Shift Sekarang
                                    </Link>
                                </Button>
                            </div>
                        )}
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Akses Cepat Kasir</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-2 text-xs">
                        {[
                            { href: '/pos', icon: ShoppingCart, label: 'Transaksi Penjualan (POS)' },
                            { href: '/retur', icon: RotateCcw, label: 'Ajukan Retur Pelanggan' },
                            { href: '/shift', icon: Clock, label: 'Kelola Shift & Tutup Kasir' },
                        ].map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className="flex items-center justify-between rounded-lg border border-border p-3 font-medium transition hover:bg-accent"
                            >
                                <span className="flex items-center gap-2">
                                    <item.icon className="size-4 text-muted-foreground" />
                                    {item.label}
                                </span>
                                <ChevronRight className="size-4 text-muted-foreground" />
                            </Link>
                        ))}
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Riwayat Transaksi Terakhir Anda</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Transaksi</TableHead>
                                <TableHead>Waktu</TableHead>
                                <TableHead>Metode</TableHead>
                                <TableHead className="text-right">Total</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead className="text-right">Struk</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {transaksiTerakhir.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="text-center text-muted-foreground">
                                        Belum ada transaksi.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                transaksiTerakhir.map((trx) => (
                                    <TableRow key={trx.id}>
                                        <TableCell className="font-mono font-semibold">{trx.no_transaksi}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDateTime(trx.waktu)}</TableCell>
                                        <TableCell className="uppercase">{trx.metode_bayar}</TableCell>
                                        <TableCell className="text-right font-semibold">{formatRp(trx.total)}</TableCell>
                                        <TableCell>
                                            <Badge variant={trx.status === 'lunas' ? 'success' : 'warning'}>
                                                {trx.status.replace('_', ' ').toUpperCase()}
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="text-right">
                                            <Link href={`/transaksi/${trx.id}/struk`} className="inline-flex items-center gap-1 font-medium hover:underline">
                                                <Printer className="size-3.5" /> Cetak Struk
                                            </Link>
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
