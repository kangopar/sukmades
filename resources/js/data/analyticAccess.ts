const scoreDemoRoles = ['kabupaten', 'kecamatan', 'pimpinan', 'auditor'] as const;

/**
 * Batas tampilan demo, bukan pemberian izin reports.view di server.
 * Admin Desa dan Reviewer tidak menerima seri skor, termasuk sebagai prop tersembunyi.
 */
export function demoMayViewScores(roleId: string): boolean {
    return (scoreDemoRoles as readonly string[]).includes(roleId);
}
