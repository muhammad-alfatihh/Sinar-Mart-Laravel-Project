import React, { useMemo, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { AlertCircle, CreditCard, Lock, Plus, ScanBarcode, Search, ShoppingCart, Trash2, Unlock } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Separator } from '@/components/ui/separator';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatRp } from '@/lib/utils';

export default function PosIndex({ activeShift, barangs }) {
    const { auth } = usePage().props;
    const isPemilik = auth?.user?.is_pemilik;

    const [query, setQuery] = useState('');
    const [cart, setCart] = useState([]);
    const [metodeBayar, setMetodeBayar] = useState('tunai');
    const [nominalBayar, setNominalBayar] = useState('');
    const [noReferensi, setNoReferensi] = useState('');
    const [diskonManual, setDiskonManual] = useState(0);
    const [posError, setPosError] = useState('');
    const [processing, setProcessing] = useState(false);
    const [idempKey] = useState(() => `IDEMP-${Date.now()}-${Math.random().toString(36).slice(2, 10)}`);

    const filteredBarangs = useMemo(() => {
        const q = query.trim().toLowerCase();
        if (!q) return barangs;
        return barangs.filter(
            (b) => b.kode.toLowerCase().includes(q) || b.nama.toLowerCase().includes(q)
        );
    }, [query, barangs]);

    const addToCart = (b) => {
        setPosError('');
        setCart((prev) => {
            const idx = prev.findIndex((i) => i.kode === b.kode);
            if (idx >= 0) {
                if (prev[idx].jumlah + 1 > b.stok) {
                    setPosError(`Jumlah melebihi stok yang tersedia (${b.nama}: stok ${b.stok}).`);
                    return prev;
                }
                const next = [...prev];
                next[idx] = { ...next[idx], jumlah: next[idx].jumlah + 1 };
                return next;
            }
            if (b.stok < 1) {
                setPosError(`Stok ${b.nama} habis (0).`);
                return prev;
            }
            return [...prev, { kode: b.kode, nama: b.nama, harga: b.harga_jual, stok: b.stok, jumlah: 1 }];
        });
    };

    const updateQty = (idx, raw) => {
        const qty = parseInt(raw, 10);
        if (isNaN(qty) || qty < 1) {
            setCart((prev) => prev.filter((_, i) => i !== idx));
            return;
        }
        if (qty > cart[idx].stok) {
            setPosError(`Jumlah melebihi stok yang tersedia (${cart[idx].nama}: stok ${cart[idx].stok}).`);
            return;
        }
        setPosError('');
        setCart((prev) => prev.map((item, i) => (i === idx ? { ...item, jumlah: qty } : item)));
    };

    const removeItem = (idx) => {
        setCart((prev) => prev.filter((_, i) => i !== idx));
    };

    const handleBarcodeEnter = (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const exact = barangs.find((b) => b.kode.toLowerCase() === query.trim().toLowerCase());
        if (exact) {
            addToCart(exact);
            setQuery('');
        }
    };

    const subtotal = cart.reduce((sum, i) => sum + i.harga * i.jumlah, 0);
    const diskonAuto = subtotal > 100000 ? Math.round(subtotal * 0.05) : 0;
    const totalDiskon = Math.min(subtotal, diskonAuto + (isPemilik ? Math.max(0, Number(diskonManual) || 0) : 0));
    const total = subtotal - totalDiskon;
    const kembalian = (Number(nominalBayar) || 0) - total;

    const handleSubmit = (e) => {
        e.preventDefault();
        setPosError('');
        if (cart.length === 0) {
            setPosError('Tambahkan minimal satu barang ke keranjang terlebih dahulu.');
            return;
        }
        if (metodeBayar === 'tunai' && (Number(nominalBayar) || 0) < total) {
            setPosError(`Pembayaran tunai kurang dari total belanja (${formatRp(total)}).`);
            return;
        }
        if (metodeBayar !== 'tunai' && !noReferensi.trim()) {
            setPosError('Nomor referensi / bukti pembayaran wajib diisi untuk QRIS atau Transfer Bank.');
            return;
        }

        setProcessing(true);
        router.post(
            '/pos/transaksi',
            {
                kunci_idempoten: idempKey,
                metode_bayar: metodeBayar,
                nominal_bayar: metodeBayar === 'tunai' ? Number(nominalBayar) : total,
                no_referensi: metodeBayar !== 'tunai' ? noReferensi : null,
                diskon_manual: isPemilik ? Number(diskonManual) || 0 : 0,
                items: cart.map((i) => ({ kode_barang: i.kode, jumlah: i.jumlah })),
            },
            {
                onFinish: () => setProcessing(false),
            }
        );
    };

    if (!activeShift) {
        return (
            <AppLayout header="Kasir / POS Penjualan (P3 & P4)">
                <Head title="POS Penjualan Kasir" />
                <Card className="mx-auto mt-8 max-w-md text-center">
                    <CardContent className="p-8">
                        <div className="mx-auto mb-4 flex size-12 items-center justify-center rounded-full border border-amber-200 bg-amber-50 text-amber-600">
                            <Lock className="size-6" />
                        </div>
                        <h3 className="text-base font-semibold">Shift Belum Dibuka</h3>
                        <p className="mt-1 mb-5 text-xs text-muted-foreground">
                            Anda harus membuka shift kasir dan mengisi modal awal laci terlebih dahulu sebelum memproses transaksi penjualan.
                        </p>
                        <Button asChild>
                            <Link href="/shift">
                                <Unlock className="size-4" /> Buka Shift Sekarang
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </AppLayout>
        );
    }

    return (
        <AppLayout header="Kasir / POS Penjualan (P3 & P4)">
            <Head title="POS Penjualan Kasir" />

            <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
                {/* Katalog & Scan Barcode */}
                <Card className="lg:col-span-7">
                    <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-3">
                        <CardTitle className="flex items-center gap-2">
                            <ScanBarcode className="size-4" /> Scan Barcode / Cari Barang
                        </CardTitle>
                        <Badge variant="success">{activeShift.nama_shift}</Badge>
                    </CardHeader>
                    <CardContent>
                        <div className="mb-4 flex gap-2">
                            <div className="relative flex-1">
                                <Search className="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                                <Input
                                    value={query}
                                    onChange={(e) => setQuery(e.target.value)}
                                    onKeyDown={handleBarcodeEnter}
                                    placeholder="Scan barcode atau ketik kode/nama barang lalu tekan Enter..."
                                    className="pl-9"
                                    autoFocus
                                />
                            </div>
                        </div>

                        <div className="grid max-h-[480px] grid-cols-1 gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2">
                            {filteredBarangs.map((b) => (
                                <button
                                    key={b.id}
                                    type="button"
                                    onClick={() => addToCart(b)}
                                    className="flex cursor-pointer items-center justify-between rounded-lg border border-border p-3.5 text-left transition hover:border-primary hover:bg-accent"
                                >
                                    <div>
                                        <div className="font-mono text-[11px] text-muted-foreground">{b.kode}</div>
                                        <div className="text-sm font-semibold">{b.nama}</div>
                                        <div className="mt-0.5 text-xs text-muted-foreground">
                                            Stok:{' '}
                                            <strong className={b.stok <= b.stok_minimum ? 'text-red-600' : 'text-emerald-700'}>
                                                {b.stok}
                                            </strong>{' '}
                                            {b.satuan}
                                        </div>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-sm font-bold">{formatRp(b.harga_jual)}</div>
                                        <span className="inline-flex items-center gap-0.5 text-[11px] text-muted-foreground">
                                            <Plus className="size-3" /> Keranjang
                                        </span>
                                    </div>
                                </button>
                            ))}
                        </div>
                    </CardContent>
                </Card>

                {/* Keranjang & Pembayaran */}
                <Card className="flex flex-col lg:col-span-5">
                    <CardHeader className="pb-3">
                        <CardTitle className="flex items-center gap-2">
                            <ShoppingCart className="size-4" /> Keranjang Belanja
                        </CardTitle>
                    </CardHeader>
                    <CardContent className="flex flex-1 flex-col">
                        {posError && (
                            <Alert variant="destructive" className="mb-3">
                                <AlertCircle />
                                <AlertDescription>{posError}</AlertDescription>
                            </Alert>
                        )}

                        <div className="flex-1">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Barang</TableHead>
                                        <TableHead className="text-center">Qty</TableHead>
                                        <TableHead className="text-right">Subtotal</TableHead>
                                        <TableHead className="w-8" />
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {cart.length === 0 ? (
                                        <TableRow>
                                            <TableCell colSpan={4} className="p-6 text-center text-muted-foreground">
                                                Keranjang masih kosong.
                                            </TableCell>
                                        </TableRow>
                                    ) : (
                                        cart.map((item, idx) => (
                                            <TableRow key={item.kode}>
                                                <TableCell>
                                                    <div className="font-semibold">{item.nama}</div>
                                                    <div className="font-mono text-[11px] text-muted-foreground">
                                                        {item.kode} &bull; {formatRp(item.harga)}
                                                    </div>
                                                </TableCell>
                                                <TableCell className="text-center">
                                                    <Input
                                                        type="number"
                                                        min="1"
                                                        max={item.stok}
                                                        value={item.jumlah}
                                                        onChange={(e) => updateQty(idx, e.target.value)}
                                                        className="mx-auto h-7 w-14 px-1.5 text-center text-xs"
                                                    />
                                                </TableCell>
                                                <TableCell className="text-right font-semibold">
                                                    {formatRp(item.harga * item.jumlah)}
                                                </TableCell>
                                                <TableCell className="text-right">
                                                    <Button
                                                        type="button"
                                                        variant="ghost"
                                                        size="icon"
                                                        className="size-7 text-muted-foreground hover:text-red-600"
                                                        onClick={() => removeItem(idx)}
                                                    >
                                                        <Trash2 className="size-3.5" />
                                                    </Button>
                                                </TableCell>
                                            </TableRow>
                                        ))
                                    )}
                                </TableBody>
                            </Table>
                        </div>

                        <Separator className="my-4" />

                        <form onSubmit={handleSubmit} className="space-y-3">
                            <div className="space-y-1.5 text-sm">
                                <div className="flex justify-between text-muted-foreground">
                                    <span>Subtotal</span>
                                    <span>{formatRp(subtotal)}</span>
                                </div>
                                <div className="flex justify-between text-emerald-700">
                                    <span>Diskon Otomatis (5% &gt; Rp100.000)</span>
                                    <span>-{formatRp(totalDiskon)}</span>
                                </div>
                                {isPemilik ? (
                                    <div className="flex items-center justify-between gap-2 pt-1 text-xs">
                                        <span>Diskon Manual Pemilik (Rp):</span>
                                        <Input
                                            type="number"
                                            min="0"
                                            value={diskonManual}
                                            onChange={(e) => setDiskonManual(e.target.value)}
                                            className="h-7 w-28 text-right text-xs"
                                        />
                                    </div>
                                ) : (
                                    <div className="text-[11px] text-muted-foreground">
                                        Diskon manual lainnya terkunci (khusus Pemilik — Aturan 3).
                                    </div>
                                )}
                                <Separator className="my-2" />
                                <div className="flex justify-between text-base font-bold">
                                    <span>TOTAL TAGIHAN</span>
                                    <span>{formatRp(total)}</span>
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-3 pt-1">
                                <div className="space-y-1">
                                    <Label>Metode Bayar</Label>
                                    <select
                                        value={metodeBayar}
                                        onChange={(e) => setMetodeBayar(e.target.value)}
                                        className="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                                    >
                                        <option value="tunai">Tunai</option>
                                        <option value="qris">QRIS</option>
                                        <option value="transfer">Transfer Bank</option>
                                    </select>
                                </div>
                                {metodeBayar === 'tunai' ? (
                                    <div className="space-y-1">
                                        <Label>Uang Diterima (Rp)</Label>
                                        <Input
                                            type="number"
                                            min="0"
                                            value={nominalBayar}
                                            onChange={(e) => setNominalBayar(e.target.value)}
                                            placeholder="0"
                                            className="font-semibold"
                                        />
                                    </div>
                                ) : (
                                    <div className="space-y-1">
                                        <Label>No Referensi / Bukti *</Label>
                                        <Input
                                            value={noReferensi}
                                            onChange={(e) => setNoReferensi(e.target.value)}
                                            placeholder="QRIS-20261205-01"
                                        />
                                    </div>
                                )}
                            </div>

                            {metodeBayar === 'tunai' && (
                                <div className="flex justify-between rounded-lg border border-border bg-muted/60 p-3 text-sm font-semibold">
                                    <span className="text-muted-foreground">Kembalian</span>
                                    <span className={kembalian < 0 ? 'text-red-600' : 'text-emerald-700'}>
                                        {kembalian < 0 ? `Kurang ${formatRp(Math.abs(kembalian))}` : formatRp(kembalian)}
                                    </span>
                                </div>
                            )}

                            <Button type="submit" className="w-full" disabled={processing}>
                                <CreditCard className="size-4" />
                                {processing ? 'Memproses...' : 'Proses Pembayaran & Cetak Struk'}
                            </Button>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
