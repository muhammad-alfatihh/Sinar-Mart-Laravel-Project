import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, ShieldX } from 'lucide-react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';

export default function Forbidden({ message }) {
    return (
        <AppLayout header="Akses Ditolak">
            <Head title="Akses Ditolak (403)" />
            <Card className="mx-auto mt-12 max-w-md text-center">
                <CardContent className="p-8">
                    <div className="mx-auto mb-4 flex size-12 items-center justify-center rounded-full border border-red-200 bg-red-50 text-red-600">
                        <ShieldX className="size-6" />
                    </div>
                    <h2 className="mb-1.5 text-lg font-semibold">403 — Akses Ditolak</h2>
                    <p className="mb-6 text-sm text-muted-foreground">
                        {message || 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini'}
                    </p>
                    <Button asChild>
                        <Link href="/">
                            <ArrowLeft className="size-4" /> Kembali ke Dashboard
                        </Link>
                    </Button>
                </CardContent>
            </Card>
        </AppLayout>
    );
}
