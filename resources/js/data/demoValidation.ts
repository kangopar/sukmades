import {
    educationOptions,
    occupationOptions,
    regencies,
    sexOptions,
    villages,
    type FieldSource,
} from '@/data/demo';

export type ProfileInput = {
    nik: string;
    fullName: string;
    phone: string;
    education: string;
    occupation: string;
    sex: string;
    age: string;
    address: string;
    rt: string;
    rw: string;
    provinceId: string;
    regencyId: string;
    districtId: string;
    villageId: string;
};

export type FieldErrors = Record<string, string>;

const educationValues = new Set(educationOptions.map((item) => item.value));
const occupationValues = new Set(occupationOptions.map((item) => item.value));
const sexValues = new Set(sexOptions.map((item) => item.value));

function present(value: string): boolean {
    return value.trim() !== '';
}

function validPhone(value: string): boolean {
    const phone = value.replace(/[\s-]/g, '').trim();

    if (!/^(?:\+62|0)\d+$/.test(phone)) {
        return false;
    }

    const digits = phone.replace(/^\+/, '').length;

    return digits >= 8 && digits <= 16;
}

export function emptyProfile(): ProfileInput {
    return {
        nik: '',
        fullName: '',
        phone: '',
        education: '',
        occupation: '',
        sex: '',
        age: '',
        address: '',
        rt: '',
        rw: '',
        provinceId: '',
        regencyId: '',
        districtId: '',
        villageId: '',
    };
}

export function validateProfile(input: ProfileInput): FieldErrors {
    const errors: FieldErrors = {};

    if (!/^\d{16}$/.test(input.nik)) {
        errors.nik = 'NIK harus 16 digit.';
    }

    const name = input.fullName.trim();
    if (name === '' || name.length > 150) {
        errors.fullName = 'Nama wajib diisi, paling panjang 150 karakter.';
    }

    if (
        !educationValues.has(
            input.education as (typeof educationOptions)[number]['value'],
        )
    ) {
        errors.education = 'Pilih pendidikan.';
    }

    if (
        !occupationValues.has(
            input.occupation as (typeof occupationOptions)[number]['value'],
        )
    ) {
        errors.occupation = 'Pilih pekerjaan.';
    }

    if (!sexValues.has(input.sex as (typeof sexOptions)[number]['value'])) {
        errors.sex = 'Pilih jenis kelamin.';
    }

    if (!/^\d+$/.test(input.age)) {
        errors.age = 'Usia harus berupa angka.';
    } else {
        const age = Number(input.age);
        if (age < 1 || age > 120) {
            errors.age = 'Usia harus antara 1 dan 120.';
        }
    }

    if (present(input.phone) && !validPhone(input.phone)) {
        errors.phone = 'Telepon harus diawali 0 atau +62, 8 sampai 16 digit.';
    }

    if (present(input.address) && input.address.trim().length > 255) {
        errors.address = 'Alamat paling panjang 255 karakter.';
    }

    if (present(input.rt) && !/^\d{1,3}$/.test(input.rt)) {
        errors.rt = 'RT berupa 1 sampai 3 digit. Nol di depan tetap ditulis.';
    }

    if (present(input.rw) && !/^\d{1,3}$/.test(input.rw)) {
        errors.rw = 'RW berupa 1 sampai 3 digit. Nol di depan tetap ditulis.';
    }

    if (present(input.regencyId)) {
        const regency = regencies.find((item) => item.id === input.regencyId);
        if (!regency || regency.provinceId !== input.provinceId) {
            errors.regencyId =
                'Kabupaten harus berada di provinsi yang dipilih.';
        }
    }

    if (present(input.districtId) && !present(input.regencyId)) {
        errors.districtId = 'Pilih kabupaten sebelum kecamatan.';
    }

    if (present(input.villageId)) {
        const village = villages.find((item) => item.code === input.villageId);
        if (!village || village.districtCode !== input.districtId) {
            errors.villageId =
                'Desa atau kelurahan harus berada di kecamatan yang dipilih.';
        }
    }

    return errors;
}

export function sourceLabel(source: FieldSource): string {
    if (source === 'database') {
        return 'Basis data demo';
    }

    if (source === 'smartkampung_mock') {
        return 'Mock API, belum terverifikasi sebagai milik Anda';
    }

    return 'Isian manual, belum terverifikasi';
}
