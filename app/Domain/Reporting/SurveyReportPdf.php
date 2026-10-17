<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\Service;
use App\Models\SurveyConfiguration;
use App\Models\Territory;
use Dompdf\Dompdf;
use Dompdf\FontMetrics;
use Dompdf\Options;
use Illuminate\Support\Facades\View;

/**
 * Poster laporan satu keluarga, dengan komposisi responden dan tabel unsur.
 */
final class SurveyReportPdf
{
    /** @var list<string> */
    private array $palette = ['#7c3aed', '#f97316', '#22c55e', '#eab308', '#3b82f6', '#ec4899', '#14b8a6', '#64748b'];

    public function __construct(
        private readonly IndicatorRows $rows,
        private readonly SurveyReportCaption $captions,
    ) {}

    /**
     * @param  array<string, array<string, mixed>>  $reports
     * @param  array<string, mixed>  $demographics
     * @param  list<array<string, mixed>>  $places
     * @param  array{headers: list<string>, rows: list<array<string, mixed>>, footer?: list<array<string, mixed>>}  $respondents
     */
    public function render(ReportScope $scope, array $reports, string $family, array $demographics, array $places, string $placeTitle, array $respondents, string $home = 'kabupaten'): string
    {
        $report = $reports[$family] ?? [];
        $indexName = $family === 'spak' ? 'IPAK' : 'IPKP';
        $elements = $this->elements($report);
        $age = $this->colored($demographics['age'] ?? []);
        $html = View::make('reports.survey-pdf', [
            'caption' => $this->captions->lines($scope),
            'banner' => $this->banner($scope, $family, $home),
            'family' => strtoupper($family),
            'index_name' => $indexName,
            'index_value' => $this->comma($report['simulation']['conversion'] ?? null),
            'predikat' => $this->predikat($report['simulation']['conversion'] ?? null),
            'logo' => $this->logo(),
            'pengiriman' => number_format((int) ($reports['skm']['deduped_submissions'] ?? 0), 0, ',', '.'),
            'unik' => number_format((int) ($report['unique_respondents'] ?? 0), 0, ',', '.'),
            'elements' => $elements,
            'sex' => $this->sexCards($demographics['sex'] ?? []),
            'occupation' => $occupation = $this->colored($demographics['occupation'] ?? []),
            'education' => $education = $this->colored($demographics['education'] ?? []),
            'education_chart' => $this->donut($education),
            'age' => $age,
            'age_chart' => $this->line($age),
            'occupation_chart' => $this->bars($occupation),
            'places' => $places,
            'place_title' => $placeTitle,
            'respondents' => $respondents,
            'conclusion' => $this->conclusion($scope, $report, $indexName),
        ])->render();

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        $document = new Dompdf($options);
        $document->loadHtml($html);
        $document->setPaper('A4');
        $document->render();
        $this->drawRespondents($document, $respondents);

        return $document->output();
    }

    /**
     * @param  array<string, mixed>  $report
     * @return list<array<string, string>>
     */
    private function elements(array $report): array
    {
        $rows = [];

        foreach ($this->rows->fromReport($report) as $index => $row) {
            $rows[] = [
                'code' => 'U'.($index + 1),
                'label' => $row['label'],
                'nrr' => $row['nrr'] === null ? 'tidak tersedia' : number_format((float) $row['nrr'], 2, ',', '.'),
                'indeks' => $row['nrr'] === null ? 'tidak tersedia' : number_format(((float) $row['nrr']) * 25, 2, ',', '.'),
            ];
        }

        return $rows;
    }

    /**
     * @param  list<array<string, mixed>>  $slices
     * @return list<array{name: string, percent: string, color: string}>
     */
    private function sexCards(array $slices): array
    {
        $wanted = [
            'Laki-laki' => '#3b82f6',
            'Perempuan' => '#ec4899',
        ];
        $cards = [];

        foreach ($wanted as $name => $color) {
            $percent = 0.0;

            foreach ($slices as $slice) {
                if (($slice['name'] ?? '') === $name) {
                    $percent = (float) ($slice['percent'] ?? 0);
                }
            }

            $cards[] = [
                'name' => $name,
                'percent' => number_format($percent, 0, ',', '.').'%',
                'color' => $color,
                'gauge' => $this->gauge($percent, $color),
            ];
        }

        return $cards;
    }

