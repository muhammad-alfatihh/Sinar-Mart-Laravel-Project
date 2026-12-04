import React, { useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import {
    AlertCircle,
    AlertTriangle,
    BarChart3,
    Calendar,
    CheckCircle2,
    ClipboardList,
    Clock,
    History,
    Info,
    LayoutDashboard,
    LogOut,
    Menu,
    Monitor,
    Package,
    RotateCcw,
    ShieldAlert,
    ShoppingCart,
    Store,
    TrendingUp,
    Truck,
    Warehouse,
    X,
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Separator } from '@/components/ui/separator';
import { cn } from '@/lib/utils';

export default function AppLayout({ header, children }) {
    const { auth, flash, errors, today_label } = usePage().props;
    const { url } = usePage();
    const user = auth?.user;
    const [sidebarOpen, setSidebarOpen] = useState(false);

    const isActive = (prefix) => url === prefix || url.startsWith(prefix + '/') || url.startsWith(prefix + '?');

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/logout');
    };

    const errorList = Object.values(errors || {});

    const NavItem = ({ href, icon: Icon, label, active }) => (
        <Link
            href={href}
            onClick={() => setSidebarOpen(false)}
            className={cn(
                'flex items-center gap-2.5 rounded-md px-2.5 py-2 text-[13px] font-medium transition-colors',
                active
                    ? 'bg-primary text-primary-foreground'
                    : 'text-muted-foreground hover:bg-accent hover:text-accent-foreground'
            )}
        >
            <Icon className="size-4 shrink-0" />
            <span>{label}</span>
        </Link>
    );

    return (
        <div className="flex min-h-screen bg-zinc-50/70">
            {sidebarOpen && (
                <div
                    onClick={() => setSidebarOpen(false)}
                    className="fixed inset-0 z-30 bg-zinc-950/50 backdrop-blur-[1px] lg:hidden no-print"
                />
            )}

            <aside
                className={cn(
                    'fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-border bg-background transition-transform duration-200 lg:static lg:translate-x-0 no-print',
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                )}
            >
                <div className="flex h-14 items-center justify-between border-b border-border px-4">
                    <div className="flex items-center gap-2.5">
                        <div className="flex size-7 items-center justify-center rounded-md bg-primary text-primary-foreground">
                            <Store className="size-4" />
                        </div>
                        <div className="leading-tight">
                            <div className="text-sm font-semibold tracking-tight">Sinar Mart</div>
                            <div className="text-[11px] text-muted-foreground">POS & Inventaris</div>
                        </div>
                    </div>
                    <Button
                        variant="ghost"
                        size="icon"
                        className="lg:hidden size-8"
                        onClick={() => setSidebarOpen(false)}
                    >
                        <X className="size-4" />
                    </Button>
                </div>

                <nav className="flex-1 space-y-1 overflow-y-auto p-3">
                    <div className="px-2.5 pt-2 pb-1 text-[11px] font-medium text-muted-foreground">
                        Ringkasan
                    </div>
                    {user?.is_pemilik && (
                        <NavItem
                            href="/dashboard"
                            icon={LayoutDashboard}
                            label="Dashboard Pemilik"
                            active={url === '/dashboard'}
                        />
                    )}
                    {user?.is_admin_gudang && (
                        <NavItem
                            href="/gudang/dashboard"
                            icon={Warehouse}
                            label="Dashboard Gudang"
                            active={url === '/gudang/dashboard'}
                        />
                    )}
                    {user?.is_kasir && (
                        <NavItem
                            href="/kasir/dashboard"
                            icon={Monitor}
                            label="Dashboard Kasir"
                            active={url === '/kasir/dashboard'}
                        />
                    )}
                    {user?.is_pemasok && (
                        <NavItem
                            href="/pemasok/dashboard"
                            icon={Truck}
                            label="Portal Pemasok"
                            active={isActive('/pemasok')}
                        />
                    )}

                    {(user?.is_admin_gudang || user?.is_pemilik) && (
                        <>
                            <div className="px-2.5 pt-4 pb-1 text-[11px] font-medium text-muted-foreground">
                                Gudang & Inventaris
                            </div>
                            <NavItem
                                href="/barang"
                                icon={Package}
                                label="Master Barang & Harga"
                                active={url === '/barang' || (isActive('/barang') && !isActive('/barang/stok-menipis'))}
                            />
                            <NavItem
                                href="/barang/stok-menipis"
                                icon={AlertTriangle}
                                label="Peringatan Stok Menipis"
                                active={isActive('/barang/stok-menipis')}
                            />
                            <NavItem
                                href="/po"
                                icon={ClipboardList}
                                label="Purchase Order (PO)"
                                active={isActive('/po')}
                            />
                            <NavItem
                                href="/penerimaan"
                                icon={Truck}
                                label="Penerimaan & Utang"
                                active={isActive('/penerimaan')}
                            />
                        </>
                    )}

                    {(user?.is_kasir || user?.is_pemilik) && (
                        <>
                            <div className="px-2.5 pt-4 pb-1 text-[11px] font-medium text-muted-foreground">
                                Kasir & Transaksi
                            </div>
                            <NavItem
                                href="/pos"
                                icon={ShoppingCart}
                                label="Kasir / POS Penjualan"
                                active={isActive('/pos')}
                            />
                            <NavItem
                                href="/shift"
                                icon={Clock}
                                label="Shift & Tutup Kasir"
                                active={isActive('/shift')}
                            />
                            <NavItem
                                href="/retur"
                                icon={RotateCcw}
                                label="Retur Pelanggan"
                                active={isActive('/retur')}
                            />
                        </>
                    )}

                    {user?.is_pemilik && (
                        <>
                            <div className="px-2.5 pt-4 pb-1 text-[11px] font-medium text-muted-foreground">
                                Pemilik & Laporan
                            </div>
                            <NavItem
                                href="/transaksi"
                                icon={ShieldAlert}
                                label="Status & Cek Duplikat"
                                active={url === '/transaksi' || url.startsWith('/transaksi?')}
                            />
                            <NavItem
                                href="/laporan/penjualan"
                                icon={BarChart3}
                                label="Laporan Penjualan"
                                active={isActive('/laporan/penjualan')}
                            />
                            <NavItem
                                href="/laporan/laba-kotor"
                                icon={TrendingUp}
                                label="Laba Kotor & Stok"
                                active={isActive('/laporan/laba-kotor')}
                            />
                            <NavItem
                                href="/laporan/jejak-perubahan"
                                icon={History}
                                label="Jejak Perubahan"
                                active={isActive('/laporan/jejak-perubahan')}
                            />
                        </>
                    )}
                </nav>

                {user && (
                    <div className="border-t border-border bg-muted/40 p-3">
                        <div className="mb-3 flex items-center gap-2.5 px-1">
                            <div className="flex size-8 shrink-0 items-center justify-center rounded-full bg-zinc-200 text-xs font-semibold text-zinc-700">
                                {user.nama?.slice(0, 2).toUpperCase()}
                            </div>
                            <div className="min-w-0">
                                <div className="truncate text-xs font-semibold">{user.nama}</div>
                                <div className="truncate text-[11px] text-muted-foreground">{user.label_peran}</div>
                            </div>
                        </div>
                        <Button
                            variant="outline"
                            size="sm"
                            onClick={handleLogout}
                            className="w-full text-xs hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        >
                            <LogOut className="size-3.5" /> Keluar
                        </Button>
                    </div>
                )}
            </aside>

            <div className="flex min-w-0 flex-1 flex-col">
                <header className="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-border bg-background/95 px-4 backdrop-blur lg:px-6 no-print">
                    <div className="flex items-center gap-3">
                        <Button
                            variant="outline"
                            size="icon"
                            className="size-8 lg:hidden"
                            onClick={() => setSidebarOpen(true)}
                        >
                            <Menu className="size-4" />
                        </Button>
                        <h1 className="text-sm font-semibold tracking-tight lg:text-base">
                            {header || 'Toko Sinar Mart'}
                        </h1>
                    </div>
                    <div className="flex items-center gap-2 text-xs text-muted-foreground">
                        <Calendar className="hidden size-3.5 sm:inline" />
                        <span className="hidden sm:inline">{today_label}</span>
                        {user && <Badge variant="outline">{user.label_peran}</Badge>}
                    </div>
                </header>

                <main className="mx-auto w-full max-w-[1440px] flex-1 p-4 lg:p-6 print-full">
                    {flash?.success && (
                        <Alert variant="success" className="mb-4 no-print">
                            <CheckCircle2 />
                            <AlertDescription>{flash.success}</AlertDescription>
                        </Alert>
                    )}

                    {flash?.info && (
                        <Alert className="mb-4 no-print">
                            <Info />
                            <AlertDescription>{flash.info}</AlertDescription>
                        </Alert>
                    )}

                    {errorList.length > 0 && (
                        <Alert variant="destructive" className="mb-4 no-print">
                            <AlertCircle />
                            <div>
                                <AlertTitle>Terjadi kesalahan validasi</AlertTitle>
                                <AlertDescription>
                                    <ul className="list-disc list-inside space-y-0.5">
                                        {errorList.map((err, i) => (
                                            <li key={i}>{err}</li>
                                        ))}
                                    </ul>
                                </AlertDescription>
                            </div>
                        </Alert>
                    )}

                    {children}
                </main>
            </div>
        </div>
    );
}
