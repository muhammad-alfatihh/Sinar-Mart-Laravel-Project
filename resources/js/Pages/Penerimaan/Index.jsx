import React from 'react';
import { Head, Link, usePage } from '@inertiajs/react';
import { CreditCard, Plus } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDate, formatRp } from '@/lib/utils';

export default function PenerimaanIndex({ penerimaans, utangDagang, status }) {
    const { auth } = usePage().props;
    const isPemilik = auth?.user?.is_pemilik;

    return (
        <AppLayout header="Penerimaan Barang & Kartu Utang Dagang (P2)">
            <Head title="Penerimaan Barang & Utang Dagang" />

            <Card className="mb-6">
                <CardContent className="p-5">
                    <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div className="inline-flex flex-wrap items-center gap-1 rounded-lg bg-muted p-1 text-xs">
                            {[
                                { key: null, label: 'Semua', href: '/penerimaan' },
                                { key: 'menunggu', label: 'Menunggu Verifikasi', href: '/penerimaan?status=menunggu' },
                                { key: 'disetujui', label: 'Disetujui', href: '/penerimaan?status=disetujui' },
                                { key: 'ditolak', label: 'Ditolak', href: '/penerimaan?status=ditolak' },
                            ].map((tab) => (
                                <Link
                                    key={tab.label}
                                    href={tab.href}
                                    className={`rounded-md px-3 py-1.5 font-medium transition ${
                                        (status || null) === tab.key
                                            ? 'bg-background text-foreground shadow-xs'
                                            : 'text-muted-foreground hover:text-foreground'
                                    }`}
                                >
                                    {tab.label}
                                </Link>
                            ))}
                        </div>
                        <Button asChild size="sm">
                            <Link href="/penerimaan/create">
                                <Plus className="size-3.5" /> Catat Penerimaan Barang
                            </Link>
                        </Button>
                    </div>

                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Faktur</TableHead>
                                <TableHead>Tanggal</TableHead>
                                <TableHead>Pemasok</TableHead>
                                <TableHead>Rincian Fisik (Baik / Rusak)</TableHead>
                                <TableHead>Pembayaran</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead className="text-right">Aksi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {penerimaans.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={7} className="p-6 text-center text-muted-foreground">
                                        Belum ada data penerimaan barang.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                penerimaans.map((p) => (
                                    <TableRow key={p.id}>
                                        <TableCell className="font-mono font-semibold">{p.no_faktur}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDate(p.tanggal)}</TableCell>
                                        <TableCell className="font-medium">{p.pemasok?.nama}</TableCell>
                                        <TableCell>
                                            {p.details?.map((d) => (
                                                <div key={d.id}>
                                                    {d.barang?.nama || d.kode_barang}: Faktur <strong>{d.jumlah_faktur}</strong> (
                                                    <span className="font-medium text-emerald-700">{d.jumlah_baik} baik</span>,{' '}
                                                    <span className={d.jumlah_rusak > 0 ? 'font-semibold text-red-600' : 'text-muted-foreground'}>
                                                        {d.jumlah_rusak} rusak
                                                    </span>
                                                    )
                                                </div>
                                            ))}
                                        </TableCell>
                                        <TableCell>
                                            <Badge variant={p.status_bayar === 'tunai' ? 'outline' : 'default'}>
                                                {p.status_bayar === 'tunai' ? 'Tunai' : 'Utang Dagang'}
                                            </Badge>
                                            {p.jatuh_tempo && (
                                                <div className="mt-0.5 text-[11px] text-muted-foreground">
                                                    JT: {formatDate(p.jatuh_tempo)}
                                                </div>
                                            )}
                                        </TableCell>
                                        <TableCell>
                                            <Badge
                                                variant={
                                                    p.status_verifikasi === 'menunggu'
                                                        ? 'warning'
                                                        : p.status_verifikasi === 'disetujui'
                                                        ? 'success'
                                                        : 'destructive'
                                                }
                                            >
                                                {p.status_verifikasi.toUpperCase()}
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="text-right">
                                            <Button
                                                asChild
                                                variant={p.status_verifikasi === 'menunggu' && isPemilik ? 'default' : 'outline'}
                                                size="sm"
                                                className="h-7 text-[11px]"
                                            >
                                                <Link href={`/penerimaan/${p.id}`}>
                                                    {p.status_verifikasi === 'menunggu' && isPemilik ? 'Verifikasi' : 'Detail'}
                                                </Link>
                                            </Button>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <CreditCard className="size-4" /> Kartu Utang Dagang Pemasok (Pembayaran Kredit / Tempo)
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Faktur</TableHead>
                                <TableHead>Pemasok</TableHead>
                                <TableHead>Tanggal Faktur</TableHead>
                                <TableHead>Tanggal Jatuh Tempo</TableHead>
                                <TableHead className="text-right">Total Nilai Faktur</TableHead>
                                <TableHead>Status Verifikasi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {utangDagang.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="p-4 text-center text-muted-foreground">
                                        Tidak ada utang dagang tercatat.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                utangDagang.map((u) => (
                                    <TableRow key={u.id}>
                                        <TableCell className="font-mono font-semibold">{u.no_faktur}</TableCell>
                                        <TableCell className="font-medium">{u.pemasok?.nama}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDate(u.tanggal)}</TableCell>
                                        <TableCell className="font-semibold">{formatDate(u.jatuh_tempo)}</TableCell>
                                        <TableCell className="text-right font-semibold">{formatRp(u.total_nilai)}</TableCell>
                                        <TableCell className="uppercase">{u.status_verifikasi}</TableCell>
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
