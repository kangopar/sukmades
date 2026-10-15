<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DemoTerritoryOptionsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $level = $request->string('level')->toString();
        $parent = $request->string('parent')->toString();
        $query = mb_strtolower($request->string('q')->toString());
        $limit = min(8, max(1, $request->integer('limit', 8)));
        $cursor = max(0, $request->integer('cursor', 0));

        if ($query === 'gagal') {
            return response()->json(['message' => 'Contoh pencarian gagal.'], 503);
        }

        $rows = $level === 'desa' ? $this->villages($parent) : $this->districts();

        if ($query !== '') {
            $rows = array_values(array_filter(
                $rows,
                fn (array $row): bool => str_contains(mb_strtolower($row['label']), $query),
            ));
        }

        $page = array_slice($rows, $cursor, $limit);
        $next = $cursor + $limit < count($rows) ? (string) ($cursor + $limit) : null;

        return response()->json([
            'data' => $page,
            'next_cursor' => $next,
            'limit' => $limit,
        ]);
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function districts(): array
    {
        return [
            ['id' => 'DEMO-KEC-SUMBEREJO', 'label' => 'Kecamatan Sumberejo'],
            ['id' => 'DEMO-KEC-KARANGANYAR', 'label' => 'Kecamatan Karanganyar'],
            ['id' => 'DEMO-KEC-WATUAGUNG', 'label' => 'Kecamatan Watuagung'],
        ];
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    private function villages(string $parent): array
    {
        $rows = [
            ['id' => 'DEMO-DES-MULYOSARI', 'label' => 'Mulyosari (desa)', 'parent' => 'DEMO-KEC-SUMBEREJO'],
            ['id' => 'DEMO-DES-SUKAMAJU', 'label' => 'Sukamaju (desa)', 'parent' => 'DEMO-KEC-SUMBEREJO'],
            ['id' => 'DEMO-KEL-KRAJAN', 'label' => 'Krajan (kelurahan)', 'parent' => 'DEMO-KEC-SUMBEREJO'],
            ['id' => 'DEMO-DES-TEGALREJO', 'label' => 'Tegalrejo (desa)', 'parent' => 'DEMO-KEC-KARANGANYAR'],
            ['id' => 'DEMO-DES-BANJARARUM', 'label' => 'Banjararum (desa)', 'parent' => 'DEMO-KEC-KARANGANYAR'],
            ['id' => 'DEMO-KEL-KALIPURO', 'label' => 'Kalipuro (kelurahan)', 'parent' => 'DEMO-KEC-KARANGANYAR'],
            ['id' => 'DEMO-DES-SUMBERAGUNG', 'label' => 'Sumberagung (desa)', 'parent' => 'DEMO-KEC-WATUAGUNG'],
            ['id' => 'DEMO-DES-RINGINAGUNG', 'label' => 'Ringinagung (desa)', 'parent' => 'DEMO-KEC-WATUAGUNG'],
            ['id' => 'DEMO-DES-GUMUKMAS', 'label' => 'Gumukmas (desa)', 'parent' => 'DEMO-KEC-WATUAGUNG'],
        ];

        return array_values(array_map(
            fn (array $row): array => ['id' => $row['id'], 'label' => $row['label']],
            array_filter($rows, fn (array $row): bool => $row['parent'] === $parent),
        ));
    }
}