    /**
     * @param  list<array<string, mixed>>  $slices
     * @return list<array{name: string, value: string, percent: string, width: string, color: string}>
     */
    private function colored(array $slices): array
    {
        $rows = [];

        foreach (array_values($slices) as $index => $slice) {
            $percent = (float) ($slice['percent'] ?? 0);
            $rows[] = [
                'name' => (string) ($slice['name'] ?? ''),
                'value' => number_format((int) ($slice['value'] ?? 0), 0, ',', '.'),
                'percent' => number_format($percent, 1, ',', '.').'%',
                'width' => number_format(max(0, min(100, $percent)), 2, '.', ''),
                'color' => $this->palette[$index % count($this->palette)],
            ];
        }

        return $rows;
    }

    /**
     * @return array{title: string, lines: list<string>, year_line: string, period: string, year: string}
     */
    private function banner(ReportScope $scope, string $family = 'spkp', string $home = 'kabupaten'): array
    {
        $year = substr((string) ($scope->from ?? $scope->to ?? now()->timezone('Asia/Jakarta')->format('Y-m-d')), 0, 4);
        $quarter = match (true) {
            $scope->from !== null && str_ends_with($scope->from, '-01-01') && $scope->to !== null && str_ends_with($scope->to, '-03-31') => 'Tribulan Pertama',
            $scope->from !== null && str_ends_with($scope->from, '-04-01') && $scope->to !== null && str_ends_with($scope->to, '-06-30') => 'Tribulan Kedua',
            $scope->from !== null && str_ends_with($scope->from, '-07-01') && $scope->to !== null && str_ends_with($scope->to, '-09-30') => 'Tribulan Ketiga',
            $scope->from !== null && str_ends_with($scope->from, '-10-01') && $scope->to !== null && str_ends_with($scope->to, '-12-31') => 'Tribulan Keempat',
            default => null,
        };

        return [
            'title' => $family === 'spak' ? 'Indeks Persepsi Anti Korupsi' : 'Indeks Persepsi Kualitas Pelayanan',
            'lines' => $this->locationLines($scope, $home),
            'year_line' => $quarter === null ? 'Tahun '.$year : 'Tahun '.$year.' - '.$quarter,
            'period' => $quarter ?? 'Tahun '.$year,
            'year' => $year,
        ];
    }

    /**
     * @return list<string>
     */
    private function locationLines(ReportScope $scope, string $home): array
    {
        $lines = ['Kabupaten Banyuwangi'];
        $unitId = $scope->unitId;
        $serviceId = $scope->serviceId;

        if ($unitId === null && $scope->configurationId !== null) {
            $territoryId = SurveyConfiguration::query()->whereKey($scope->configurationId)->value('territory_id');
            $unitId = $territoryId === null ? null : (int) $territoryId;
        }

        if ($unitId === null && $home === 'desa') {
            $units = Territory::query()->whereIn('id', $scope->territoryIds === [] ? [0] : $scope->territoryIds)->whereIn('kind', ['desa', 'kelurahan'])->pluck('id');
            $unitId = $units->count() === 1 ? (int) $units->first() : null;
        }

        $districtId = $scope->districtId;

        if ($districtId === null && $unitId !== null) {
            $parent = Territory::query()->whereKey($unitId)->value('parent_id');
            $districtId = $parent === null ? null : (int) $parent;
        }

        if ($districtId === null && $home === 'kecamatan') {
            $parents = Territory::query()
                ->whereIn('id', $scope->territoryIds === [] ? [0] : $scope->territoryIds)
                ->whereIn('kind', ['desa', 'kelurahan'])
                ->pluck('parent_id')
                ->unique()
                ->filter();
            $districtId = $parents->count() === 1 ? (int) $parents->first() : null;
        }

        $place = [];

        if ($districtId !== null) {
            $place[] = $this->placeLabel($districtId, 'Kecamatan');
        }

        if ($unitId !== null && ($scope->unitId !== null || $scope->configurationId !== null || $home === 'desa' || $serviceId !== null)) {
            $place[] = $this->placeLabel($unitId, 'Desa');
        }

        if ($place !== []) {
            $lines[] = implode(' - ', $place);
        }

        if ($serviceId === null && $scope->configurationId !== null) {
            $linked = Service::query()
                ->whereIn('id', function ($query) use ($scope): void {
                    $query->from('survey_configuration_services')->select('service_id')->where('survey_configuration_id', $scope->configurationId);
                })
                ->value('id');
            $serviceId = $linked === null ? null : (int) $linked;
        }

        $service = [];

        if ($serviceId !== null) {
            $service[] = (string) (Service::query()->whereKey($serviceId)->value('name') ?? 'Layanan');
        }

        if ($scope->configurationId !== null) {
            $service[] = (string) (SurveyConfiguration::query()->whereKey($scope->configurationId)->value('name') ?? 'Konfigurasi');
        }

        if ($service !== []) {
            $lines[] = implode(' - ', $service);
        }

        return $lines;
    }

