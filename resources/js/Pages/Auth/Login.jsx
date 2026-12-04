import React from 'react';
import { Head, useForm, usePage } from '@inertiajs/react';
import { AlertCircle, CheckCircle2, LogIn, Store } from 'lucide-react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Separator } from '@/components/ui/separator';

export default function Login() {
    const { flash } = usePage().props;
    const { data, setData, post, processing, errors } = useForm({
        username: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();
        post('/login');
    };

    const fillLogin = (username) => {
        setData({ username, password: 'password123', remember: false });
    };

    return (
        <div className="flex min-h-screen flex-col items-center justify-center bg-zinc-50 p-4">
            <Head title="Masuk" />
            <div className="w-full max-w-[400px]">
                <div className="mb-6 flex flex-col items-center text-center">
                    <div className="mb-3 flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-sm">
                        <Store className="size-5" />
                    </div>
                    <h1 className="text-xl font-semibold tracking-tight">Toko Sinar Mart</h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Sistem Manajemen Inventaris, Kasir & Pelaporan
                    </p>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle className="text-base">Masuk ke akun Anda</CardTitle>
                        <CardDescription>
                            Masukkan username dan password sesuai hak akses Anda.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {flash?.success && (
                            <Alert variant="success" className="mb-4">
                                <CheckCircle2 />
                                <AlertDescription>{flash.success}</AlertDescription>
                            </Alert>
                        )}

                        {Object.keys(errors).length > 0 && (
                            <Alert variant="destructive" className="mb-4">
                                <AlertCircle />
                                <AlertDescription>
                                    {Object.values(errors).map((err, idx) => (
                                        <div key={idx}>{err}</div>
                                    ))}
                                </AlertDescription>
                            </Alert>
                        )}

                        <form onSubmit={submit} className="space-y-4">
                            <div className="space-y-1.5">
                                <Label htmlFor="username">Username</Label>
                                <Input
                                    id="username"
                                    value={data.username}
                                    onChange={(e) => setData('username', e.target.value)}
                                    placeholder="owner / gudang1 / kasir1 / pemasok1"
                                    required
                                    autoFocus
                                />
                            </div>

                            <div className="space-y-1.5">
                                <Label htmlFor="password">Password</Label>
                                <Input
                                    id="password"
                                    type="password"
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    placeholder="Masukkan password"
                                    required
                                />
                            </div>

                            <label className="inline-flex items-center gap-2 text-xs text-muted-foreground cursor-pointer">
                                <input
                                    type="checkbox"
                                    checked={data.remember}
                                    onChange={(e) => setData('remember', e.target.checked)}
                                    className="rounded border-input"
                                />
                                Ingat sesi masuk
                            </label>

                            <Button type="submit" className="w-full" disabled={processing}>
                                <LogIn className="size-4" />
                                {processing ? 'Memproses...' : 'Masuk'}
                            </Button>
                        </form>

                        <Separator className="my-5" />

                        <div className="mb-2.5 flex items-center justify-between">
                            <span className="text-[11px] font-medium text-muted-foreground">Akun Uji Cepat</span>
                            <code className="rounded border border-border bg-muted px-1.5 py-0.5 text-[11px]">
                                password123
                            </code>
                        </div>
                        <div className="grid grid-cols-2 gap-2">
                            {[
                                { label: 'Pemilik', user: 'owner' },
                                { label: 'Admin Gudang', user: 'gudang1' },
                                { label: 'Kasir', user: 'kasir1' },
                                { label: 'Pemasok', user: 'pemasok1' },
                            ].map((acc) => (
                                <button
                                    key={acc.user}
                                    type="button"
                                    onClick={() => fillLogin(acc.user)}
                                    className="rounded-md border border-border p-2 text-left transition hover:border-primary hover:bg-accent cursor-pointer"
                                >
                                    <div className="text-xs font-semibold">{acc.label}</div>
                                    <div className="font-mono text-[11px] text-muted-foreground">{acc.user}</div>
                                </button>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
