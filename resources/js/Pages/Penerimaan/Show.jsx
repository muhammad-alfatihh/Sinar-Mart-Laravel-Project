import React from 'react';
import { Head, Link, useForm, usePage } from '@inertiajs/react';
import { ArrowLeft, Check, ShieldCheck } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDate } from '@/lib/utils';

export default function PenerimaanShow({ penerimaan }) {
    const { auth } = usePage().props;
    const isPemilik = auth?.user?.is_pemilik;

    const { data, setData, post, processing } = useForm({
        keputusan: 'disetujui',
        tindak_lanjut_rusak: 'klaim_retur_pemasok',
        catatan_verifikasi: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(`/penerimaan/${penerimaan.id}/verifikasi`);
    };

    return (
        <AppLayout header="Detail & Verifikasi Penerimaan Barang">
            <Head title={`Penerimaan ${penerimaan.no_faktur}`} />

            <div className="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <Card className="lg:col-span-2">
                    <CardHeader className="flex flex-row flex-wrap items-center justify-between gap-2 border-b border-border pb-4">
                        <div>
                            <div className="text-xs text-muted-foreground">Nomor Faktur</div>
                            <CardTitle className="font-mono text-lg">{penerimaan.no_faktur}</CardTitle>
                        </div>
                        <Badge
                            variant={
                                penerimaan.status_verifikasi === 'menunggu'
                                    ? 'warning'
                                    : penerimaan.status_verifikasi === 'disetujui'
                                    ? 'success'
                                    : 'destructive'
                            }
                        >
                            STATUS: {penerimaan.status_verifikasi.toUpperCase()}
                        </Badge>
                    </CardHeader>
                    <CardContent className="pt-5">
                        <div className="mb-5 grid grid-cols-2 gap-4 text-xs sm:grid-cols-4">
                            <div>
                                <div className="text-muted-foreground">Pemasok</div>
                                <div className="mt-0.5 font-semibold">{penerimaan.pemasok?.nama}</div>
                            </div>
                            <div>
                                <div className="text-muted-foreground">Tanggal</div>
                                <div className="mt-0.5 font-semibold">{formatDate(penerimaan.tanggal)}</div>
                            </div>
                            <div>
                                <div className="text-muted-foreground">Pembayaran</div>
                                <div className="mt-0.5 font-semibold">
                                    {penerimaan.status_bayar === 'tunai' ? 'Tunai' : 'Utang Dagang'}
                                </div>
                                {penerimaan.jatuh_tempo && (
                                    <div className="text-muted-foreground">JT: {formatDate(penerimaan.jatuh_tempo)}</div>
                                )}
                            </div>
                            <div>
                                <div className="text-muted-foreground">Dicatat Oleh</div>
                                <div className="mt-0.5 font-semibold">{penerimaan.pembuat?.nama}</div>
                            </div>
                        </div>

                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Barang</TableHead>
                                    <TableHead className="text-right">Faktur</TableHead>
                                    <TableHead className="text-right text-emerald-700">Baik</TableHead>
                                    <TableHead className="text-right text-red-600">Rusak</TableHead>
                                    <TableHead>Catatan Kondisi</TableHead>
                                    <TableHead>Tindak Lanjut Rusak</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {penerimaan.details?.map((d) => (
                                    <TableRow key={d.id}>
                                        <TableCell className="font-medium">
                                            {d.barang?.nama || d.kode_barang}{' '}
                                            <span className="font-mono text-muted-foreground">({d.kode_barang})</span>
                                        </TableCell>
                                        <TableCell className="text-right font-semibold">{d.jumlah_faktur}</TableCell>
                                        <TableCell className="text-right font-semibold text-emerald-700">{d.jumlah_baik}</TableCell>
                                        <TableCell className="text-right font-semibold text-red-600">{d.jumlah_rusak}</TableCell>
                                        <TableCell className="text-muted-foreground">{d.catatan || '-'}</TableCell>
                                        <TableCell>{d.tindak_lanjut_rusak ? d.tindak_lanjut_rusak.replaceAll('_', ' ') : '-'}</TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>

                        {penerimaan.verifikator && (
                            <div className="mt-4 space-y-1 rounded-lg border border-border bg-muted/40 p-3.5 text-xs">
                                <div><strong>Diverifikasi oleh:</strong> {penerimaan.verifikator.nama}</div>
                                <div><strong>Catatan Verifikasi:</strong> {penerimaan.catatan_verifikasi}</div>
                            </div>
                        )}
                    </CardContent>
                </Card>

                <Card className="h-fit">
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <ShieldCheck className="size-4" /> Keputusan Verifikasi Pemilik
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        {penerimaan.status_verifikasi === 'menunggu' ? (
                            isPemilik ? (
                                <>
                                    <Alert variant="warning" className="mb-4">
                                        <AlertDescription>
                                            Jika <strong>Disetujui</strong>, stok jual bertambah sebesar <strong>Jumlah Baik saja</strong>. Barang rusak tidak masuk stok jual dan dicatat terpisah pada Jejak Perubahan.
                                        </AlertDescription>
                                    </Alert>
                                    <form onSubmit={submit} className="space-y-3">
                                        <div className="space-y-1">
                                            <Label>Keputusan *</Label>
                                            <select
                                                value={data.keputusan}
                                                onChange={(e) => setData('keputusan', e.target.value)}
                                                className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs shadow-xs"
                                            >
                                                <option value="disetujui">Setujui (Tambah Stok = Jumlah Baik Saja)</option>
                                                <option value="ditolak">Tolak Penerimaan (Stok Tidak Berubah)</option>
                                            </select>
                                        </div>
                                        <div className="space-y-1">
                                            <Label>Tindak Lanjut Barang Rusak</Label>
                                            <select
                                                value={data.tindak_lanjut_rusak}
                                                onChange={(e) => setData('tindak_lanjut_rusak', e.target.value)}
                                                className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-xs shadow-xs"
                                            >
                                                <option value="klaim_retur_pemasok">Klaim Retur ke Pemasok</option>
                                                <option value="kerugian">Catat Sebagai Kerugian Toko</option>
                                            </select>
                                        </div>
                                        <div className="space-y-1">
                                            <Label>Catatan / Alasan Verifikasi *</Label>
                                            <Textarea
                                                value={data.catatan_verifikasi}
                                                onChange={(e) => setData('catatan_verifikasi', e.target.value)}
                                                placeholder="Contoh: Setujui 22 botol baik masuk stok; 2 botol penyok diklaim retur ke pemasok."
                                                required
                                                className="text-xs"
                                            />
                                        </div>
                                        <Button type="submit" className="w-full" size="sm" disabled={processing}>
                                            <Check className="size-3.5" /> Simpan Keputusan Verifikasi
                                        </Button>
                                    </form>
                                </>
                            ) : (
                                <p className="text-xs text-muted-foreground">
                                    Menunggu verifikasi dari <strong>Pemilik (Owner)</strong>. Admin Gudang tidak memiliki wewenang menyetujui penambahan stok sendiri.
                                </p>
                            )
                        ) : (
                            <p className="text-xs text-muted-foreground">
                                Penerimaan ini sudah diverifikasi dengan status <strong>{penerimaan.status_verifikasi.toUpperCase()}</strong>.
                            </p>
                        )}

                        <Link href="/penerimaan" className="mt-4 inline-flex items-center gap-1 text-xs font-medium text-muted-foreground hover:text-foreground">
                            <ArrowLeft className="size-3.5" /> Kembali ke Daftar Penerimaan
                        </Link>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
