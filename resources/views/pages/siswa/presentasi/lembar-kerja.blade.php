<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Kerja Siswa - {{ $siswa->nama_lengkap }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .lembar-kerja-container {
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header-wrapper {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            position: relative;
            overflow: hidden;
        }

        .header-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .header-wrapper::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .header-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }

        .header-icon {
            font-size: 40px;
            margin-bottom: 10px;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .header-content h1 {
            font-size: 24px;
            margin-bottom: 8px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header-content p {
            font-size: 14px;
            opacity: 0.95;
        }

        .student-info {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px 30px;
            border-bottom: 3px solid #667eea;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .info-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .info-value {
            font-size: 15px;
            color: #333;
            font-weight: bold;
        }

        .content-wrapper {
            padding: 25px 30px;
        }

        .topic-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
        }

        .answer-section {
            margin-bottom: 20px;
        }

        .question-card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            page-break-inside: avoid;
        }

        .question-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .question-number {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            margin-right: 10px;
            box-shadow: 0 3px 8px rgba(102, 126, 234, 0.4);
            font-size: 14px;
        }

        .question-text {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .answer-box {
            background: white;
            padding: 12px;
            border-radius: 6px;
            border: 2px solid #e9ecef;
            margin-top: 8px;
        }

        .answer-label {
            font-size: 11px;
            color: #667eea;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
        }

        .answer-label::before {
            content: '✍️';
            margin-right: 6px;
            font-size: 14px;
        }

        .answer-text {
            color: #333;
            line-height: 1.6;
            font-size: 13px;
        }

        .no-answer {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 40px;
        }

        .footer {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 15px 30px;
            text-align: center;
            border-top: 2px solid #e9ecef;
        }

        .footer p {
            color: #666;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .print-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 35px;
            font-size: 15px;
            border-radius: 50px;
            cursor: pointer;
            margin: 15px auto;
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

        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, #667eea, transparent);
            margin: 20px 0;
        }

        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .lembar-kerja-container {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                margin: 0;
            }

            .header-wrapper {
                padding: 15px 20px;
            }

            .header-icon {
                font-size: 35px;
                margin-bottom: 8px;
            }

            .header-content h1 {
                font-size: 22px;
                margin-bottom: 5px;
            }

            .header-content p {
                font-size: 12px;
            }

            .student-info {
                padding: 15px 20px;
            }

            .content-wrapper {
                padding: 15px 20px;
            }

            .question-card {
                padding: 12px;
                margin-bottom: 12px;
                box-shadow: none;
                border: 1px solid #e9ecef;
            }

            .answer-box {
                padding: 10px;
                margin-top: 6px;
            }

            .print-button {
                display: none;
            }

            .question-card:hover {
                transform: none;
                box-shadow: none;
            }

            .info-item:hover {
                transform: none;
                box-shadow: none;
            }

            .footer {
                padding: 15px 20px;
            }

            .header-wrapper::before,
            .header-wrapper::after {
                display: none;
            }
        }

        @media screen and (max-width: 768px) {
            .header-content h1 {
                font-size: 24px;
            }

            .content-wrapper {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .question-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="lembar-kerja-container">
        <div class="header-wrapper">
            <div class="header-content">
                <div class="header-icon">📝</div>
                <h1>Lembar Kerja Siswa</h1>
                <p>Hasil Pengerjaan Tugas Pembelajaran</p>
            </div>
        </div>

        <div class="student-info">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">👤 Nama Siswa</div>
                    <div class="info-value">{{ $siswa->nama_lengkap }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🆔 NISN</div>
                    <div class="info-value">{{ $siswa->nisn }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🎓 Kelas</div>
                    <div class="info-value">{{ $siswa->kelas }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📅 Tanggal Cetak</div>
                    <div class="info-value">{{ date('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            <span class="topic-badge">📚 Topik ID Kategori: {{ $id_kategori }}</span>
            
            <div class="divider"></div>
            
            <h2 style="color: #667eea; margin-bottom: 20px; font-size: 20px;">
                <span style="margin-right: 8px;">📋</span>Jawaban Siswa
            </h2>

            <div class="answer-section">
                @if(count($jawaban) > 0)
                    @foreach($jawaban as $index => $item)
                        <div class="question-card">
                            <div style="display: flex; align-items: flex-start;">
                                <span class="question-number">{{ $index + 1 }}</span>
                                <div style="flex: 1;">
                                    <div class="question-text">{{ $item->pertanyaan }}</div>
                                    <div class="answer-box">
                                        <div class="answer-label">Jawaban:</div>
                                        <div class="answer-text">{{ $item->jawaban }}</div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="no-answer">
                        <span style="font-size: 60px; display: block; margin-bottom: 20px;">📭</span>
                        <p>Belum ada jawaban yang tersimpan untuk kategori ini.</p>
                    </div>
                @endif
            </div>

            <button class="print-button" onclick="window.print()">
                🖨️ Cetak Lembar Kerja
            </button>
        </div>

        <div class="footer">
            <p><strong>Catatan:</strong> Lembar kerja ini adalah dokumentasi resmi hasil pengerjaan siswa</p>
            <p>© {{ date('Y') }} Sistem Pembelajaran IPA - Digenerate secara otomatis</p>
        </div>
    </div>
</body>
</html>