    private function placeLabel(int $id, string $fallbackKind): string
    {
        $territory = Territory::query()->find($id);
        $name = (string) ($territory->name ?? $fallbackKind);
        $kind = (string) ($territory->kind ?? '');
        $prefix = match ($kind) {
            'kecamatan' => 'Kecamatan ',
            'kelurahan' => 'Kelurahan ',
            'desa' => 'Desa ',
            default => $fallbackKind.' ',
        };

        if (str_starts_with(mb_strtolower($name), mb_strtolower(trim($prefix)))) {
            return $name;
        }

        return trim($prefix.$name);
    }

    /**
     * @param  array<string, mixed>  $report
     */
    private function conclusion(ReportScope $scope, array $report, string $indexName): string
    {
        $banner = $this->banner($scope);
        $unique = number_format((int) ($report['unique_respondents'] ?? 0), 0, ',', '.');
        $index = $this->comma($report['simulation']['conversion'] ?? null);

        return 'Pada '.$banner['year_line'].', responden unik terhitung '.$unique.' orang. '.$indexName.' '.$index.' dengan predikat '.$this->predikat($report['simulation']['conversion'] ?? null).'. Indeks adalah NRR kali 25. Predikat memakai interval salinan lampiran. Dokumen ini bukan persetujuan publikasi.';
    }

    /**
     * @param  list<array{name: string, percent: string, width: string, color: string}>  $slices
     */
    private function donut(array $slices): string
    {
        $parts = [];

        foreach ($slices as $slice) {
            $sweep = (float) $slice['width'];

            if ($sweep > 0) {
                $parts[] = [
                    'sweep' => $sweep,
                    'color' => $slice['color'],
                    'label' => $slice['name'],
                    'percent' => $slice['percent'],
                ];
            }
        }

        if ($parts === [] || ! function_exists('imagecreatetruecolor')) {
            return '';
        }

        $size = 640;
        $center = 320;
        $image = imagecreatetruecolor($size, $size);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $clear = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefill($image, 0, 0, $clear);
        imagealphablending($image, true);
        $start = -90.0;
        $arcs = [];

        foreach ($parts as $part) {
            $end = $start + ($part['sweep'] / 100 * 360);

            if ($end - $start >= 359.9) {
                $end = $start + 359.9;
            }

            [$red, $green, $blue] = $this->rgb($part['color']);
            imagefilledarc($image, $center, $center, 230, 230, (int) round($start), (int) round($end), imagecolorallocate($image, $red, $green, $blue), IMG_ARC_PIE);
            $arcs[] = ['mid' => ($start + $end) / 2, 'label' => $part['label'], 'percent' => $part['percent']];
            $start = $end;
        }

        imagefilledellipse($image, $center, $center, 118, 118, imagecolorallocate($image, 255, 255, 255));
        $this->donutLabels($image, $arcs, $center);

        return $this->png($image);
    }

