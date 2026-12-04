import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { AlertTriangle, Receipt, ShieldAlert } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime, formatRp } from '@/lib/utils';

function TandaiStatusForm({ trx }) {
    const [status, setStatus] = useState(trx.status === 'diduga_duplikat' ? 'diduga_duplikat' : 'diduga_duplikat');
    const [alasan, setAlasan] = useState('');

    const submit = (e) => {
        e.preventDefault();
        router.post(`/transaksi/${trx.id}/status`, { status, alasan }, {
            onSuccess: () => setAlasan(''),
        });
    };

    return (
        <form onSubmit={submit} className="space-y-1.5">
            <select
                value={status}
                onChange={(e) => setStatus(e.target.value)}
                className="flex h-7 w-full rounded-md border border-input bg-background px-2 text-[11px]"
            >
                <option value="diduga_duplikat">Tandai Diduga Duplikat</option>
                <option value="lunas">Valid / Lunas</option>
            </select>
            <Input
                value={alasan}
                onChange={(e) => setAlasan(e.target.value)}
                placeholder="Alasan wajib (masuk jejak)..."
                className="h-7 px-2 text-[11px]"
                required
            />
            <Button type="submit" size="sm" className="h-7 w-full text-[11px]">
                Simpan Penandaan
            </Button>
        </form>
    );
}

export default function TransaksiIndex({ transaksis, filter, jumlahTerindikasi }) {
    return (
        <AppLayout header="Status Transaksi & Deteksi Diduga Duplikat (Tugas 4)">
            <Head title="Status Transaksi & Cek Duplikat" />

            <Alert variant="warning" className="mb-4">
                <ShieldAlert />
                <AlertDescription>
                    <strong>Aturan 6 (Immutability):</strong> Transaksi yang sudah lunas <strong>tidak boleh diubah rinciannya atau dihapus</strong>.
                    Sistem mendeteksi otomatis transaksi <strong>Diduga Duplikat</strong> (rincian barang &amp; total sama, kasir sama, waktu berdekatan &le; 5 menit). Penandaan status oleh Pemilik wajib menyertakan alasan dan tercatat pada <em>Jejak Perubahan</em>.
                </AlertDescription>
            </Alert>

            <Card>
                <CardContent className="p-5">
                    <div className="mb-4">
                        <div className="inline-flex gap-1 rounded-lg bg-muted p-1 text-xs">
                            <Link
                                href="/transaksi?filter=semua"
                                className={`rounded-md px-3 py-1.5 font-medium ${
                                    filter === 'semua' ? 'bg-background text-foreground shadow-xs' : 'text-muted-foreground'
                                }`}
                            >
                                Semua Transaksi
                            </Link>
                            <Link
                                href="/transaksi?filter=duplikat"
                                className={`inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 font-medium ${
                                    filter === 'duplikat' ? 'bg-background text-red-600 shadow-xs' : 'text-red-600'
                                }`}
                            >
                                <AlertTriangle className="size-3.5" /> Diduga Duplikat ({jumlahTerindikasi})
                            </Link>
                        </div>
                    </div>

                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>No Transaksi</TableHead>
                                <TableHead>Waktu & Kasir</TableHead>
                                <TableHead>Rincian Item</TableHead>
                                <TableHead className="text-right">Total & Metode</TableHead>
                                <TableHead>Status & Penanda</TableHead>
                                <TableHead>Tindakan Pemilik (Wajib Alasan)</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {transaksis.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="p-6 text-center text-muted-foreground">
                                        Tidak ada transaksi ditemukan.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                transaksis.map((trx) => (
                                    <TableRow key={trx.id} className={trx.terindikasi_duplikat || trx.status === 'diduga_duplikat' ? 'bg-red-50/30' : ''}>
                                        <TableCell>
                                            <div className="font-mono font-semibold">{trx.no_transaksi}</div>
                                            <Link href={`/transaksi/${trx.id}/struk`} className="mt-0.5 inline-flex items-center gap-1 text-[11px] text-muted-foreground hover:text-foreground hover:underline">
                                                <Receipt className="size-3" /> Lihat Struk
                                            </Link>
                                            {!trx.kunci_idempoten && (
                                                <div className="mt-0.5 text-[10px] text-amber-700">Tanpa kunci idempoten</div>
                                            )}
                                        </TableCell>
                                        <TableCell>
                                            <div className="font-medium">{formatDateTime(trx.waktu)}</div>
                                            <div className="text-muted-foreground">Kasir: {trx.kasir?.nama}</div>
                                        </TableCell>
                                        <TableCell>
                                            {trx.details?.map((d) => (
                                                <div key={d.id}>
                                                    {d.nama_barang} ({d.jumlah} &times; {formatRp(d.harga_satuan)})
                                                </div>
                                            ))}
                                        </TableCell>
                                        <TableCell className="text-right">
                                            <div className="font-semibold">{formatRp(trx.total)}</div>
                                            <div className="text-[11px] uppercase text-muted-foreground">{trx.metode_bayar}</div>
                                        </TableCell>
                                        <TableCell>
                                            <Badge variant={trx.status === 'lunas' ? 'success' : 'destructive'}>
                                                {trx.status.replace('_', ' ').toUpperCase()}
                                            </Badge>
                                            {trx.terindikasi_duplikat && trx.status === 'lunas' && (
                                                <div className="mt-1">
                                                    <Badge variant="warning" className="gap-1 text-[10px]">
                                                        <AlertTriangle className="size-3" /> DIDUGA DUPLIKAT
                                                    </Badge>
                                                </div>
                                            )}
                                            {trx.catatan_status && (
                                                <div className="mt-1 text-[11px] text-muted-foreground">
                                                    Catatan: {trx.catatan_status}
                                                </div>
                                            )}
                                        </TableCell>
                                        <TableCell>
                                            <TandaiStatusForm trx={trx} />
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
