<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Pengembalian Dana (Refund Policy) - Sedekah Subuh</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    .refund-content {
        line-height: 1.7;
        margin: 20px 0;
    }
    .refund-header {
        text-align: center;
        margin-bottom: 30px;
        padding: 25px;
        background: linear-gradient(135deg, #39BA87 0%, #095046 100%);
        color: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(57, 186, 135, 0.3);
    }
    .refund-header h1 {
        margin: 0 0 10px 0;
        font-size: 28px;
        font-weight: 700;
    }
    .refund-header p {
        margin: 0;
        font-size: 16px;
        opacity: 0.9;
    }
    .section {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin: 20px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-left: 4px solid #39BA87; /* hijau muda */
    }
    .section h2 {
        color: #39BA87; /* hijau muda */
        margin: 0 0 20px 0;
        font-size: 22px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section h3 {
        color: #095046; /* hijau tua */
        margin: 20px 0 15px 0;
        font-size: 18px;
        font-weight: 600;
    }
    .section p {
        margin: 15px 0;
        color: #555;
        text-align: justify;
    }
    .section ul, .section ol {
        margin: 15px 0;
        padding-left: 25px;
    }
    .section li {
        margin: 8px 0;
        color: #555;
    }
    .highlight-box {
        background: #fff3cd; /* kuning lembut */
        border: 1px solid #ffeaa7; /* kuning lembut */
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        border-left: 4px solid #FEB738; /* kuning cerah */
    }
    .highlight-box h3 {
        color: #FEB738; /* kuning cerah */
        margin: 0 0 15px 0;
    }
    .warning-box {
        background: #f8d7da; /* merah lembut */
        border: 1px solid #f5c6cb;
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        border-left: 4px solid #e74c3c; /* tetap merah untuk peringatan */
    }
    .warning-box h3 {
        color: #e74c3c; /* tetap merah untuk peringatan */
        margin: 0 0 15px 0;
    }
    .success-box {
        background: #d4edda; /* hijau muda lembut */
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        border-left: 4px solid #28a745; /* hijau sukses */
    }
    .success-box h3 {
        color: #28a745; /* hijau sukses */
        margin: 0 0 15px 0;
    }
    .info-box {
        background: #d1ecf1; /* biru muda lembut */
        border: 1px solid #bee5eb;
        border-radius: 8px;
        padding: 20px;
        margin: 20px 0;
        border-left: 4px solid #17a2b8; /* biru info */
    }
    .info-box h3 {
        color: #17a2b8; /* biru info */
        margin: 0 0 15px 0;
    }
    .process-step {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin: 15px 0;
        border-left: 3px solid #6c757d; /* abu-abu */
        position: relative;
    }
    .process-step::before {
        content: attr(data-step);
        position: absolute;
        left: -15px;
        top: 15px;
        background: #6c757d; /* abu-abu */
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
    .process-step h4 {
        margin: 0 0 10px 20px;
        color: #333;
        font-weight: 600;
    }
    .process-step p {
        margin: 5px 0 0 20px;
        color: #666;
    }
    .timeline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 25px 0;
        padding: 20px;
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
        border-radius: 10px;
        position: relative;
    }
    .timeline::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50px;
        right: 50px;
        height: 2px;
        background: #dee2e6;
        z-index: 1;
    }
    .timeline-item {
        background: white;
        border-radius: 50%;
        width: 80px;
        height: 80px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 3px solid #39BA87; /* hijau muda */
        position: relative;
        z-index: 2;
        font-size: 12px;
        font-weight: bold;
        text-align: center;
        color: #39BA87; /* hijau muda */
    }
    .contact-section {
        background: linear-gradient(135deg, #39BA87 0%, #095046 100%); /* hijau muda ke tua */
        color: white;
        border-radius: 10px;
        padding: 25px;
        margin: 30px 0;
        text-align: center;
    }
    .contact-section h3 {
        color: white;
        margin: 0 0 20px 0;
    }
    .contact-section a {
        color: #FEB738; /* kuning cerah */
        text-decoration: none;
        font-weight: 600;
    }
    .contact-section a:hover {
        text-decoration: underline;
    }
    .back-button {
        display: inline-block;
        margin: 20px 0;
        padding: 12px 25px;
        background: #095046; /* hijau tua */
        color: white;
        text-decoration: none;
        border-radius: 25px;
        transition: all 0.3s;
        font-weight: 500;
    }
    .back-button:hover {
        background: #073e36; /* hijau tua lebih gelap */
        text-decoration: none;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .document-info {
        text-align: center;
        margin-top: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 14px;
        color: #666;
    }
    .print-button {
        background: #28a745; /* hijau sukses */
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        margin: 10px;
        transition: background-color 0.3s;
    }
    .print-button:hover {
        background: #218838; /* hijau sukses lebih gelap */
    }
    .download-button {
        background: #095046; /* hijau tua */
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        margin: 10px;
        transition: background-color 0.3s;
    }
    .download-button:hover {
        background: #073e36; /* hijau tua lebih gelap */
    }
    @media (max-width: 768px) {
        .refund-header {
            padding: 20px 15px;
        }
        .refund-header h1 {
            font-size: 24px;
        }
        .section {
            padding: 20px 15px;
            margin: 15px 0;
        }
        .timeline {
            flex-direction: column;
            gap: 20px;
        }
        .timeline::before {
            display: none;
        }
        .timeline-item {
            width: 120px;
            height: 60px;
        }
        .process-step {
            padding: 15px;
        }
        .process-step h4 {
            margin-left: 15px;
        }
        .process-step p {
            margin-left: 15px;
        }
    }
    @media print {
        .back-button, .print-button, .download-button {
            display: none;
        }
        .refund-header {
            background: #39BA87 !important;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 1000px;">
            
            <div class="refund-header">
                <h1>💰 Kebijakan Pengembalian Dana</h1>
                <p>Refund Policy - Baitul Maal Hidayatullah (BMH) melalui Platform Berbagi Kebaikan</p>
                <div style="margin-top: 15px;">
                    <button class="print-button" onclick="printPolicy()">🖨️ Cetak</button>
                    <button class="download-button" onclick="downloadPolicy()">📥 Unduh PDF</button>
                </div>
            </div>

            <div class="refund-content">

                <!-- Pendahuluan -->
                <div class="section">
                    <h2>📋 Pendahuluan</h2>
                    <p>Dokumen ini menjelaskan <strong>ketentuan pengembalian dana (refund)</strong> bagi donatur yang telah melakukan transaksi donasi melalui situs resmi <strong>Berbagi Kebaikan – Baitul Maal Hidayatullah (BMH)</strong> di alamat <a href="https://subuh.berbagikebaikan.or.id" target="_blank" style="color: #e74c3c;">https://subuh.berbagikebaikan.or.id</a>.</p>
                    
                    <p>Kebijakan ini dibuat untuk memberikan <strong>kejelasan dan transparansi</strong> kepada seluruh donatur mengenai prosedur, syarat, dan ketentuan yang berlaku dalam proses pengembalian dana donasi.</p>
                    
                    <div class="info-box">
                        <h3>ℹ️ Informasi Penting</h3>
                        <p><strong>Donasi bersifat sukarela dan merupakan amal ibadah</strong> yang pada prinsipnya tidak dapat diminta kembali. Namun, BMH memahami bahwa dalam kondisi tertentu yang tidak dapat dihindari, donatur dapat mengajukan permohonan pengembalian dana sesuai ketentuan yang berlaku.</p>
                    </div>
                </div>

                <!-- Prinsip Umum -->
                <div class="section">
                    <h2>⚖️ Prinsip Umum</h2>
                    
                    <h3>🔹 Sifat Donasi</h3>
                    <p><strong>Donasi yang disalurkan bersifat sukarela dan tidak dapat diminta kembali.</strong> Hal ini sesuai dengan prinsip dasar donasi dalam Islam dan ketentuan hukum yang berlaku di Indonesia.</p>
                    
                    <h3>🔹 Komitmen BMH</h3>
                    <p>BMH memahami bahwa dalam kondisi tertentu, donatur dapat mengalami situasi yang memerlukan pengembalian dana. Oleh karena itu, <strong>BMH berkomitmen untuk memproses permohonan pengembalian dana</strong> yang memenuhi kriteria dan syarat yang telah ditetapkan.</p>
                    
                    <h3>🔹 Prinsip Transparansi</h3>
                    <p>Setiap permohonan pengembalian dana akan diproses dengan <strong>transparansi, keadilan, dan berdasarkan data yang akurat</strong> untuk memastikan tidak ada pihak yang dirugikan.</p>
                    
                    <div class="warning-box">
                        <h3>⚠️ Perhatian Khusus</h3>
                        <p><strong>BMH berhak menolak permohonan refund</strong> apabila:</p>
                        <ul>
                            <li>Data yang diberikan tidak valid atau tidak lengkap</li>
                            <li>Terdapat indikasi penyalahgunaan atau fraud</li>
                            <li>Dana telah disalurkan kepada penerima manfaat</li>
                            <li>Tidak memenuhi syarat dan ketentuan yang berlaku</li>
                        </ul>
                    </div>
                </div>

                <!-- Kondisi Pengembalian Dana -->
                <div class="section">
                    <h2>✅ Kondisi yang Memungkinkan Pengembalian Dana</h2>
                    <p>BMH dapat memproses refund apabila memenuhi <strong>salah satu kondisi berikut:</strong></p>

                    <h3>💸 1. Kesalahan Nominal atau Data</h3>
                    <ul>
                        <li><strong>Kesalahan dalam nominal transfer</strong> yang dapat dibuktikan dengan dokumen</li>
                        <li><strong>Salah input data donatur</strong> saat proses registrasi atau donasi</li>
                        <li><strong>Transfer ke program yang salah</strong> akibat kesalahan sistem atau user</li>
                        <li><strong>Kesalahan dalam informasi rekening</strong> yang menyebabkan dana tidak masuk dengan benar</li>
                    </ul>

                    <h3>🔄 2. Transaksi Ganda (Double Transfer)</h3>
                    <ul>
                        <li><strong>Donasi dikirimkan lebih dari satu kali</strong> untuk transaksi yang sama</li>
                        <li><strong>Error payment gateway</strong> yang menyebabkan charge berulang</li>
                        <li><strong>Multiple click</strong> saat proses checkout yang mengakibatkan transaksi ganda</li>
                        <li><strong>Timeout connection</strong> yang menyebabkan donatur melakukan pembayaran ulang</li>
                    </ul>

                    <h3>⚙️ 3. Kesalahan Teknis Sistem</h3>
                    <ul>
                        <li><strong>Kesalahan teknis pada sistem pembayaran</strong> yang menyebabkan dana tidak tercatat</li>
                        <li><strong>Server error</strong> saat proses konfirmasi pembayaran</li>
                        <li><strong>Bug atau glitch</strong> dalam sistem yang merugikan donatur</li>
                        <li><strong>Masalah integrasi payment gateway</strong> dengan sistem BMH</li>
                    </ul>

                    <h3>🚨 4. Force Majeure</h3>
                    <ul>
                        <li><strong>Keadaan kahar</strong> yang tidak dapat diprediksi sebelumnya</li>
                        <li><strong>Perubahan regulasi pemerintah</strong> yang mempengaruhi program donasi</li>
                        <li><strong>Kondisi darurat nasional</strong> yang mengharuskan penghentian program</li>
                    </ul>

                    <div class="highlight-box">
                        <h3>💡 Catatan Penting</h3>
                        <p><strong>Perubahan pikiran atau penyesalan</strong> setelah donasi berhasil dilakukan <strong>BUKAN</strong> merupakan alasan yang valid untuk pengembalian dana, kecuali dalam kondisi khusus yang dapat dipertanggungjawabkan.</p>
                    </div>
                </div>

                <!-- Timeline Proses -->
                <div class="section">
                    <h2>⏰ Timeline Proses Refund</h2>
                    
                    <div class="timeline">
                        <div class="timeline-item">
                            <div>HARI 1-2</div>
                            <div style="font-size: 10px;">Pengajuan</div>
                        </div>
                        <div class="timeline-item">
                            <div>HARI 3-7</div>
                            <div style="font-size: 10px;">Verifikasi</div>
                        </div>
                        <div class="timeline-item">
                            <div>HARI 8-10</div>
                            <div style="font-size: 10px;">Keputusan</div>
                        </div>
                        <div class="timeline-item">
                            <div>HARI 11-14</div>
                            <div style="font-size: 10px;">Pencairan</div>
                        </div>
                    </div>
                </div>

                <!-- Prosedur Pengajuan -->
                <div class="section">
                    <h2>📝 Prosedur Pengajuan Pengembalian Dana</h2>
                    <p>Untuk mengajukan pengembalian dana, donatur harus mengikuti prosedur berikut:</p>

                    <div class="process-step" data-step="1">
                        <h4>Pengajuan Permohonan</h4>
                        <p><strong>Donatur mengirimkan permohonan refund</strong> ke email khusus <strong>finance@bmh.or.id</strong> dengan menyertakan:</p>
                        <ul>
                            <li>Subject email: <strong>"PERMOHONAN REFUND - [Nama Donatur]"</strong></li>
                            <li><strong>Bukti transaksi asli</strong> (screenshot, receipt, atau dokumen pembayaran)</li>
                            <li><strong>Alasan pengajuan refund</strong> yang jelas dan detail</li>
                            <li><strong>Data pribadi lengkap</strong> sesuai yang terdaftar di sistem</li>
                            <li><strong>Nomor referensi transaksi</strong> atau Order ID</li>
                            <li><strong>Informasi rekening pengembalian</strong> (nama, nomor rekening, bank)</li>
                        </ul>
                    </div>

                    <div class="process-step" data-step="2">
                        <h4>Verifikasi Data</h4>
                        <p><strong>Tim keuangan BMH akan melakukan verifikasi data</strong> dalam waktu maksimal <strong>7 (tujuh) hari kerja</strong> meliputi:</p>
                        <ul>
                            <li><strong>Cross-check data donatur</strong> dengan database sistem</li>
                            <li><strong>Verifikasi bukti transaksi</strong> dengan record payment gateway</li>
                            <li><strong>Konfirmasi status dana</strong> (sudah disalurkan atau belum)</li>
                            <li><strong>Analisis kelayakan permohonan</strong> berdasarkan ketentuan yang berlaku</li>
                        </ul>
                    </div>

                    <div class="process-step" data-step="3">
                        <h4>Keputusan dan Notifikasi</h4>
                        <p><strong>Keputusan akan dikomunikasikan</strong> kepada donatur melalui:</p>
                        <ul>
                            <li><strong>Email resmi</strong> dengan keputusan tertulis dan alasannya</li>
                            <li><strong>WhatsApp notification</strong> untuk update status real-time</li>
                            <li><strong>Dashboard BMH</strong> dengan update status permohonan</li>
                        </ul>
                    </div>

                    <div class="process-step" data-step="4">
                        <h4>Proses Pengembalian Dana</h4>
                        <p><strong>Jika disetujui, pengembalian dana akan dilakukan:</strong></p>
                        <ul>
                            <li><strong>Ke rekening asal donasi</strong> atau rekening yang ditentukan donatur</li>
                            <li><strong>Melalui transfer bank</strong> dengan biaya admin ditanggung BMH</li>
                            <li><strong>Waktu proses 3-7 hari kerja</strong> setelah keputusan disetujui</li>
                            <li><strong>Konfirmasi berupa bukti transfer</strong> akan dikirimkan via email</li>
                        </ul>
                    </div>
                </div>

                <!-- Syarat dan Ketentuan Tambahan -->
                <div class="section">
                    <h2>📋 Ketentuan Tambahan</h2>

                    <h3>🔍 Hak BMH</h3>
                    <ul>
                        <li><strong>BMH berhak menolak permohonan refund</strong> apabila data tidak valid atau terdapat indikasi penyalahgunaan</li>
                        <li><strong>BMH berhak meminta dokumen tambahan</strong> untuk verifikasi identitas dan transaksi</li>
                        <li><strong>BMH berhak melakukan investigasi mendalam</strong> terhadap permohonan yang mencurigakan</li>
                        <li><strong>Keputusan BMH bersifat final</strong> dan tidak dapat diganggu gugat</li>
                    </ul>

                    <h3>⚠️ Batasan Tanggung Jawab</h3>
                    <ul>
                        <li><strong>BMH tidak bertanggung jawab atas keterlambatan pengembalian dana</strong> akibat kesalahan data yang diberikan oleh donatur</li>
                        <li><strong>BMH tidak bertanggung jawab</strong> atas kerugian atau dampak lain yang timbul dari proses refund</li>
                        <li><strong>Biaya administrasi bank</strong> untuk pengembalian dana dapat dikenakan sesuai ketentuan bank masing-masing</li>
                        <li><strong>BMH tidak dapat memproses refund</strong> untuk donasi yang sudah disalurkan kepada penerima manfaat</li>
                    </ul>

                    <h3>📅 Batas Waktu Pengajuan</h3>
                    <ul>
                        <li><strong>Maksimal 30 hari</strong> sejak tanggal transaksi donasi</li>
                        <li><strong>Khusus untuk kesalahan teknis:</strong> Maksimal 7 hari sejak transaksi</li>
                        <li><strong>Untuk double payment:</strong> Maksimal 14 hari sejak transaksi pertama</li>
                        <li><strong>Lewat batas waktu:</strong> Permohonan tidak dapat diproses kecuali ada alasan force majeure</li>
                    </ul>

                    <div class="warning-box">
                        <h3>🚫 Kondisi yang Tidak Dapat Direfund</h3>
                        <ul>
                            <li>Dana yang sudah disalurkan kepada penerima manfaat</li>
                            <li>Donasi yang dilakukan lebih dari 30 hari yang lalu</li>
                            <li>Perubahan pikiran tanpa alasan teknis yang valid</li>
                            <li>Permintaan refund dengan data palsu atau tidak valid</li>
                            <li>Donasi yang sudah masuk dalam laporan keuangan yang telah diaudit</li>
                        </ul>
                    </div>
                </div>

                <!-- Metode Pengembalian -->
                <div class="section">
                    <h2>💳 Metode Pengembalian Dana</h2>

                    <h3>🏦 Transfer Bank</h3>
                    <ul>
                        <li><strong>Prioritas utama:</strong> Kembali ke rekening asal pembayaran</li>
                        <li><strong>Bank yang didukung:</strong> Semua bank nasional dan BPD</li>
                        <li><strong>Waktu proses:</strong> 1-3 hari kerja untuk bank yang sama, 3-7 hari kerja untuk bank berbeda</li>
                        <li><strong>Biaya admin:</strong> Ditanggung oleh BMH untuk refund yang valid</li>
                    </ul>

                    <h3>📱 E-Wallet (Khusus Kasus Tertentu)</h3>
                    <ul>
                        <li><strong>GoPay, OVO, DANA:</strong> Untuk donasi yang berasal dari e-wallet</li>
                        <li><strong>Waktu proses:</strong> Real-time hingga 24 jam</li>
                        <li><strong>Syarat:</strong> Akun e-wallet masih aktif dan terverifikasi</li>
                    </ul>

                    <h3>💰 Cash/Tunai (Kondisi Khusus)</h3>
                    <ul>
                        <li><strong>Hanya untuk donasi cash</strong> yang dilakukan melalui agen resmi BMH</li>
                        <li><strong>Lokasi:</strong> Kantor cabang BMH terdekat</li>
                        <li><strong>Syarat:</strong> Membawa ID asli dan bukti donasi</li>
                    </ul>
                </div>

                <!-- Kontak dan Support -->
                <div class="contact-section">
                    <h3>📞 Kontak untuk Refund</h3>
                    
                    <p><strong>Tim Finance & Refund BMH</strong></p>
                    <p>📧 <strong>Email:</strong> <a href="mailto:finance@bmh.or.id">finance@bmh.or.id</a></p>
                    <p>📧 <strong>CC:</strong> <a href="mailto:sekretariat@bmh.or.id">sekretariat@bmh.or.id</a></p>
                    
                    <br>
                    
                    <p><strong>Customer Service</strong></p>
                    <p>📱 <strong>WhatsApp:</strong> <a href="https://wa.me/6281234567890">+62 812-3456-7890</a></p>
                    <p>☎️ <strong>Telepon:</strong> (021) 1234-5678</p>
                    
                    <br>
                    
                    <p><strong>Jam Operasional</strong></p>
                    <p>🕐 <strong>Senin - Jumat:</strong> 08:00 - 17:00 WIB</p>
                    <p>🕐 <strong>Sabtu:</strong> 08:00 - 12:00 WIB</p>
                    <p>❌ <strong>Minggu & Hari Libur:</strong> Tutup</p>
                    
                    <br>
                    
                    <div class="success-box" style="background: rgba(255,255,255,0.2); border-color: rgba(255,255,255,0.3);">
                        <p><strong>💡 Tips:</strong> Untuk respon lebih cepat, gunakan email dengan subject yang jelas dan sertakan semua dokumen yang diperlukan dalam satu email.</p>
                    </div>
                </div>

                <!-- Navigasi -->
                <div style="text-align: center; margin: 30px 0;">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="back-button">← Kembali ke Dashboard</a>
                    <?php else: ?>
                        <a href="index.php" class="back-button">← Kembali ke Beranda</a>
                        <a href="register.php" class="btn btn-primary" style="margin-left: 10px; padding: 12px 25px; border-radius: 25px; text-decoration: none;">Daftar Sekarang</a>
                    <?php endif; ?>
                </div>

                <!-- Footer Info -->
                <div class="document-info">
                    <p><strong>📋 Informasi Dokumen</strong></p>
                    <p>Kebijakan Pengembalian Dana (Refund Policy) - Baitul Maal Hidayatullah</p>
                    <p><strong>📅 Terakhir diperbarui:</strong> Oktober 2025</p>
                    <p><strong>📄 Versi:</strong> 2.0</p>
                    <p><strong>⚖️ Status:</strong> Berlaku untuk semua transaksi donasi melalui platform Berbagi Kebaikan</p>
                    
                    <br>
                    
                    <p style="font-size: 12px; color: #999;">
                        Dokumen ini merupakan bagian integral dari Syarat dan Ketentuan BMH.<br>
                        Dengan melakukan donasi, Anda dianggap telah membaca, memahami, dan menyetujui seluruh isi kebijakan ini.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Print functionality
        function printPolicy() {
            window.print();
        }

        // Download PDF functionality (simple implementation)
        function downloadPolicy() {
            // Create a new window with print-friendly content
            const printWindow = window.open('', '_blank');
            const content = document.querySelector('.refund-content').innerHTML;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Kebijakan Pengembalian Dana - BMH</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
                        .section { margin: 20px 0; }
                        h1, h2, h3 { color: #e74c3c; }
                        .highlight-box, .warning-box, .success-box, .info-box { 
                            padding: 15px; margin: 15px 0; border-left: 4px solid #ccc; 
                        }
                    </style>
                </head>
                <body>
                    <h1>Kebijakan Pengembalian Dana (Refund Policy)</h1>
                    <p><strong>Baitul Maal Hidayatullah - Platform Berbagi Kebaikan</strong></p>
                    <hr>
                    ${content}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Auto-highlight current section when scrolling
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.section');
            const scrollPos = window.scrollY + 100;

            sections.forEach(section => {
                const top = section.offsetTop;
                const bottom = top + section.offsetHeight;
                const h2 = section.querySelector('h2');

                if (scrollPos >= top && scrollPos <= bottom) {
                    // Add highlight effect to current section
                    section.style.borderLeftColor = '#f39c12';
                    section.style.borderLeftWidth = '6px';
                } else {
                    // Remove highlight effect
                    section.style.borderLeftColor = '#e74c3c';
                    section.style.borderLeftWidth = '4px';
                }
            });
        });

        // Add loading animation for buttons
        document.querySelectorAll('button, .back-button').forEach(button => {
            button.addEventListener('click', function() {
                if (this.classList.contains('print-button') || this.classList.contains('download-button')) {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<span style="animation: spin 1s linear infinite;">⏳</span> Processing...';
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                }
            });
        });

        // Add CSS animation for spinning
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>

</body>
</html>