    /**
     * @param  list<array{mid: float, label: string, percent: string}>  $arcs
     */
    private function donutLabels(\GdImage $image, array $arcs, int $center): void
    {
        $font = 'C:\\Windows\\Fonts\\arial.ttf';

        if (! function_exists('imagettftext') || ! is_file($font)) {
            return;
        }

        $ink = imagecolorallocate($image, 30, 41, 59);
        $placed = [];

        foreach ($arcs as $arc) {
            $name = $this->shortLabel($arc['label']);
            $lines = [$name, $arc['percent']];
            $radius = 148.0;
            $left = 8;
            $top = 8;

            for ($try = 0; $try < 8; $try++) {
                $radians = deg2rad($arc['mid']);
                $anchorX = $center + (int) round(cos($radians) * $radius);
                $anchorY = $center + (int) round(sin($radians) * $radius);
                $width = 0;

                foreach ($lines as $line) {
                    $box = imagettfbbox(13, 0, $font, $line) ?: [0, 0, 0, 0, 0, 0, 0, 0];
                    $width = max($width, abs($box[2] - $box[0]));
                }

                $left = $anchorX >= $center ? $anchorX + 6 : $anchorX - $width - 6;
                $top = $anchorY - 8;
                $rect = ['l' => $left, 't' => $top, 'r' => $left + $width, 'b' => $top + 34];

                if ($left > 2 && $rect['r'] < 636 && $top > 14 && $rect['b'] < 630 && ! $this->labelHits($rect, $placed)) {
                    break;
                }

                $radius += 14;
            }

            foreach ($lines as $offset => $line) {
                $box = imagettfbbox(13, 0, $font, $line) ?: [0, 0, 0, 0, 0, 0, 0, 0];
                $lineWidth = abs($box[2] - $box[0]);
                $lineLeft = $anchorX >= $center ? $left : $left + $width - $lineWidth;
                imagettftext($image, 13, 0, $lineLeft, $top + 14 + ($offset * 16), $ink, $font, $line);
            }

            $placed[] = ['l' => $left - 2, 't' => $top, 'r' => $left + $width + 2, 'b' => $top + 36];
        }
    }

    /**
     * @param  array{l: int, t: int, r: int, b: int}  $rect
     * @param  list<array{l: int, t: int, r: int, b: int}>  $placed
     */
    private function labelHits(array $rect, array $placed): bool
    {
        foreach ($placed as $other) {
            if ($rect['r'] < $other['l'] || $rect['l'] > $other['r'] || $rect['b'] < $other['t'] || $rect['t'] > $other['b']) {
                continue;
            }

            return true;
        }

        return false;
    }

    private function shortLabel(string $label): string
    {
        return mb_strlen($label) > 18 ? mb_substr($label, 0, 17).'…' : $label;
    }

