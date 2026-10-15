import type { FormOption } from '@/components/form/types';

export const educationOptions: FormOption[] = [
    { id: 'tidak_sekolah', label: 'Tidak sekolah' },
    { id: 'sd', label: 'SD' },
    { id: 'smp', label: 'SMP' },
    { id: 'sma', label: 'SMA' },
    { id: 'diploma', label: 'Diploma' },
    { id: 'sarjana', label: 'Sarjana' },
    { id: 'pascasarjana', label: 'Pascasarjana' },
];

export const occupationOptions: FormOption[] = [
    { id: 'pns', label: 'PNS', group: 'Katalog aplikasi' },
    { id: 'tni_polri', label: 'TNI/Polri', group: 'Katalog aplikasi' },
    { id: 'swasta', label: 'Swasta', group: 'Katalog aplikasi' },
    { id: 'wiraswasta', label: 'Wiraswasta', group: 'Katalog aplikasi' },
    { id: 'pelajar_mahasiswa', label: 'Pelajar/Mahasiswa', group: 'Katalog aplikasi' },
    { id: 'tidak_bekerja', label: 'Tidak bekerja', group: 'Katalog aplikasi' },
    { id: 'lainnya', label: 'Lainnya', group: 'Katalog aplikasi' },
];

export const sexOptions: FormOption[] = [
    { id: 'laki-laki', label: 'Laki-laki' },
    { id: 'perempuan', label: 'Perempuan' },
];

export const serviceOptions: FormOption[] = [
    { id: 'surat', label: 'Surat keterangan', group: 'Layanan demo' },
    { id: 'domisili', label: 'Keterangan domisili', group: 'Layanan demo' },
    { id: 'internal', label: 'Catatan internal', group: 'Admin', disabled: true },
];

export const channelOptions: FormOption[] = [
    { id: 'email', label: 'Email' },
    { id: 'panel', label: 'Panel' },
    { id: 'arsip', label: 'Arsip', disabled: true },
];

export const keywordOptions: FormOption[] = [
    { id: 'loket', label: 'Loket' },
    { id: 'kios', label: 'Kios' },
    { id: 'meja', label: 'Meja dokumen' },
];
