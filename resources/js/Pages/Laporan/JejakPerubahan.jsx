import React from 'react';
import { Head } from '@inertiajs/react';
import AppLayout from '@/Layouts/AppLayout';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { formatDateTime } from '@/lib/utils';

export default function JejakPerubahan({ logs }) {
    return (
        <AppLayout header="Jejak Perubahan Sistem (Audit Trail)">
            <Head title="Jejak Perubahan (Audit Trail)" />
            <Card>
                <CardHeader>
                    <CardTitle>Riwayat Audit Sistem</CardTitle>
                    <CardDescription>
                        Mencatat seluruh perubahan penting: verifikasi penerimaan, persetujuan retur, penandaan duplikat, perubahan harga/status barang, dan tutup shift.
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Waktu</TableHead>
                                <TableHead>Pengguna</TableHead>
                                <TableHead>Tabel & Aksi</TableHead>
                                <TableHead>Nilai Lama</TableHead>
                                <TableHead>Nilai Baru</TableHead>
                                <TableHead>Alasan</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {logs.length === 0 ? (
                                <TableRow>
                                    <TableCell colSpan={6} className="p-6 text-center text-muted-foreground">
                                        Belum ada catatan jejak perubahan.
                                    </TableCell>
                                </TableRow>
                            ) : (
                                logs.map((log) => (
                                    <TableRow key={log.id}>
                                        <TableCell className="whitespace-nowrap text-muted-foreground">
                                            {formatDateTime(log.waktu)}
                                        </TableCell>
                                        <TableCell className="font-medium">{log.pengguna?.nama || 'Sistem'}</TableCell>
                                        <TableCell>
                                            <Badge variant="outline" className="font-mono text-[10px]">
                                                {log.tabel}
                                            </Badge>
                                            <div className="mt-1 font-semibold">{log.aksi}</div>
                                        </TableCell>
                                        <TableCell className="max-w-[200px] break-all font-mono text-[10px] text-muted-foreground">
                                            {log.nilai_lama || '-'}
                                        </TableCell>
                                        <TableCell className="max-w-[200px] break-all font-mono text-[10px]">
                                            {log.nilai_baru || '-'}
                                        </TableCell>
                                        <TableCell className="max-w-xs">{log.alasan || '-'}</TableCell>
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
