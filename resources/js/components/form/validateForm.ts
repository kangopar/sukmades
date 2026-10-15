import type { DemoFormModel } from '@/components/form/types';

const PHONE = /^(?:\+62|0)\d+$/;

export function validateForm(model: DemoFormModel): Record<string, string> {
    const errors: Record<string, string> = {};

    if (model.nik !== '' && !/^\d{16}$/.test(model.nik)) {
        errors.nik = 'NIK harus 16 digit dan tetap string, bukan angka.';
    }

    const name = model.fullName.trim();

    if (name === '') {
        errors.fullName = 'Nama lengkap wajib diisi.';
    } else if (name.length > 150) {
        errors.fullName = 'Nama paling panjang 150 karakter.';
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(model.email.trim())) {
        errors.email = 'Isi email yang valid.';
    }

    if (model.password !== '' && model.password.length < 8) {
        errors.password = 'Kata sandi contoh minimal 8 karakter.';
    }

    if (model.phone !== '') {
        const phone = model.phone.replace(/[\s-]/g, '');
        const digits = phone.replace('+', '').length;

        if (!PHONE.test(phone) || digits < 8 || digits > 16) {
            errors.phone = 'Telepon string, format 0… atau +62…, bukan integer.';
        }
    }

    if (!model.education) {
        errors.education = 'Pendidikan wajib dipilih.';
    }

    if (!model.sex) {
        errors.sex = 'Jenis kelamin wajib dipilih.';
    }

    if (model.age === null || model.age < 1 || model.age > 120) {
        errors.age = 'Usia wajib, rentang 1–120.';
    }

    if (model.visitDate === '2026-10-17') {
        errors.visitDate = 'Tanggal 17 Oktober 2026 dinonaktifkan pada contoh ini.';
    }

    if (
        model.rangeStart !== '' &&
        model.rangeEnd !== '' &&
        model.rangeEnd < model.rangeStart
    ) {
        errors.rangeEnd = 'Tanggal akhir tidak boleh sebelum tanggal awal.';
    }

    if (model.villageId && !model.districtId) {
        errors.villageId = 'Pilih kecamatan sebelum desa atau kelurahan.';
    }

    if (model.address.length > 255) {
        errors.address = 'Alamat paling panjang 255 karakter.';
    }

    if (model.rt !== '' && !/^\d{1,3}$/.test(model.rt)) {
        errors.rt = 'RT string numerik 1–3 karakter.';
    }

    if (model.rw !== '' && !/^\d{1,3}$/.test(model.rw)) {
        errors.rw = 'RW string numerik 1–3 karakter.';
    }

    if (model.maskedDate !== '' && !/^\d{8}$/.test(model.maskedDate)) {
        errors.maskedDate = 'Tanggal bertopeng memakai 8 digit.';
    }

    if (model.url !== '' && !/^https?:\/\//i.test(model.url)) {
        errors.url = 'URL harus diawali http:// atau https://.';
    }

    if (/javascript\s*:/i.test(model.contentHtml)) {
        errors.contentHtml = 'Tautan javascript tidak diizinkan.';
    }

    return errors;
}

export function maskedNik(nik: string): string {
    if (!/^\d{16}$/.test(nik)) {
        return 'kosong atau belum 16 digit';
    }

    return `string 16 digit, akhir ${nik.slice(-4)}`;
}
