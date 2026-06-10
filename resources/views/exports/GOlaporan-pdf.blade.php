{{-- resources/views/exports/laporan-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventori</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1E293B;
            line-height: 1.6;
        }

        .container {
            max-width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0EA5E9;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            color: #0F172A;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #64748B;
        }

        .info-section {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            color: #64748B;
            font-weight: 600;
        }

        .info-value {
            color: #1E293B;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }

        .stat-label {
            font-size: 11px;
            color: #64748B;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #0EA5E9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #0EA5E9;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 10px 12px;
            font-size: 12px;
            border-bottom: 1px solid #E2E8F0;
        }

        tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-green {
            background-color: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .badge-orange {
            background-color: rgba(249, 115, 22, 0.1);
            color: #EA580C;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
            font-size: 11px;
            color: #64748B;
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>📊 Laporan Inventori</h1>
            <p>SiPersedia - Sistem Manajemen Barang</p>
        </div>

        {{-- Info Section --}}
        <div class="info-section">
            <div>
                <div class="info-item">
                    <span class="info-label">Periode:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} - {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kategori:</span>
                    <span class="info-value">{{ $category }}</span>
                </div>
            </div>
            <div>
                <div class="info-item">
                    <span class="info-label">Tanggal Cetak:</span>
                    <span class="info-value">{{ now()->format('d M Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Total Item:</span>
                    <span class="info-value">{{ count($reportData) }}</span>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Masuk</div>
                <div class="stat-value">{{ array_sum(array_column($reportData, 'masuk')) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Keluar</div>
                <div class="stat-value">{{ array_sum(array_column($reportData, 'keluar')) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Awal</div>
                <div class="stat-value">{{ array_sum(array_column($reportData, 'stokAwal')) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Akhir</div>
                <div class="stat-value">{{ array_sum(array_column($reportData, 'stokAkhir')) }}</div>
            </div>
        </div>

        {{-- Table --}}
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Awal</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok Akhir</th>
                    <th>Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportData as $row)
                    <tr>
                        <td class="text-center">{{ $row['no'] }}</td>
                        <td>{{ $row['barang'] }}</td>
                        <td>{{ $row['kategori'] }}</td>
                        <td class="text-right">{{ $row['stokAwal'] }}</td>
                        <td class="text-right">
                            <span class="badge badge-green">+{{ $row['masuk'] }}</span>
                        </td>
                        <td class="text-right">
                            <span class="badge badge-orange">-{{ $row['keluar'] }}</span>
                        </td>
                        <td class="text-right"><strong>{{ $row['stokAkhir'] }}</strong></td>
                        <td class="text-right">
                            @php
                                $selisih = $row['stokAkhir'] - $row['stokAwal'];
                                $color = $selisih >= 0 ? '#059669' : '#DC2626';
                                $text = $selisih >= 0 ? '+' . $selisih : $selisih;
                            @endphp
                            <span style="color: {{ $color }}; font-weight: 600;">{{ $text }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Footer --}}
        <div class="footer">
            <p>Laporan ini digenerate secara otomatis oleh SiPersedia pada {{ now()->format('d M Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>