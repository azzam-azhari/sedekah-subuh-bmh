<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Pertanyaan yang Sering Diajukan - Sedekah Subuh</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    .faq-content {
        line-height: 1.6;
        margin: 20px 0;
    }
    .faq-header {
        text-align: center;
        margin-bottom: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #39BA87 0%, #095046 100%); /* hijau muda ke hijau tua */
        color: white;
        border-radius: 10px;
    }
    .faq-search {
        margin: 20px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }
    .faq-search input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 25px;
        font-size: 16px;
        background: white;
    }
    .faq-search input:focus {
        outline: none;
        border-color: #39BA87; /* hijau muda */
        box-shadow: 0 0 0 3px rgba(57, 186, 135, 0.1); /* hijau muda transparan */
    }
    .faq-item {
        margin: 15px 0;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
    }
    .faq-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #39BA87; /* hijau muda */
    }
    .faq-question {
        padding: 20px;
        background: #f8f9fa;
        cursor: pointer;
        font-weight: 600;
        color: #333;
        border: none;
        width: 100%;
        text-align: left;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }
    .faq-question:hover {
        background: #39BA87; /* hijau muda */
        color: white;
    }
    .faq-question.active {
        background: #39BA87; /* hijau muda */
        color: white;
    }
    .faq-toggle {
        font-size: 20px;
        font-weight: bold;
        transition: transform 0.3s ease;
    }
    .faq-question.active .faq-toggle {
        transform: rotate(45deg);
    }
    .faq-answer {
        padding: 0 20px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
    }
    .faq-answer.active {
        max-height: 500px;
        padding: 20px;
    }
    .faq-answer p {
        margin: 0 0 15px 0;
        color: #555;
        line-height: 1.7;
    }
    .faq-answer ul, .faq-answer ol {
        margin: 10px 0;
        padding-left: 20px;
    }
    .faq-answer li {
        margin: 8px 0;
        color: #555;
    }
    .contact-box {
        background: #e7f3e7; /* hijau lembut */
        border-left: 4px solid #39BA87; /* hijau muda */
        padding: 20px;
        margin: 30px 0;
        border-radius: 0 8px 8px 0;
    }
    .contact-box h3 {
        color: #095046; /* hijau tua */
        margin: 0 0 15px 0;
    }
    .back-button {
        display: inline-block;
        margin: 20px 0;
        padding: 10px 20px;
        background: #095046; /* hijau tua */
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background-color 0.3s;
    }
    .back-button:hover {
        background: #073e36; /* hijau tua lebih gelap */
        text-decoration: none;
        color: white;
    }
    .no-results {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-style: italic;
    }
    .category-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 20px 0;
        justify-content: center;
    }
    .filter-btn {
        padding: 8px 16px;
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    .filter-btn:hover, .filter-btn.active {
        background: #39BA87; /* hijau muda */
        color: white;
        border-color: #39BA87; /* hijau muda */
    }
    .faq-stats {
        display: flex;
        justify-content: space-around;
        margin: 20px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 14px;
        color: #666;
    }
    @media (max-width: 768px) {
        .faq-question {
            padding: 15px;
            font-size: 15px;
        }
        .faq-answer.active {
            padding: 15px;
        }
        .category-filter {
            justify-content: flex-start;
        }
        .faq-stats {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 900px;">
            
            <div class="faq-header">
                <h1>💬 Frequently Asked Questions (FAQ)</h1>
                <p>Pertanyaan yang Sering Diajukan tentang Platform Sedekah Subuh</p>
            </div>

            <!-- Search Box -->
            <div class="faq-search">
                <input type="text" id="faq-search" placeholder="🔍 Cari pertanyaan atau topik yang Anda butuhkan..." autocomplete="off">
            </div>

            <!-- Category Filter -->
            <div class="category-filter">
                <button class="filter-btn active" data-category="all">🌟 Semua</button>
                <button class="filter-btn" data-category="general">ℹ️ Umum</button>
                <button class="filter-btn" data-category="donation">💰 Donasi</button>
                <button class="filter-btn" data-category="payment">💳 Pembayaran</button>
                <button class="filter-btn" data-category="technical">⚙️ Teknis</button>
                <button class="filter-btn" data-category="privacy">🔒 Privasi</button>
            </div>

            <!-- FAQ Stats -->
            <div class="faq-stats">
                <div>📊 Total FAQ: <strong id="total-faq">12</strong></div>
                <div>👁️ Ditampilkan: <strong id="visible-faq">12</strong></div>
                <div>🕒 Update: <strong>Oktober 2025</strong></div>
            </div>

            <div class="faq-content" id="faq-container">

                <!-- FAQ 1 -->
                <div class="faq-item" data-category="general">
                    <button class="faq-question">
                        <span>1. Apa itu Baitul Maal Hidayatullah (BMH)?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p><strong>BMH adalah lembaga amil zakat nasional resmi</strong> yang memiliki izin dari Kementerian Agama Republik Indonesia. Kami berkomitmen untuk menyalurkan zakat, infak, sedekah, dan wakaf (ZISWAF) secara amanah, transparan, dan profesional untuk pemberdayaan umat.</p>
                        
                        <p><strong>Visi BMH:</strong> Menjadi lembaga terdepan dalam pengelolaan ZISWAF untuk kesejahteraan umat.</p>
                        
                        <p><strong>Misi BMH:</strong></p>
                        <ul>
                            <li>Mengelola dana ZISWAF secara profesional dan amanah</li>
                            <li>Memberdayakan masyarakat melalui program-program sosial</li>
                            <li>Menyebarkan nilai-nilai kebaikan dan gotong royong</li>
                            <li>Membangun ekosistem kebaikan yang berkelanjutan</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item" data-category="general">
                    <button class="faq-question">
                        <span>2. Apa itu program Sedekah Subuh?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p><strong>Sedekah Subuh adalah program rutin BMH</strong> yang mengajak masyarakat untuk berbagi setiap waktu subuh. Program ini bertujuan menumbuhkan kebiasaan kebaikan setiap hari dan membantu mereka yang membutuhkan.</p>
                        
                        <p><strong>Keistimewaan Program:</strong></p>
                        <ul>
                            <li>🌅 <strong>Waktu Berkah:</strong> Subuh adalah waktu yang penuh berkah dalam Islam</li>
                            <li>🔄 <strong>Rutin & Konsisten:</strong> Membangun kebiasaan berbagi setiap hari</li>
                            <li>📱 <strong>Notifikasi WhatsApp:</strong> Pengingat dan konfirmasi otomatis</li>
                            <li>💰 <strong>Nominal Fleksibel:</strong> Mulai dari nominal yang terjangkau</li>
                            <li>📊 <strong>Laporan Transparan:</strong> Laporan penyaluran dana berkala</li>
                        </ul>
                        
                        <p><strong>Pilihan Frekuensi:</strong></p>
                        <ul>
                            <li>Setiap Subuh (harian)</li>
                            <li>2 Hari Sekali</li>
                            <li>3 Hari Sekali</li>
                            <li>Seminggu Sekali</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item" data-category="donation">
                    <button class="faq-question">
                        <span>3. Bagaimana cara berdonasi melalui situs Berbagi Kebaikan?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Berdonasi melalui platform kami sangat mudah dan aman. Berikut langkah-langkahnya:</p>
                        
                        <p><strong>📝 Langkah Pendaftaran:</strong></p>
                        <ol>
                            <li>Kunjungi <a href="https://subuh.berbagikebaikan.or.id" target="_blank" style="color: #667eea;">https://subuh.berbagikebaikan.or.id</a></li>
                            <li>Klik "Daftar Sekarang" untuk membuat akun</li>
                            <li>Isi data diri dengan lengkap dan benar</li>
                            <li>Pilih frekuensi pengingat donasi sesuai preferensi</li>
                            <li>Setujui Syarat dan Ketentuan yang berlaku</li>
                        </ol>
                        
                        <p><strong>💰 Langkah Donasi:</strong></p>
                        <ol>
                            <li>Login ke dashboard Anda</li>
                            <li>Masukkan nominal donasi yang diinginkan (minimal Rp 1.000)</li>
                            <li>Klik "Donasi Sekarang"</li>
                            <li>Pilih metode pembayaran yang tersedia</li>
                            <li>Lakukan pembayaran sesuai instruksi</li>
                            <li>Konfirmasi WhatsApp akan dikirim otomatis</li>
                        </ol>
                        
                        <p><strong>📱 Fitur Notifikasi:</strong> Anda akan menerima notifikasi WhatsApp segera setelah donasi tercatat dan konfirmasi setelah pembayaran berhasil.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item" data-category="payment">
                    <button class="faq-question">
                        <span>4. Metode pembayaran apa yang tersedia?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>BMH bekerja sama dengan <strong>iPaymu</strong> sebagai payment gateway resmi untuk menyediakan berbagai metode pembayaran yang aman dan mudah:</p>
                        
                        <p><strong>💳 Virtual Account (VA):</strong></p>
                        <ul>
                            <li>BCA Virtual Account</li>
                            <li>Mandiri Virtual Account</li>
                            <li>BRI Virtual Account</li>
                            <li>BNI Virtual Account</li>
                            <li>Bank lainnya yang bekerjasama dengan iPaymu</li>
                        </ul>
                        
                        <p><strong>📱 E-Wallet:</strong></p>
                        <ul>
                            <li>GoPay</li>
                            <li>OVO</li>
                            <li>DANA</li>
                            <li>LinkAja</li>
                            <li>ShopeePay</li>
                        </ul>
                        
                        <p><strong>🏪 QRIS:</strong></p>
                        <ul>
                            <li>Scan QR Code dengan aplikasi mobile banking</li>
                            <li>Scan dengan aplikasi e-wallet favorit Anda</li>
                            <li>Pembayaran instan dan otomatis terkonfirmasi</li>
                        </ul>
                        
                        <p><strong>🔒 Keamanan Pembayaran:</strong> Semua transaksi dienkripsi dan menggunakan protokol keamanan internasional. Data kartu atau rekening Anda tidak disimpan di server kami.</p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item" data-category="general">
                    <button class="faq-question">
                        <span>5. Apakah saya akan menerima laporan penyaluran donasi?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p><strong>Ya, BMH berkomitmen untuk transparansi penuh</strong> dalam pengelolaan dan penyaluran dana donasi Anda.</p>
                        
                        <p><strong>📊 Jenis Laporan:</strong></p>
                        <ul>
                            <li><strong>Laporan Individual:</strong> Histori donasi personal di dashboard</li>
                            <li><strong>Laporan Program:</strong> Penyaluran dana Sedekah Subuh secara keseluruhan</li>
                            <li><strong>Laporan Keuangan:</strong> Audited financial report BMH</li>
                            <li><strong>Impact Report:</strong> Dampak program terhadap penerima manfaat</li>
                        </ul>
                        
                        <p><strong>📅 Frekuensi Laporan:</strong></p>
                        <ul>
                            <li>Real-time: Status donasi di dashboard</li>
                            <li>Bulanan: Newsletter program dan pencapaian</li>
                            <li>Triwulanan: Laporan keuangan dan penyaluran</li>
                            <li>Tahunan: Laporan impact dan sustainability</li>
                        </ul>
                        
                        <p><strong>📧 Kanal Distribusi:</strong> Email, WhatsApp, website resmi BMH, dan media sosial resmi.</p>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item" data-category="technical">
                    <button class="faq-question">
                        <span>6. Bagaimana jika terjadi kesalahan transaksi atau double transfer?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>BMH memahami bahwa kesalahan teknis dapat terjadi. Kami menyediakan prosedur yang jelas untuk penanganan masalah transaksi:</p>
                        
                        <p><strong>🚨 Jenis Kesalahan yang Ditangani:</strong></p>
                        <ul>
                            <li>Double payment (pembayaran ganda)</li>
                            <li>Nominal transfer yang salah</li>
                            <li>Gagal bayar tapi saldo terpotong</li>
                            <li>Transfer ke rekening yang salah</li>
                            <li>Error sistem saat proses pembayaran</li>
                        </ul>
                        
                        <p><strong>📞 Cara Melaporkan:</strong></p>
                        <ol>
                            <li><strong>Email:</strong> sekretariat@bmh.or.id dengan subjek "ERROR TRANSAKSI"</li>
                            <li><strong>WhatsApp:</strong> +62 812-3456-7890 (Customer Service BMH)</li>
                            <li><strong>Website:</strong> Form kontak di situs resmi BMH</li>
                        </ol>
                        
                        <p><strong>📋 Informasi yang Diperlukan:</strong></p>
                        <ul>
                            <li>Nama lengkap dan email terdaftar</li>
                            <li>Nomor referensi transaksi</li>
                            <li>Screenshot bukti pembayaran</li>
                            <li>Deskripsi detail masalah yang terjadi</li>
                            <li>Nominal yang seharusnya dan yang terbayar</li>
                        </ul>
                        
                        <p><strong>⏰ Timeline Penanganan:</strong></p>
                        <ul>
                            <li><strong>Response awal:</strong> Maksimal 1x24 jam</li>
                            <li><strong>Investigasi:</strong> 3-5 hari kerja</li>
                            <li><strong>Pengembalian dana:</strong> 7-14 hari kerja setelah verifikasi</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 7 -->
                <div class="faq-item" data-category="donation">
                    <button class="faq-question">
                        <span>7. Apakah donasi saya bisa dibatalkan?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Mengingat <strong>donasi bersifat sukarela dan amal ibadah</strong>, kebijakan pembatalan mengikuti prinsip-prinsip berikut:</p>
                        
                        <p><strong>❌ Tidak Dapat Dibatalkan:</strong></p>
                        <ul>
                            <li>Donasi yang sudah berhasil dibayar dan dikonfirmasi</li>
                            <li>Dana yang sudah masuk ke rekening program BMH</li>
                            <li>Donasi yang sudah mulai proses penyaluran</li>
                            <li>Perubahan pikiran setelah donasi berhasil</li>
                        </ul>
                        
                        <p><strong>✅ Dapat Dibatalkan/Dikembalikan:</strong></p>
                        <ul>
                            <li><strong>Kesalahan teknis sistem</strong> yang dapat dibuktikan</li>
                            <li><strong>Double payment</strong> akibat error payment gateway</li>
                            <li><strong>Pembayaran tidak sengaja</strong> dengan bukti yang kuat</li>
                            <li><strong>Force majeure</strong> sesuai hukum yang berlaku</li>
                        </ul>
                        
                        <p><strong>⚖️ Prosedur Khusus:</strong></p>
                        <ol>
                            <li>Ajukan permohonan dalam <strong>3x24 jam</strong> setelah transaksi</li>
                            <li>Sertakan bukti dan alasan yang kuat</li>
                            <li>Menunggu review tim legal BMH</li>
                            <li>Keputusan BMH bersifat final</li>
                        </ol>
                        
                        <p><strong>💡 Tips:</strong> Pastikan nominal dan program donasi sudah benar sebelum melakukan pembayaran.</p>
                    </div>
                </div>

                <!-- FAQ 8 -->
                <div class="faq-item" data-category="privacy">
                    <button class="faq-question">
                        <span>8. Apakah data saya aman?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p><strong>BMH menjamin kerahasiaan dan keamanan data pribadi Anda</strong> dengan standar keamanan internasional.</p>
                        
                        <p><strong>🔒 Teknologi Keamanan:</strong></p>
                        <ul>
                            <li><strong>SSL Certificate:</strong> Enkripsi 256-bit untuk semua data</li>
                            <li><strong>Secure Server:</strong> Server dengan firewall dan proteksi berlapis</li>
                            <li><strong>Data Encryption:</strong> Data sensitif dienkripsi saat disimpan</li>
                            <li><strong>Access Control:</strong> Akses terbatas hanya untuk staff authorized</li>
                            <li><strong>Regular Backup:</strong> Backup otomatis dan secure storage</li>
                        </ul>
                        
                        <p><strong>👥 Kebijakan Privasi:</strong></p>
                        <ul>
                            <li>Data tidak dibagikan kepada pihak ketiga tanpa izin</li>
                            <li>Penggunaan data hanya untuk keperluan program dan komunikasi</li>
                            <li>Hak donatur untuk meminta penghapusan data</li>
                            <li>Compliance dengan regulasi perlindungan data Indonesia</li>
                        </ul>
                        
                        <p><strong>📱 Data yang Kami Kumpulkan:</strong></p>
                        <ul>
                            <li><strong>Data Personal:</strong> Nama, email, nomor WhatsApp, provinsi</li>
                            <li><strong>Data Transaksi:</strong> History donasi, metode pembayaran</li>
                            <li><strong>Data Preferensi:</strong> Frekuensi notifikasi, program favorit</li>
                            <li><strong>Data Teknis:</strong> IP address, browser info (untuk keamanan)</li>
                        </ul>
                        
                        <p><strong>🛡️ Hak Anda:</strong></p>
                        <ul>
                            <li>Mengakses data pribadi yang kami simpan</li>
                            <li>Memperbarui informasi yang tidak akurat</li>
                            <li>Meminta penghapusan data (dengan syarat tertentu)</li>
                            <li>Opt-out dari komunikasi marketing</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 9 -->
                <div class="faq-item" data-category="technical">
                    <button class="faq-question">
                        <span>9. Mengapa saya tidak menerima notifikasi WhatsApp?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Notifikasi WhatsApp menggunakan <strong>StarSender API v3</strong> yang sangat reliable. Jika Anda tidak menerima notifikasi, berikut troubleshooting-nya:</p>
                        
                        <p><strong>🔍 Penyebab Umum:</strong></p>
                        <ul>
                            <li><strong>Nomor WhatsApp salah:</strong> Periksa nomor di profil Anda</li>
                            <li><strong>WhatsApp tidak aktif:</strong> Pastikan WhatsApp terpasang dan aktif</li>
                            <li><strong>Blokir pesan bisnis:</strong> Cek pengaturan privasi WhatsApp</li>
                            <li><strong>Masuk folder spam:</strong> Cek pesan yang diarsipkan</li>
                            <li><strong>Nomor tidak terverifikasi:</strong> Nomor harus terdaftar di WhatsApp</li>
                        </ul>
                        
                        <p><strong>✅ Solusi:</strong></p>
                        <ol>
                            <li><strong>Cek Format Nomor:</strong> Pastikan format 08xxx atau 62xxx</li>
                            <li><strong>Update Profil:</strong> Perbarui nomor WhatsApp di dashboard</li>
                            <li><strong>Pengaturan Privasi:</strong> Izinkan pesan dari nomor tidak dikenal</li>
                            <li><strong>Restart WhatsApp:</strong> Tutup dan buka kembali aplikasi</li>
                            <li><strong>Test Notification:</strong> Hubungi CS untuk test kirim ulang</li>
                        </ol>
                        
                        <p><strong>📞 Jika Masih Bermasalah:</strong></p>
                        <ul>
                            <li>WhatsApp Customer Service: +62 812-3456-7890</li>
                            <li>Email: subuh@berbagikebaikan.or.id</li>
                            <li>Sertakan screenshot dan nomor WhatsApp Anda</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ 10 -->
                <div class="faq-item" data-category="donation">
                    <button class="faq-question">
                        <span>10. Berapa minimal dan maksimal donasi yang bisa saya berikan?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Program Sedekah Subuh dirancang untuk <strong>memudahkan semua kalangan</strong> berpartisipasi sesuai kemampuan masing-masing.</p>
                        
                        <p><strong>💰 Limit Donasi:</strong></p>
                        <ul>
                            <li><strong>Minimal per transaksi:</strong> Rp 1.000</li>
                            <li><strong>Maksimal per transaksi:</strong> Rp 50.000.000</li>
                            <li><strong>Maksimal per hari:</strong> Tidak terbatas</li>
                            <li><strong>Maksimal per bulan:</strong> Tidak terbatas</li>
                        </ul>
                        
                        <p><strong>💡 Rekomendasi Nominal:</strong></p>
                        <ul>
                            <li><strong>Pemula:</strong> Rp 2.000 - Rp 5.000 per hari</li>
                            <li><strong>Reguler:</strong> Rp 10.000 - Rp 25.000 per hari</li>
                            <li><strong>Premium:</strong> Rp 50.000 - Rp 100.000 per hari</li>
                            <li><strong>Corporate:</strong> Sesuai kebijakan perusahaan</li>
                        </ul>
                        
                        <p><strong>🎯 Tips Berdonasi:</strong></p>
                        <ul>
                            <li>Mulai dengan nominal kecil tapi konsisten</li>
                            <li>Sesuaikan dengan kemampuan finansial</li>
                            <li>Tingkatkan nominal secara bertahap</li>
                            <li>Konsistensi lebih penting dari nominal besar</li>
                        </ul>
                        
                        <p><strong>📊 Dampak Donasi:</strong> Rp 5.000/hari = Rp 150.000/bulan dapat membantu 1 keluarga untuk kebutuhan sembako dasar.</p>
                    </div>
                </div>

                <!-- FAQ 11 -->
                <div class="faq-item" data-category="technical">
                    <button class="faq-question">
                        <span>11. Bagaimana cara mengubah frekuensi pengingat donasi?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Anda dapat <strong>mengubah frekuensi pengingat donasi</strong> sesuai preferensi dan kemampuan Anda kapan saja.</p>
                        
                        <p><strong>🔧 Cara Mengubah:</strong></p>
                        <ol>
                            <li>Login ke dashboard Sedekah Subuh</li>
                            <li>Klik pada bagian "Informasi Akun"</li>
                            <li>Edit field "Pengulangan Donasi"</li>
                            <li>Pilih frekuensi baru yang diinginkan</li>
                            <li>Klik "Simpan Perubahan"</li>
                        </ol>
                        
                        <p><strong>⏰ Pilihan Frekuensi:</strong></p>
                        <ul>
                            <li><strong>Setiap Subuh:</strong> Pengingat harian (ideal untuk konsistensi maksimal)</li>
                            <li><strong>2 Hari Sekali:</strong> Pengingat setiap 2 hari</li>
                            <li><strong>3 Hari Sekali:</strong> Pengingat setiap 3 hari</li>
                            <li><strong>Seminggu Sekali:</strong> Pengingat mingguan (cocok untuk pemula)</li>
                        </ul>
                        
                        <p><strong>📱 Notifikasi Pengingat:</strong></p>
                        <ul>
                            <li>WhatsApp reminder sesuai jadwal yang dipilih</li>
                            <li>Waktu pengiriman: 05:30 WIB (waktu subuh)</li>
                            <li>Isi: Pengingat lembut untuk berdonasi</li>
                            <li>Link langsung ke dashboard untuk donasi</li>
                        </ul>
                        
                        <p><strong>💡 Catatan:</strong> Perubahan frekuensi akan berlaku untuk pengingat berikutnya. Anda tetap bisa berdonasi kapan saja tanpa menunggu pengingat.</p>
                    </div>
                </div>

                <!-- FAQ 12 -->
                <div class="faq-item" data-category="general">
                    <button class="faq-question">
                        <span>12. Kemana dana donasi saya disalurkan?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Dana Sedekah Subuh disalurkan untuk <strong>program-program pemberdayaan umat</strong> yang telah teruji dampaknya bagi masyarakat.</p>
                        
                        <p><strong>🎯 Program Penyaluran:</strong></p>
                        <ul>
                            <li><strong>Bantuan Pangan (40%):</strong> Sembako untuk keluarga prasejahtera</li>
                            <li><strong>Pendidikan (25%):</strong> Beasiswa, sarana belajar, sekolah gratis</li>
                            <li><strong>Kesehatan (20%):</strong> Pengobatan gratis, posyandu, klinik dhuafa</li>
                            <li><strong>Pemberdayaan Ekonomi (10%):</strong> Modal usaha kecil, pelatihan keterampilan</li>
                            <li><strong>Dakwah & Sosial (5%):</strong> Pembangunan masjid, kegiatan keagamaan</li>
                        </ul>
                        
                        <p><strong>🌍 Wilayah Penyaluran:</strong></p>
                        <ul>
                            <li><strong>Prioritas Utama:</strong> Daerah dengan tingkat kemiskinan tinggi</li>
                            <li><strong>Wilayah Bencana:</strong> Bantuan darurat saat terjadi bencana</li>
                            <li><strong>Daerah Terpencil:</strong> Area yang sulit dijangkau layanan publik</li>
                            <li><strong>Perkotaan:</strong> Komunitas marginal di wilayah urban</li>
                        </ul>
                        
                        <p><strong>📊 Transparansi Penyaluran:</strong></p>
                        <ul>
                            <li>Laporan penyaluran bulanan dengan foto dan data penerima</li>
                            <li>Financial audit oleh auditor independen</li>
                            <li>Visit program untuk donatur (sesuai jadwal yang ditentukan)</li>
                            <li>Story impact di media sosial dan website resmi</li>
                        </ul>
                        
                        <p><strong>🤝 Mitra Penyaluran:</strong> BMH bekerjasama dengan LSM lokal, pemerintah daerah, dan lembaga swadaya masyarakat untuk memastikan tepat sasaran.</p>
                    </div>
                </div>

            </div>

            <div class="no-results" id="no-results" style="display: none;">
                <h3>🔍 Tidak ada hasil yang ditemukan</h3>
                <p>Coba gunakan kata kunci yang berbeda atau hubungi customer service kami untuk bantuan lebih lanjut.</p>
            </div>

            <div class="contact-box">
                <h3>💬 Masih ada pertanyaan lain?</h3>
                <p><strong>Tim Customer Service BMH siap membantu Anda!</strong></p>
                
                <p><strong>📞 Kontak Kami:</strong></p>
                <ul>
                    <li><strong>WhatsApp:</strong> +62 812-3456-7890 (24/7)</li>
                    <li><strong>Email:</strong> sekretariat@bmh.or.id</li>
                    <li><strong>Website:</strong> <a href="https://bmh.or.id" target="_blank" style="color: #667eea;">https://bmh.or.id</a></li>
                </ul>
                
                <p><strong>🕐 Jam Operasional:</strong></p>
                <ul>
                    <li><strong>WhatsApp:</strong> 24 jam (response time: 1-3 jam)</li>
                    <li><strong>Email:</strong> Senin-Jumat, 08:00-17:00 WIB</li>
                    <li><strong>Telepon:</strong> Senin-Jumat, 08:00-16:00 WIB</li>
                </ul>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="back-button">← Kembali ke Dashboard</a>
                <?php else: ?>
                    <a href="index.php" class="back-button">← Kembali ke Beranda</a>
                    <a href="register.php" class="btn btn-primary" style="margin-left: 10px;">Daftar Sekarang</a>
                <?php endif; ?>
            </div>

            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 14px; color: #666;">
                Terima kasih atas kepercayaan Anda untuk terus berbagi kebaikan bersama BMH 🤝
            </div>

        </div>
    </div>

    <script>
        // FAQ Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const faqQuestions = document.querySelectorAll('.faq-question');
            const searchInput = document.getElementById('faq-search');
            const filterButtons = document.querySelectorAll('.filter-btn');
            const faqItems = document.querySelectorAll('.faq-item');
            const noResults = document.getElementById('no-results');
            const totalFaqElement = document.getElementById('total-faq');
            const visibleFaqElement = document.getElementById('visible-faq');

            // Toggle FAQ answers
            faqQuestions.forEach(question => {
                question.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    const isActive = this.classList.contains('active');
                    
                    // Close all other FAQs
                    faqQuestions.forEach(q => {
                        q.classList.remove('active');
                        q.nextElementSibling.classList.remove('active');
                    });
                    
                    // Toggle current FAQ
                    if (!isActive) {
                        this.classList.add('active');
                        answer.classList.add('active');
                    }
                });
            });

            // Search functionality
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                filterFAQs(searchTerm, getActiveCategory());
            });

            // Category filter functionality
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active filter button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const category = this.getAttribute('data-category');
                    const searchTerm = searchInput.value.toLowerCase();
                    filterFAQs(searchTerm, category);
                });
            });

            function getActiveCategory() {
                const activeButton = document.querySelector('.filter-btn.active');
                return activeButton ? activeButton.getAttribute('data-category') : 'all';
            }

            function filterFAQs(searchTerm, category) {
                let visibleCount = 0;
                
                faqItems.forEach(item => {
                    const question = item.querySelector('.faq-question span').textContent.toLowerCase();
                    const answer = item.querySelector('.faq-answer').textContent.toLowerCase();
                    const itemCategory = item.getAttribute('data-category');
                    
                    const matchesSearch = question.includes(searchTerm) || answer.includes(searchTerm);
                    const matchesCategory = category === 'all' || itemCategory === category;
                    
                    if (matchesSearch && matchesCategory) {
                        item.style.display = 'block';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                        // Close FAQ if hidden
                        const question = item.querySelector('.faq-question');
                        const answer = item.querySelector('.faq-answer');
                        question.classList.remove('active');
                        answer.classList.remove('active');
                    }
                });

                // Update stats
                visibleFaqElement.textContent = visibleCount;
                
                // Show/hide no results message
                if (visibleCount === 0) {
                    noResults.style.display = 'block';
                } else {
                    noResults.style.display = 'none';
                }
            }

            // Initialize stats
            totalFaqElement.textContent = faqItems.length;
            visibleFaqElement.textContent = faqItems.length;

            // Smooth scroll for internal links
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

            // Auto-expand FAQ from URL hash
            if (window.location.hash) {
                const targetFaq = document.querySelector(window.location.hash);
                if (targetFaq && targetFaq.classList.contains('faq-item')) {
                    const question = targetFaq.querySelector('.faq-question');
                    const answer = targetFaq.querySelector('.faq-answer');
                    question.classList.add('active');
                    answer.classList.add('active');
                    
                    setTimeout(() => {
                        targetFaq.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300);
                }
            }
        });

        // Print functionality
        function printFAQ() {
            window.print();
        }

        // Share FAQ functionality
        function shareFAQ() {
            if (navigator.share) {
                navigator.share({
                    title: 'FAQ - Sedekah Subuh',
                    text: 'Pertanyaan yang sering diajukan tentang program Sedekah Subuh',
                    url: window.location.href
                });
            } else {
                // Fallback: copy URL to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Link FAQ telah disalin ke clipboard!');
                });
            }
        }
    </script>

</body>
</html>