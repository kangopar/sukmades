<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $family }}</title>
    <style>
        @page { margin: 10px 14px 8px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #1e293b; background: #ffffff; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; }
        h1, h2, p { margin: 0; }
        .banner { width: 100%; background: transparent; color: #1e293b; border: 1px solid #157a32; text-transform: uppercase; }
        .banner h1 { font-size: 16px; font-weight: bold; color: #111827; text-align: center; text-transform: uppercase; }
        .card { border: 1px solid #e5e7eb; background: #ffffff; }
        .center { text-align: center; }
        .big { font-size: 20px; font-weight: bold; color: #111827; line-height: 1; }
        .orange { color: #f97316; }
        .label { font-size: 8px; color: #64748b; text-transform: uppercase; }
        .card-head { background: #157a32; color: #ffffff; text-align: center; font-size: 11px; font-weight: bold; padding: 4px 6px; text-transform: uppercase; }
        .grid th { background: #157a32; color: #ffffff; text-align: center; padding: 2px 3px; font-size: 8px; }
        .grid td { border-bottom: 1px solid #e2e8f0; padding: 1px 3px; }
        .people th, .people td { font-size: 6px; padding: 1px 2px; }
        .muted { color: #64748b; font-size: 8px; }
        .predikat { margin-top: 4px; font-size: 11px; font-weight: bold; color: #157a32; }
        .footer { color: #ffffff; background: #157a32; font-size: 8px; text-align: center; }
    </style>
</head>
<body>
    <table class="banner" style="width: 100%; margin: 0 0 4px;">
        <tr>
            <td style="width: 48px; padding: 6px 4px 6px 8px; vertical-align: middle; text-align: center;">
                @if ($logo !== '')
                    <img src="{{ $logo }}" alt="" style="width: 40px; height: 52px;">
                @endif
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 6px 4px;">
                <h1>{{ $banner['title'] }}</h1>
                @foreach ($banner['lines'] as $index => $line)
                    <div style="margin-top: 1px; text-align: center; text-transform: uppercase; font-size: {{ [13, 11, 10, 9][$index] ?? 9 }}px;">{{ $line }}</div>
                @endforeach
                <div style="margin-top: 1px; text-align: center; text-transform: uppercase; font-size: 9px;">{{ $banner['year_line'] }}</div>
            </td>
            <td style="width: 48px;"></td>
        </tr>
    </table>

    <table style="margin-top: 6px;">
        <tr>
            <td style="width: 42%; vertical-align: top;">
                <table>
                    <tr>
                        <td class="card center" style="width: 50%; padding: 8px 4px;">
                            <div class="label">Total Responden</div>
                            <div class="big orange" style="margin-top: 6px;">{{ $unik }}</div>
                        </td>
                        <td style="width: 6px;"></td>
                        <td class="card center" style="width: 50%; padding: 8px 4px;">
                            <div class="label">Skor Indeks</div>
                            <div class="big" style="margin-top: 6px;">{{ $index_value }}</div>
                            <div class="predikat">{{ $predikat }}</div>
                        </td>
                    </tr>
                </table>
                <table style="margin-top: 6px;"><tr>
                    @foreach ($sex as $item)
                        <td class="card center" style="width: 50%; padding: 4px 2px 6px;">
                            @if ($item['gauge'] !== '')
                                <img src="{{ $item['gauge'] }}" alt="" style="width: 92px; height: 52px;">
                            @endif
                            <div class="big" style="color: {{ $item['color'] }}; font-size: 16px;">{{ $item['percent'] }}</div>
                            <div class="label">{{ strtoupper($item['name']) }}</div>
                        </td>
                        @if (! $loop->last)
                            <td style="width: 6px;"></td>
                        @endif
                    @endforeach
                </tr></table>
            </td>
            <td style="width: 8px;"></td>
            <td class="card" style="padding: 0; vertical-align: top;">
                <div class="card-head">Unsur pelayanan</div>
                <div style="padding: 6px;">
                    <table class="grid">
                        <tr><th style="width: 28px;">No.</th><th>Unsur</th><th style="width: 42px;">Nilai</th><th style="width: 46px;">Indeks</th></tr>
                        @forelse ($elements as $row)
                            <tr>
                                <td class="center">{{ $row['code'] }}</td>
                                <td>{{ $row['label'] }}</td>
                                <td class="center">{{ $row['nrr'] }}</td>
                                <td class="center">{{ $row['indeks'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada unsur pada konfigurasi tercapai.</td></tr>
                        @endforelse
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <table style="margin-top: 6px;">
        <tr>
            <td class="card" style="width: 32%; padding: 0; vertical-align: top;">
                <div class="card-head">Pendidikan responden</div>
                <div class="center" style="padding: 6px;">
                    @if ($education_chart !== '')
                        <img src="{{ $education_chart }}" alt="" style="width: 108px; height: 108px;">
                    @else
                        <p class="muted">Belum ada data.</p>
                    @endif
                </div>
            </td>
            <td style="width: 6px;"></td>
            <td class="card" style="width: 34%; padding: 0; vertical-align: top;">
                <div class="card-head">Usia responden</div>
                <div class="center" style="padding: 4px;">
                    @if ($age_chart !== '')
                        <img src="{{ $age_chart }}" alt="" style="width: 100%; height: auto;">
                    @else
                        <p class="muted">Belum ada data umur.</p>
                    @endif
                </div>
            </td>
            <td style="width: 6px;"></td>
            <td class="card" style="padding: 0; vertical-align: top;">
                <div class="card-head">Pekerjaan responden</div>
                <div style="padding: 4px;">
                    @if ($occupation_chart !== '')
                        <img src="{{ $occupation_chart }}" alt="" style="width: 100%; height: auto;">
                    @else
                        <p class="muted">Belum ada data.</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    @if ($places !== [])
        <table class="grid" style="margin-top: 4px;">
            <thead>
                <tr><th>{{ $place_title }}</th><th style="width: 70px;">Responden</th><th style="width: 60px;">NRR</th><th style="width: 54px;">Indeks</th></tr>
            </thead>
            @foreach ($places as $place)
                <tr>
                    <td>{{ $place['name'] }}</td>
                    <td>{{ number_format((int) ($place['responden'] ?? 0), 0, ',', '.') }}</td>
                    <td>{{ $place['nrr'] ?? 'tidak tersedia' }}</td>
                    <td>{{ $place['indeks'] ?? 'tidak tersedia' }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <table class="card" style="margin-top: 4px;"><tr><td style="padding: 4px 6px;">
        <strong>Kesimpulan</strong>
        <p style="margin-top: 2px;">{{ $conclusion }}</p>
        <p class="muted" style="margin-top: 2px;">{{ $caption['kecamatan'] }} · {{ $caption['unit'] }} · {{ $caption['layanan'] }} · {{ $caption['konfigurasi'] }}. Hanya konfigurasi yang responden uniknya mencapai target. IPKP dan IPAK tidak digabung.</p>
    </td></tr></table>
    <table class="footer" style="margin-top: 3px;"><tr><td style="padding: 3px 8px;">SUKMADES · Survei kepuasan masyarakat atas layanan pemerintahan desa · Kabupaten Banyuwangi</td></tr></table>
</body>
</html>
