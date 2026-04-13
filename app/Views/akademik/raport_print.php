<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4; margin: 0; }
        body { font-family: 'Inter', sans-serif; color: #1a202c; margin: 0; padding: 0; background: #f7fafc; }
        
        .raport-page {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            position: relative;
            box-sizing: border-box;
        }

        .header { text-align: center; border-bottom: 2px solid #2d3748; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0; font-size: 13px; color: #4a5568; }

        .info-section { display: grid; grid-template-columns: 1.2fr 1fr; gap: 50px; margin-bottom: 35px; font-size: 13px; line-height: 1.6; }
        .info-row { display: flex; margin-bottom: 4px; }
        .info-label { width: 130px; font-weight: 500; color: #718096; }
        .info-value { font-weight: 600; border-bottom: 1px dotted #cbd5e0; flex: 1; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th { background: #f7fafc; border: 1px solid #2d3748; padding: 10px; text-align: center; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #2d3748; }
        td { border: 1px solid #2d3748; padding: 10px; font-size: 13px; }
        .text-center { text-align: center; }
        .text-bold { font-weight: 700; }

        .bottom-section { display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px; margin-top: 20px; }
        .box { border: 1px solid #2d3748; padding: 15px; border-radius: 4px; }
        .box-title { font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; }

        .signature-area { display: grid; grid-template-columns: 1fr 1fr; gap: 100px; margin-top: 60px; text-align: center; font-size: 13px; }
        .sign-space { height: 70px; }
        .sign-name { font-weight: 700; text-decoration: underline; }

        /* Print Specific Styles */
        @media print {
            body { background: white; margin: 0; }
            .raport-page { margin: 0; box-shadow: none; border: none; width: 100%; }
            .print-btn { display: none !important; }
            textarea { border: none !important; color: black !important; padding: 0 !important; }
            * { -webkit-print-color-adjust: exact; }
        }

        .print-btn {
            position: fixed; right: 30px; top: 30px;
            background: #4a5568; color: white; border: none;
            padding: 12px 25px; border-radius: 50px;
            font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.2s;
            z-index: 100;
        }
        .print-btn:hover { background: #2d3748; transform: translateY(-2px); }
        textarea { width: 100%; border: none; outline: none; resize: none; font-family: inherit; font-size: 13px; color: #4a5568; background: transparent; padding: 0; min-height: 80px; }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> CETAK RAPORT
    </button>

    <div class="raport-page">
        <div class="header">
            <h1>LAPORAN HASIL BELAJAR SISWA</h1>
            <p>SMA EDUSMART - TAHUN PELAJARAN 2026/2027</p>
        </div>

        <div class="info-section">
            <div>
                <div class="info-row"><span class="info-label">Nama Siswa</span> <span class="info-value"><?= $siswa['nama'] ?></span></div>
                <div class="info-row"><span class="info-label">Nomor Induk / NIS</span> <span class="info-value"><?= $siswa['nis'] ?></span></div>
                <div class="info-row"><span class="info-label">Semester</span> <span class="info-value">1 (Satu) / Ganjil</span></div>
            </div>
            <div>
                <div class="info-row"><span class="info-label">Kelas</span> <span class="info-value"><?= $siswa['nama_kelas'] ?></span></div>
                <div class="info-row"><span class="info-label">Tahun Ajaran</span> <span class="info-value">2026 / 2027</span></div>
                <div class="info-row"><span class="info-label">Wali Kelas</span> <span class="info-value"><?= $siswa['wali_kelas'] ?: '________________' ?></span></div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 30px;">NO</th>
                    <th rowspan="2">MATA PELAJARAN</th>
                    <th rowspan="2" style="width: 50px;">KKM</th>
                    <th colspan="3">NILAI CAPAIAN</th>
                    <th rowspan="2" style="width: 60px;">PREDIKAT</th>
                </tr>
                <tr>
                    <th style="width: 50px;">TGS</th>
                    <th style="width: 50px;">UTS</th>
                    <th style="width: 50px;">UAS</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($nilai as $n): 
                    $grade = 'E';
                    $desc = 'Gagal';
                    
                    if($n['nilai_akhir'] > 80)      { $grade = 'A'; $desc = 'Istimewa'; }
                    elseif($n['nilai_akhir'] >= 70) { $grade = 'B'; $desc = 'Baik'; }
                    elseif($n['nilai_akhir'] >= 55) { $grade = 'C'; $desc = 'Cukup'; }
                    elseif($n['nilai_akhir'] >= 40) { $grade = 'D'; $desc = 'Kurang'; }
                    else                            { $grade = 'E'; $desc = 'Gagal'; }
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-bold"><?= $n['nama_mapel'] ?></td>
                    <td class="text-center">75</td>
                    <td class="text-center"><?= number_format($n['tugas'], 0) ?></td>
                    <td class="text-center"><?= number_format($n['uts'], 0) ?></td>
                    <td class="text-center"><?= number_format($n['uas'], 0) ?></td>
                    <td class="text-center text-bold" style="background: #fdfdfd; font-size: 14px;">
                        <?= $grade ?> <br>
                        <small style="font-size: 9px; color: #718096; font-weight: normal;"><?= $desc ?></small>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($nilai)): ?>
                <tr>
                    <td colspan="7" style="padding: 30px; text-align: center; color: #a0aec0; font-style: italic;">Data capaian kompetensi belum tersedia.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="bottom-section">
            <div class="box">
                <div class="box-title">Ketidakhadiran</div>
                <div style="font-size: 12px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>Sakit</span> <span>: <strong><?= $absensi['S'] ?></strong> Hari</span></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;"><span>Izin</span> <span>: <strong><?= $absensi['I'] ?></strong> Hari</span></div>
                    <div style="display:flex; justify-content:space-between;"><span>Tanpa Keterangan</span> <span>: <strong><?= $absensi['A'] ?></strong> Hari</span></div>
                </div>
            </div>
            <div class="box">
                <div class="box-title">Catatan Wali Kelas</div>
                <textarea spellcheck="false" style="width: 100%; border: none; outline: none; resize: none; font-family: inherit; font-size: 13px; color: #4a5568; background: transparent; padding: 0; min-height: 80px; line-height: 1.6;" placeholder="Tulis catatan wali kelas di sini...">Silakan tingkatkan lagi semangat belajarnya di semester depan agar mendapatkan hasil yang lebih maksimal.</textarea>
            </div>
        </div>

        <div class="signature-area">
            <div>
                Mengetahui,<br>Orang Tua / Wali Siswa
                <div class="sign-space"></div>
                <div class="sign-name">( .................................... )</div>
            </div>
            <div>
                Jakarta, <?= date('d F Y') ?><br>Wali Kelas
                <div class="sign-space"></div>
                <div class="sign-name"><?= $siswa['wali_kelas'] ?: '____________________' ?></div>
            </div>
        </div>

        <div style="margin-top: 50px; text-align: center;">
            <div>Mengetahui,</div>
            <div>Kepala Sekolah SMA EduSmart</div>
            <div style="height: 60px;"></div>
            <div class="text-bold">DR. JIDAN AL-AKADEMIK, M.PD.</div>
            <div style="font-size: 11px;">NIP. 19800512 200501 1 003</div>
        </div>
    </div>

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
