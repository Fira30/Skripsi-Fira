<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Presentasi Hasil Kerja</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .content {
            padding: 40px;
        }

        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .info-box h2 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .info-box p {
            color: #555;
            line-height: 1.6;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        th:first-child {
            border-top-left-radius: 10px;
        }

        th:last-child {
            border-top-right-radius: 10px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            color: #333;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        .footer {
            background: #f8f9fa;
            padding: 20px 40px;
            text-align: center;
            border-top: 2px solid #e9ecef;
        }

        .footer p {
            color: #666;
            font-size: 14px;
        }

        .print-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 16px;
            border-radius: 50px;
            cursor: pointer;
            margin: 30px auto;
            display: block;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .print-button:active {
            transform: translateY(0);
        }

        .badge {
            display: inline-block;
            padding: 5px 15px;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-container {
                box-shadow: none;
                border-radius: 0;
            }

            .print-button {
                display: none;
            }

            tbody tr:hover {
                transform: none;
                box-shadow: none;
            }
        }

        @media screen and (max-width: 768px) {
            .header h1 {
                font-size: 24px;
            }

            .content {
                padding: 20px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <div class="header">
            <h1>📊 Laporan Presentasi Hasil Kerja</h1>
            <p>Daftar Siswa yang Telah Mengerjakan Topik ID Kategori: <span class="badge">{{ $id_kategori }}</span></p>
        </div>

        <div class="content">
            <div class="info-box">
                <h2>ℹ️ Informasi Laporan</h2>
                <p><strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i:s') }}</p>
                <p><strong>Total Siswa:</strong> {{ count($siswa) }} siswa</p>
                <p><strong>Kategori:</strong> Topik {{ $id_kategori }}</p>
            </div>

            <div class="table-container">
                @if(count($siswa) > 0)
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 80px; text-align: center;">No</th>
                                <th style="width: 150px;">NISN</th>
                                <th>Nama Siswa</th>
                                <th style="width: 120px; text-align: center;">Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswa as $index => $item)
                                <tr>
                                    <td style="text-align: center; font-weight: bold;">{{ $index + 1 }}</td>
                                    <td>{{ $item->nisn }}</td>
                                    <td>{{ $item->nama_lengkap }}</td>
                                    <td style="text-align: center;">
                                        <span style="background: #e7f3ff; color: #0066cc; padding: 5px 15px; border-radius: 15px; font-weight: 600;">
                                            {{ $item->kelas }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="no-data">
                        <p>📭 Tidak ada data siswa yang tersedia untuk kategori ini.</p>
                    </div>
                @endif
            </div>

            <button class="print-button" onclick="window.print()">
                🖨️ Cetak Laporan
            </button>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Sistem Informasi Akademik - Laporan ini digenerate secara otomatis</p>
        </div>
    </div>
</body>
</html>