    private function gauge(float $percent, string $color): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return '';
        }

        $image = imagecreatetruecolor(150, 84);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $clear = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefill($image, 0, 0, $clear);
        imagealphablending($image, true);
        $track = imagecolorallocate($image, 226, 232, 240);
        imagefilledarc($image, 75, 78, 140, 140, 180, 360, $track, IMG_ARC_PIE);
        $sweep = 180 + (max(0, min(100, $percent)) / 100 * 180);

        if ($sweep > 180) {
            [$red, $green, $blue] = $this->rgb($color);
            imagefilledarc($image, 75, 78, 140, 140, 180, (int) round($sweep), imagecolorallocate($image, $red, $green, $blue), IMG_ARC_PIE);
        }

        imagefilledellipse($image, 75, 78, 86, 86, imagecolorallocate($image, 255, 255, 255));

        return $this->png($image);
    }

    private function png(\GdImage $image, int $compression = 6): string
    {
        ob_start();
        imagepng($image, null, max(0, min(9, $compression)));
        $bytes = ob_get_clean();
        imagedestroy($image);

        return is_string($bytes) ? 'data:image/png;base64,'.base64_encode($bytes) : '';
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private function predikat(mixed $conversion): string
    {
        if (! is_numeric($conversion)) {
            return 'tidak tersedia';
        }

        $value = round((float) $conversion, 2);

        return match (true) {
            $value >= 88.31 => 'A (Sangat Baik)',
            $value >= 76.61 => 'B (Baik)',
            $value >= 65.00 => 'C (Kurang Baik)',
            $value >= 25.00 => 'D (Tidak Baik)',
            default => 'tidak tersedia',
        };
    }

    private function logo(): string
    {
        $path = public_path('images/lambang-banyuwangi.png');

        if (! is_file($path)) {
            return '';
        }

        $bytes = file_get_contents($path);

        return is_string($bytes) ? 'data:image/png;base64,'.base64_encode($bytes) : '';
    }

    /**
     * @param  list<array{name: string, percent: string, width: string}>  $slices
     */
    private function bars(array $slices): string
    {
        if ($slices === [] || ! function_exists('imagecreatetruecolor')) {
            return '';
        }

        $rowHeight = 32;
        $width = 860;
        $height = (count($slices) * $rowHeight) + 8;
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $clear = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefilledrectangle($image, 0, 0, $width, $height, $clear);
        imagealphablending($image, true);
        $ink = imagecolorallocate($image, 30, 41, 59);
        $track = imagecolorallocate($image, 226, 232, 240);
        $fill = imagecolorallocate($image, 21, 122, 50);
        $font = 'C:\\Windows\\Fonts\\arial.ttf';
        $barX = 340;
        $barWidth = 400;

        foreach (array_values($slices) as $index => $slice) {
            $top = 8 + ($index * $rowHeight);
            $name = $this->fit($font, 16, 328, (string) $slice['name']);
            $percent = (float) $slice['width'];

            if (is_file($font)) {
                imagettftext($image, 16, 0, 4, $top + 22, $ink, $font, $name);
                imagettftext($image, 16, 0, $barX + $barWidth + 10, $top + 22, $ink, $font, (string) $slice['percent']);
            }

            imagefilledrectangle($image, $barX, $top + 6, $barX + $barWidth, $top + 24, $track);
            $drawn = (int) round($barWidth * max(0, min(100, $percent)) / 100);

            if ($drawn > 0) {
                imagefilledrectangle($image, $barX, $top + 6, $barX + $drawn, $top + 24, $fill);
            }
        }

        return $this->png($image);
    }

    /**
     * @param  list<array{name: string, percent: string, width: string}>  $slices
     */
    private function line(array $slices): string
    {
        if ($slices === [] || ! function_exists('imagecreatetruecolor')) {
            return '';
        }

        $font = 'C:\\Windows\\Fonts\\arial.ttf';
        $width = 640;
        $height = 280;
        $left = 46;
        $right = 18;
        $top = 28;
        $bottom = 78;
        $plotWidth = $width - $left - $right;
        $plotHeight = $height - $top - $bottom;
        $peak = 0.0;

        foreach ($slices as $slice) {
            $peak = max($peak, (float) $slice['width']);
        }

        $scale = max(10, $peak * 1.25);
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $clear = imagecolorallocatealpha($image, 255, 255, 255, 127);
        imagefilledrectangle($image, 0, 0, $width, $height, $clear);
        imagealphablending($image, true);
        $ink = imagecolorallocate($image, 30, 41, 59);
        $grid = imagecolorallocate($image, 226, 232, 240);
        $fill = imagecolorallocate($image, 21, 122, 50);
        $count = count($slices);
        $step = $count === 1 ? 0 : $plotWidth / ($count - 1);
        $points = [];

        foreach (array_values($slices) as $index => $slice) {
            $value = (float) $slice['width'];
            $x = (int) round($left + ($step * $index));
            $y = (int) round($top + $plotHeight - ($plotHeight * $value / $scale));
            $points[] = [$x, $y, $slice];
        }

        imagesetthickness($image, 1);

        for ($tick = 0; $tick <= 4; $tick++) {
            $y = (int) round($top + $plotHeight - ($plotHeight * $tick / 4));
            imageline($image, $left, $y, $left + $plotWidth, $y, $grid);

            if (is_file($font)) {
                imagettftext($image, 11, 0, 2, $y + 4, $ink, $font, (string) (int) round($scale * $tick / 4));
            }
        }

        imagesetthickness($image, 3);

        foreach ($points as $index => $point) {
            if ($index === 0) {
                continue;
            }

            imageline($image, $points[$index - 1][0], $points[$index - 1][1], $point[0], $point[1], $fill);
        }

        imagesetthickness($image, 1);

        foreach ($points as $point) {
            imagefilledellipse($image, $point[0], $point[1], 10, 10, $fill);
            $label = (string) $point[2]['percent'];

            if (! is_file($font)) {
                continue;
            }

            $box = imagettfbbox(11, 0, $font, $label) ?: [0, 0, 0, 0, 0, 0, 0, 0];
            $labelWidth = abs($box[2] - $box[0]);
            imagettftext($image, 11, 0, $point[0] - (int) ($labelWidth / 2), $point[1] - 10, $ink, $font, $label);
            $name = (string) $point[2]['name'];
            imagettftext($image, 11, -50, $point[0] - 4, $top + $plotHeight + 14, $ink, $font, $name);
        }

        return $this->png($image);
    }

    private function fit(string $font, int $size, int $maxWidth, string $text): string
    {
        if ($text === '' || ! is_file($font)) {
            return $text;
        }

        $box = imagettfbbox($size, 0, $font, $text);

        if ($box !== false && abs($box[2] - $box[0]) <= $maxWidth) {
            return $text;
        }

        $trimmed = $text;

        while (mb_strlen($trimmed) > 1) {
            $trimmed = mb_substr($trimmed, 0, -1);
            $candidate = $trimmed.'…';
            $box = imagettfbbox($size, 0, $font, $candidate);

            if ($box !== false && abs($box[2] - $box[0]) <= $maxWidth) {
                return $candidate;
            }
        }

        return $text;
    }

    /**
     * Baris responden digambar di kanvas. Satu tabel HTML ribuan baris membuat Dompdf kehabisan waktu dan memori.
     *
     * @param  array{headers?: list<string>, rows?: list<array<string, mixed>>, footer?: list<array<string, mixed>>}  $respondents
     */
    private function drawRespondents(Dompdf $document, array $respondents): void
    {
        $rows = array_values($respondents['rows'] ?? []);

        if ($rows === []) {
            return;
        }

        $font = $document->getFontMetrics()->getFont('DejaVu Sans');

        if (! is_string($font)) {
            return;
        }

        $canvas = $document->getCanvas();
        $metrics = $document->getFontMetrics();
        $headers = array_values($respondents['headers'] ?? []);
        $labels = array_merge(['Nama', 'Tanggal', 'No HP', 'Unit', 'Layanan'], $headers, ['Total']);
        $widths = array_merge([88, 52, 58, 48, 96], array_fill(0, count($headers), 22), [28]);
        $left = 14.0;
        $usable = $canvas->get_width() - ($left * 2);
        $scale = $usable / max(1, array_sum($widths));
        $widths = array_map(fn (float|int $width): float => (float) $width * $scale, $widths);
        $labelWidth = array_sum(array_slice($widths, 0, 5));
        $pageHeight = $canvas->get_height();
        $size = 5.0;
        $lineStep = 6.4;
        $green = [21 / 255, 122 / 255, 50 / 255];
        $white = [1, 1, 1];
        $ink = [0.12, 0.16, 0.23];
        $line = [0.89, 0.91, 0.94];
        $y = $pageHeight;
        $open = function () use (&$y, $canvas, $left, $usable, $labels, $widths, $font, $metrics, $green, $white, $size, $lineStep): void {
            $canvas->new_page();
            $y = 16;
            $canvas->filled_rectangle($left, $y, $usable, 12, $green);
            $canvas->text($left + 2, $y + 2, 'RESPONDEN', $font, 7, $white);
            $y += 14;
            $headerLines = [];
            $headerRows = 1;

            foreach ($labels as $index => $label) {
                $wrapped = $this->wrap($metrics, $font, $size, mb_strtoupper((string) $label, 'UTF-8'), $widths[$index] - 2);
                $headerLines[] = $wrapped;
                $headerRows = max($headerRows, count($wrapped));
            }

            $headerHeight = ($headerRows * $lineStep) + 2;
            $canvas->filled_rectangle($left, $y, $usable, $headerHeight, $green);
            $x = $left;

            foreach ($headerLines as $index => $wrapped) {
                $lineY = $y + 1;

                foreach ($wrapped as $part) {
                    $canvas->text($x + 1, $lineY, $part, $font, $size, $white);
                    $lineY += $lineStep;
                }

                $x += $widths[$index];
            }

            $y += $headerHeight;
        };
        $open();

        foreach ($rows as $row) {
            $cells = [
                (string) ($row['name'] ?? ''),
                trim((string) ($row['date'] ?? '').' '.(string) ($row['time'] ?? '')),
                (string) ($row['phone'] ?? ''),
                (string) ($row['unit'] ?? ''),
                (string) ($row['service'] ?? ''),
            ];

            foreach ($row['scores'] ?? [] as $score) {
                $cells[] = (string) ($score ?? '—');
            }

            $cells[] = (string) ($row['total'] ?? '—');
            $wrappedCells = [];
            $rowLines = 1;

            foreach ($widths as $index => $width) {
                $wrapped = $this->wrap($metrics, $font, $size, (string) ($cells[$index] ?? ''), $width - 2);
                $wrappedCells[] = $wrapped;
                $rowLines = max($rowLines, max(1, count($wrapped)));
            }

            $rowHeight = ($rowLines * $lineStep) + 2;

            if ($y + $rowHeight > $pageHeight - 16) {
                $open();
            }

            $x = $left;

            foreach ($wrappedCells as $index => $wrapped) {
                $lineY = $y + 1;

                foreach ($wrapped as $part) {
                    $canvas->text($x + 1, $lineY, $part, $font, $size, $ink);
                    $lineY += $lineStep;
                }

                $x += $widths[$index];
            }

            $canvas->line($left, $y + $rowHeight, $left + $usable, $y + $rowHeight, $line, 0.3);
            $y += $rowHeight;
        }

        foreach (array_values($respondents['footer'] ?? []) as $foot) {
            $footerLines = $this->wrap($metrics, $font, $size, (string) ($foot['label'] ?? ''), $labelWidth - 2);
            $valueLines = [];

            foreach (array_values($foot['values'] ?? []) as $index => $value) {
                $width = $widths[5 + $index] ?? 0;
                $valueLines[] = $width > 0 ? $this->wrap($metrics, $font, $size, (string) $value, $width - 2) : [];
            }

            $totalWidth = $widths[count($widths) - 1];
            $totalLines = $this->wrap($metrics, $font, $size, (string) ($foot['total'] ?? ''), $totalWidth - 2);
            $rowLines = max(1, count($footerLines), count($totalLines));

            foreach ($valueLines as $wrapped) {
                $rowLines = max($rowLines, count($wrapped));
            }

            $rowHeight = ($rowLines * $lineStep) + 2;

            if ($y + $rowHeight > $pageHeight - 16) {
                $open();
            }

            $canvas->filled_rectangle($left, $y, $usable, $rowHeight, [0.93, 0.99, 0.96]);
            $lineY = $y + 1;

            foreach ($footerLines as $part) {
                $canvas->text($left + 1, $lineY, $part, $font, $size, $ink);
                $lineY += $lineStep;
            }

            $x = $left + $labelWidth;

            foreach ($valueLines as $index => $wrapped) {
                $width = $widths[5 + $index] ?? 0;
                $lineY = $y + 1;

                foreach ($wrapped as $part) {
                    $canvas->text($x + 1, $lineY, $part, $font, $size, $ink);
                    $lineY += $lineStep;
                }

                $x += $width;
            }

            $lineY = $y + 1;

            foreach ($totalLines as $part) {
                $canvas->text($left + $usable - $totalWidth + 1, $lineY, $part, $font, $size, $ink);
                $lineY += $lineStep;
            }

            $y += $rowHeight;
        }
    }

    /**
     * @return list<string>
     */
    private function wrap(FontMetrics $metrics, string $font, float $size, string $text, float $maxWidth): array
    {
        $text = trim($text);

        if ($text === '' || $maxWidth <= 1) {
            return $text === '' ? [] : [$text];
        }

        if ($metrics->getTextWidth($text, $font, $size) <= $maxWidth) {
            return [$text];
        }

        $lines = [];
        $current = '';

        foreach (preg_split('/\s+/u', $text) ?: [$text] as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;

            if ($metrics->getTextWidth($candidate, $font, $size) <= $maxWidth) {
                $current = $candidate;

                continue;
            }

            if ($current !== '') {
                $lines[] = $current;
                $current = '';
            }

            if ($metrics->getTextWidth($word, $font, $size) <= $maxWidth) {
                $current = $word;

                continue;
            }

            $chunk = '';

            foreach (mb_str_split($word) as $character) {
                $next = $chunk.$character;

                if ($chunk !== '' && $metrics->getTextWidth($next, $font, $size) > $maxWidth) {
                    $lines[] = $chunk;
                    $chunk = $character;
                } else {
                    $chunk = $next;
                }
            }

            $current = $chunk;
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function comma(mixed $value): string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return 'tidak tersedia';
        }

        return str_replace('.', ',', (string) $value);
    }
}
