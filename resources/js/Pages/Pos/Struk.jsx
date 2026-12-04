import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Plus, Printer } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { formatDateTime } from '@/lib/utils';

export default function Struk({ transaksi }) {
    const fmt = (n) => Number(n || 0).toLocaleString('id-ID');

    return (
        <AppLayout header={`Struk Penjualan — ${transaksi.no_transaksi}`}>
            <Head title={`Struk ${transaksi.no_transaksi}`} />

            <div className="mx-auto max-w-sm">
                <Card>
                    <CardContent className="p-6 font-mono text-xs">
                        <div className="text-center text-sm font-bold">TOKO SINAR MART</div>
                        <div className="text-center text-[11px] text-muted-foreground">Jl. Mawar No. 12, Kota Contoh</div>
                        <div className="my-3 border-t border-dashed border-zinc-300" />

                        <div className="space-y-0.5">
                            <div>No   : {transaksi.no_transaksi}</div>
                            <div>Tgl  : {formatDateTime(transaksi.waktu)}</div>
                            <div>Kasir: {transaksi.kasir?.nama}</div>
                            {transaksi.no_referensi && <div>Ref  : {transaksi.no_referensi}</div>}
                        </div>

                        <div className="my-3 border-t border-dashed border-zinc-300" />

                        <div className="space-y-1.5">
                            {transaksi.details?.map((d) => (
                                <div key={d.id} className="flex justify-between">
                                    <div>
                                        <div>{d.nama_barang}</div>
                                        <div className="text-[11px] text-muted-foreground">
                                            {d.jumlah} x {fmt(d.harga_satuan)}
                                        </div>
                                    </div>
                                    <div className="font-semibold">{fmt(d.jumlah * d.harga_satuan)}</div>
                                </div>
                            ))}
                        </div>

                        <div className="my-3 border-t border-dashed border-zinc-300" />

                        <div className="space-y-1">
                            <div className="flex justify-between">
                                <span>Subtotal</span>
                                <span>{fmt(transaksi.subtotal)}</span>
                            </div>
                            {transaksi.diskon > 0 && (
                                <div className="flex justify-between text-emerald-700">
                                    <span>Diskon {transaksi.subtotal > 100000 ? '5%' : ''}</span>
                                    <span>-{fmt(transaksi.diskon)}</span>
                                </div>
                            )}
                            <div className="flex justify-between pt-1 text-sm font-bold">
                                <span>TOTAL</span>
                                <span>{fmt(transaksi.total)}</span>
                            </div>
                            <div className="flex justify-between">
                                <span>{transaksi.metode_bayar?.toUpperCase()}</span>
                                <span>{fmt(transaksi.nominal_bayar)}</span>
                            </div>
                            {transaksi.metode_bayar === 'tunai' && (
                                <div className="flex justify-between">
                                    <span>Kembali</span>
                                    <span>{fmt(transaksi.kembalian)}</span>
                                </div>
                            )}
                        </div>

                        <div className="my-3 border-t border-dashed border-zinc-300" />
                        <div className="text-center text-[11px] text-muted-foreground">Terima kasih, selamat belanja</div>
                    </CardContent>
                </Card>

                <div className="mt-4 flex justify-center gap-2.5 no-print">
                    <Button size="sm" onClick={() => window.print()}>
                        <Printer className="size-3.5" /> Cetak Struk
                    </Button>
                    <Button asChild variant="outline" size="sm">
                        <Link href="/pos">
                            <Plus className="size-3.5" /> Transaksi Baru
                        </Link>
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}
