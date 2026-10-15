import { districts, services, villages } from '@/data/demo';

export type ServiceIndexRow = {
    id: string;
    name: string;
    districtCode: string;
    districtName: string;
    villageName: string;
    active: boolean;
    updatedAt: string;
    bulkFails: boolean;
};

export function createServiceRows(): ServiceIndexRow[] {
    const rows: ServiceIndexRow[] = [];
    let number = 1;

    for (const village of villages) {
        const district = districts.find(
            (item) => item.code === village.districtCode,
        );

        if (!district) {
            continue;
        }

        for (const service of services) {
            const id = `DEMO-IDX-${String(number).padStart(2, '0')}`;
            const tied = number <= 2;

            rows.push({
                id,
                name: tied ? 'Surat keterangan usaha' : service.name,
                districtCode: district.code,
                districtName: district.name,
                villageName: village.name,
                active: number % 4 !== 0,
                updatedAt: tied
                    ? '2026-09-15T03:30:00.000Z'
                    : new Date(Date.UTC(2026, 9, (number % 27) + 1, number % 8, 15)).toISOString(),
                bulkFails: id === 'DEMO-IDX-07',
            });
            number += 1;
        }
    }

    return rows;
}
