import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import {
    AlertTriangle,
    Building2,
    ClipboardList,
    Clock,
    CreditCard,
    MapPin,
    Phone,
    Send,
    Truck,
} from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDate, formatRp } from '@/lib/utils';

function KonfirmasiKirimForm({ poId }) {
    const [catatan, setCatatan] = useState('');
    const [sending, setSending] = useState(false);

    const submit = (e) => {
        e.preventDefault();
        if (!catatan.trim()) return;
        setSending(true);
        router.post(
            `/pemasok/po/${poId}/konfirmasi`,
            { catatan_pengiriman: catatan },
            {
                onSuccess: () => setCatatan(''),
                onFinish: () => setSending(false),
            }
        );
    };

    return (
        <form onSubmit={submit} className="flex gap-1.5">
            <Input
                value={catatan}
                onChange={(e) => setCatatan(e.target.value)}
                placeholder="Estimasi tiba / info kirim..."
                className="h-7 min-w-[160px] px-2 text-[11px]"
                required
            />
            <Button type="submit" size="sm" className="h-7 shrink-0 px-2.5 text-[11px]" disabled={sending}>
                <Send className="size-3" /> Kirim
            </Button>
        </form>
    );
}

export default function PemasokDashboard({ pemasok, purchaseOrders, penerimaans, stats }) {
    return (
        <AppLayout header="Portal Pemasok (Supplier)">
            <Head title="Portal Pemasok" />

            {pemasok && (
                <Card className="mb-6">
                    <CardContent className="flex flex-wrap items-center justify-between gap-4 p-5">
                        <div className="flex items-start gap-3">
                            <div className="flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                <Building2 className="size-5" />
                            </div>
                            <div>
                                <div className="flex items-center gap-2">
                                    <h2 className="text-base font-semibold">{pemasok.nama}</h2>
                                    <Badge variant="outline">{pemasok.kategori_produk || 'Pemasok Tetap'}</Badge>
                                </div>
                                <div className="mt-1 flex flex-wrap items-center gap-4 text-xs text-muted-foreground">
                                    <span className="inline-flex items-center gap-1">
                                        <Phone className="size-3.5" /> {pemasok.kontak}
                                    </span>
                                    {pemasok.alamat && (
                                        <span className="inline-flex items-center gap-1">
                                            <MapPin className="size-3.5" /> {pemasok.alamat}
                                        </span>
                                    )}
                                </div>
                            </div>
                        </div>
                        <Badge variant="success">Mitra Pemasok Tetap Toko Sinar Mart</Badge>
                    </CardContent>
                </Card>
            )}

            {/* KPI Cards */}
            <div className="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Total PO Masuk</CardTitle>
                        <ClipboardList className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{stats.total_po}</div>
                        <p className="mt-1 text-xs text-muted-foreground">Pesanan pembelian dari Toko Sinar Mart</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Menunggu Pengiriman</CardTitle>
                        <Clock className="size-4 text-amber-600" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold text-amber-600">{stats.po_menunggu} PO</div>
                        <p className="mt-1 text-xs text-muted-foreground">Perlu disiapkan & dikirim ke gudang</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Tagihan Tempo (Utang Toko)</CardTitle>
                        <CreditCard className="size-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">{formatRp(stats.total_tagihan_utang)}</div>
                        <p className="mt-1 text-xs text-muted-foreground">Total faktur pembayaran kredit/tempo</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle className="text-xs font-medium text-muted-foreground">Barang Rusak / Klaim Retur</CardTitle>
                        <AlertTriangle className={`size-4 ${stats.total_barang_rusak > 0 ? 'text-red-600' : 'text-muted-foreground'}`} />
                    </CardHeader>
                    <CardContent>
                        <div className={`text-2xl font-bold ${stats.total_barang_rusak > 0 ? 'text-red-600' : ''}`}>
                            {stats.total_barang_rusak} Unit
                        </div>
                        <p className="mt-1 text-xs text-muted-foreground">Tercatat saat pengecekan fisik gudang</p>
                    </CardContent>
                </Card>
            </div>

            {/* Daftar PO Masuk */}
            <Card className="mb-6">
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <ClipboardList className="size-4" /> Pesanan Pembelian (PO) dari Toko Sinar Mart
                    </CardTitle>
                    <CardDescription>
                        Kirim konfirmasi estimasi pengiriman atau nomor resi untuk PO yang berstatus menunggu penerimaan.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No PO</TableHead>
                                <TableHead>Tanggal</TableHead>
                                <TableHead>Rincian Barang Dipesan</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Catatan</TableHead>
                                <TableHead>Konfirmasi Pengiriman</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {purchaseOrders.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="p-6 text-center text-muted-foreground">
                                        Belum ada pesanan pembelian masuk.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                purchaseOrders.map((po) => (
                                    <TableRow key={po.id}>
                                        <TableCell className="font-mono font-semibold">{po.no_po}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDate(po.tanggal)}</TableCell>
                                        <TableCell>
                                            {po.details?.map((d) => (
                                                <div key={d.id}>
                                                    {d.barang?.nama || d.kode_barang} (<strong>{d.jumlah_pesan}</strong>)
                                                </div>
                                            ))}
                                        </TableCell>
                                        <TableCell>
                                            <Badge variant={po.status === 'menunggu_penerimaan' ? 'warning' : 'success'}>
                                                {po.status.replace('_', ' ')}
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="max-w-xs text-muted-foreground">{po.catatan || '-'}</TableCell>
                                        <TableCell>
                                            {po.status === 'menunggu_penerimaan' ? (
                                                <KonfirmasiKirimForm poId={po.id} />
                                            ) : (
                                                <span className="text-xs text-muted-foreground">Sudah diterima gudang</span>
                                            )}
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            {/* Riwayat Faktur Penerimaan & Klaim Retur */}
            <Card>
                <CardHeader>
                    <CardTitle className="flex items-center gap-2">
                        <Truck className="size-4" /> Riwayat Faktur Penerimaan, Verifikasi & Pembayaran
                    </CardTitle>
                    <CardDescription>
                        Memantau hasil pengecekan fisik (jumlah baik/rusak), keputusan verifikasi Pemilik, dan jadwal jatuh tempo pembayaran.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Faktur</TableHead>
                                <TableHead>Tanggal</TableHead>
                                <TableHead>Hasil Pengecekan Fisik</TableHead>
                                <TableHead className="text-right">Nilai Faktur</TableHead>
                                <TableHead>Pembayaran & Jatuh Tempo</TableHead>
                                <TableHead>Status Verifikasi</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {penerimaans.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="p-6 text-center text-muted-foreground">
                                        Belum ada faktur penerimaan tercatat.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                penerimaans.map((p) => (
                                    <TableRow key={p.id}>
                                        <TableCell className="font-mono font-semibold">{p.no_faktur}</TableCell>
                                        <TableCell className="text-muted-foreground">{formatDate(p.tanggal)}</TableCell>
                                        <TableCell>
                                            {p.details?.map((d) => (
                                                <div key={d.id} className="space-y-0.5">
                                                    <div>
                                                        {d.barang?.nama || d.kode_barang}: Faktur <strong>{d.jumlah_faktur}</strong> (
                                                        <span className="font-medium text-emerald-700">{d.jumlah_baik} baik</span>,{' '}
                                                        <span className={d.jumlah_rusak > 0 ? 'font-semibold text-red-600' : 'text-muted-foreground'}>
                                                            {d.jumlah_rusak} rusak
                                                        </span>
                                                        )
                                                    </div>
                                                    {d.tindak_lanjut_rusak && (
                                                        <div className="text-[11px] font-medium text-red-600">
                                                            Tindak lanjut: {d.tindak_lanjut_rusak.replaceAll('_', ' ')}
                                                        </div>
                                                    )}
                                                </div>
                                            ))}
                                        </TableCell>
                                        <TableCell className="text-right font-semibold">{formatRp(p.total_nilai)}</TableCell>
                                        <TableCell>
                                            <Badge variant={p.status_bayar === 'tunai' ? 'outline' : 'default'}>
                                                {p.status_bayar === 'tunai' ? 'Tunai' : 'Utang Dagang'}
                                            </Badge>
                                            {p.jatuh_tempo && (
                                                <div className="mt-0.5 text-[11px] text-muted-foreground">
                                                    Jatuh tempo: {formatDate(p.jatuh_tempo)}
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
