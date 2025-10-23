<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat dan Ketentuan - Sedekah Subuh</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    .terms-content {
        line-height: 1.8;
        margin: 20px 0;
    }
    .terms-content h2 {
        color: #39BA87; /* hijau muda */
        border-bottom: 2px solid #39BA87; /* hijau muda */
        padding-bottom: 10px;
        margin: 30px 0 20px 0;
    }
    .terms-content h3 {
        color: #333;
        margin: 25px 0 15px 0;
    }
    .terms-content ol {
        padding-left: 20px;
    }
    .terms-content li {
        margin: 10px 0;
    }
    .terms-content ul {
        padding-left: 20px;
        list-style-type: disc;
    }
    .terms-content ul li {
        margin: 8px 0;
    }
    .highlight-box {
        background: #e7f3e7; /* hijau lembut */
        border-left: 4px solid #39BA87; /* hijau muda */
        padding: 15px;
        margin: 20px 0;
        border-radius: 0 5px 5px 0;
    }
    .important-note {
        background: #fff3cd; /* kuning lembut */
        border: 1px solid #ffeaa7; /* kuning lembut */
        padding: 15px;
        margin: 20px 0;
        border-radius: 5px;
        color: #856404; /* teks kuning gelap */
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
    .terms-header {
        text-align: center;
        margin-bottom: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #39BA87 0%, #095046 100%); /* hijau muda ke hijau tua */
        color: white;
        border-radius: 10px;
    }
    .last-updated {
        text-align: right;
        color: #666;
        font-style: italic;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="form-container" style="max-width: 900px;">
            
            <div class="terms-header">
                <h1>Syarat dan Ketentuan</h1>
                <p>Platform Sedekah Subuh - Berbagi Kebaikan</p>
            </div>

            <div class="highlight-box">
                <strong>Penting:</strong> Syarat dan Ketentuan ini mengatur penggunaan situs dan layanan donasi melalui platform Berbagi Kebaikan yang dikelola oleh Baitul Maal Hidayatullah (BMH). Dengan mengakses atau menggunakan situs ini, Anda dianggap telah membaca, memahami, dan menyetujui seluruh isi ketentuan berikut.
            </div>

            <div class="terms-content">

                <h2>1. Definisi</h2>
                <ul>
                    <li><strong>"Situs"</strong> merujuk pada <a href="https://subuh.berbagikebaikan.or.id" target="_blank">https://subuh.berbagikebaikan.or.id</a>.</li>
                    <li><strong>"Donatur"</strong> adalah individu atau lembaga yang memberikan donasi melalui situs.</li>
                    <li><strong>"Program"</strong> adalah kegiatan penggalangan dana yang diselenggarakan oleh BMH, khususnya program Sedekah Subuh.</li>
                    <li><strong>"BMH"</strong> adalah Baitul Maal Hidayatullah, lembaga amil zakat nasional yang mengelola dana donasi dan program sosial keagamaan.</li>
                </ul>

                <h2>2. Penggunaan Situs</h2>
                <p>Pengguna wajib menggunakan situs sesuai dengan hukum yang berlaku di Republik Indonesia. Segala bentuk penyalahgunaan sistem, penipuan, atau tindakan ilegal lainnya akan dilaporkan kepada pihak berwenang.</p>
                
                <h3>Larangan Penggunaan:</h3>
                <ul>
                    <li>Menggunakan situs untuk tujuan yang melanggar hukum</li>
                    <li>Memberikan data palsu atau menyesatkan</li>
                    <li>Melakukan tindakan yang dapat merusak sistem atau mengganggu pengguna lain</li>
                    <li>Menggunakan situs untuk kegiatan yang bertentangan dengan nilai-nilai Islam</li>
                </ul>

                <h2>3. Hak dan Kewajiban Donatur</h2>
                
                <h3>Kewajiban Donatur:</h3>
                <ul>
                    <li>Donatur wajib memberikan data yang benar dan valid, termasuk nama, nomor WhatsApp, email, dan provinsi.</li>
                    <li>Donatur bertanggung jawab atas kebenaran informasi yang diberikan.</li>
                    <li>Donatur wajib melengkapi proses pembayaran setelah memilih nominal donasi.</li>
                    <li>Donatur memahami bahwa donasi bersifat sukarela dan tidak mengikat untuk donasi selanjutnya.</li>
                </ul>

                <h3>Hak Donatur:</h3>
                <ul>
                    <li>Donatur berhak menerima notifikasi WhatsApp sebagai konfirmasi donasi.</li>
                    <li>Donatur berhak melihat histori donasi melalui dashboard personal.</li>
                    <li>Donatur berhak menerima laporan penyaluran dana sesuai kebijakan BMH.</li>
                    <li>Donatur berhak mengatur frekuensi pengingat donasi sesuai preferensi.</li>
                </ul>

                <div class="important-note">
                    <strong>Catatan Penting:</strong> Donasi yang telah berhasil dibayarkan tidak dapat dibatalkan atau dikembalikan, kecuali dalam kondisi khusus yang diatur dalam Kebijakan Pengembalian Dana.
                </div>

                <h2>4. Hak dan Kewajiban BMH</h2>
                
                <h3>Kewajiban BMH:</h3>
                <ul>
                    <li>BMH berkewajiban menyalurkan donasi sesuai dengan program Sedekah Subuh yang telah ditentukan.</li>
                    <li>BMH wajib menjamin keamanan data donatur dan transaksi.</li>
                    <li>BMH berkewajiban memberikan layanan notifikasi WhatsApp untuk konfirmasi donasi.</li>
                    <li>BMH wajib menyediakan sistem yang aman dan dapat diandalkan.</li>
                    <li>BMH berkewajiban melaporkan penggunaan dana sesuai dengan peraturan yang berlaku.</li>
                </ul>

                <h3>Hak BMH:</h3>
                <ul>
                    <li>BMH berhak menolak transaksi yang dianggap mencurigakan atau melanggar ketentuan hukum.</li>
                    <li>BMH berhak melakukan verifikasi identitas donatur jika diperlukan.</li>
                    <li>BMH berhak menghentikan atau membatasi akses pengguna yang melanggar ketentuan.</li>
                    <li>BMH berhak menggunakan data donatur untuk keperluan laporan internal dan komunikasi program.</li>
                </ul>

                <h2>5. Program Sedekah Subuh</h2>
                <p>Program Sedekah Subuh adalah program donasi rutin yang bertujuan untuk membiasakan umat Muslim berdonasi di waktu subuh. Program ini memiliki karakteristik:</p>
                <ul>
                    <li>Donasi dapat dilakukan dengan berbagai nominal sesuai kemampuan</li>
                    <li>Tersedia pilihan frekuensi pengingat: Setiap Subuh, 2 Hari Sekali, 3 Hari Sekali, atau Seminggu Sekali</li>
                    <li>Notifikasi WhatsApp otomatis untuk konfirmasi dan pengingat</li>
                    <li>Dana akan disalurkan untuk program-program sosial dan keagamaan BMH</li>
                </ul>

                <h2>6. Sistem Pembayaran</h2>
                <p>Situs menggunakan sistem pembayaran terintegrasi dengan iPay88/iPaymu untuk memproses transaksi donasi:</p>
                <ul>
                    <li>Pembayaran dapat dilakukan melalui Virtual Account, QRIS, atau E-Wallet</li>
                    <li>Semua transaksi dienkripsi dan aman</li>
                    <li>Konfirmasi pembayaran akan dikirim melalui WhatsApp</li>
                    <li>Status pembayaran dapat dilihat di dashboard donatur</li>
                </ul>

                <h2>7. Pengembalian Dana (Refund Policy)</h2>
                <p>Ketentuan pengembalian dana mengikuti kebijakan sebagai berikut:</p>
                <ul>
                    <li>Donasi yang telah berhasil dibayarkan umumnya tidak dapat dikembalikan</li>
                    <li>Pengembalian dana hanya dimungkinkan dalam kasus kesalahan teknis sistem</li>
                    <li>Permintaan pengembalian dana harus diajukan maksimal 3x24 jam setelah transaksi</li>
                    <li>Pengembalian dana akan diproses setelah verifikasi dan persetujuan BMH</li>
                    <li>Biaya administrasi pengembalian dana dapat dibebankan kepada donatur</li>
                </ul>

                <div class="highlight-box">
                    <strong>Prosedur Pengembalian Dana:</strong><br>
                    1. Hubungi customer service BMH melalui kontak resmi<br>
                    2. Sertakan bukti transaksi dan alasan pengembalian<br>
                    3. Tunggu proses verifikasi maksimal 7 hari kerja<br>
                    4. Dana akan dikembalikan melalui rekening yang sama dengan pembayaran
                </div>

                <h2>8. Keamanan dan Privasi</h2>
                <p>BMH berkomitmen melindungi data pribadi donatur dengan ketentuan:</p>
                <ul>
                    <li>Data pribadi donatur akan dijaga kerahasiaannya</li>
                    <li>Informasi tidak akan dibagikan kepada pihak ketiga tanpa izin, kecuali diatur oleh hukum</li>
                    <li>Data transaksi dienkripsi menggunakan standar keamanan internasional</li>
                    <li>Donatur dapat meminta penghapusan data personal sesuai ketentuan yang berlaku</li>
                    <li>Sistem dilengkapi dengan proteksi terhadap serangan siber dan kebocoran data</li>
                </ul>

                <h3>Penggunaan Data:</h3>
                <ul>
                    <li>Untuk memproses donasi dan memberikan layanan</li>
                    <li>Untuk mengirim notifikasi WhatsApp dan komunikasi program</li>
                    <li>Untuk keperluan laporan keuangan dan audit internal</li>
                    <li>Untuk keperluan hukum jika diperlukan oleh otoritas berwenang</li>
                </ul>

                <h2>9. Notifikasi WhatsApp</h2>
                <p>Situs menggunakan layanan notifikasi WhatsApp melalui StarSender API v3:</p>
                <ul>
                    <li>Notifikasi akan dikirim ke nomor WhatsApp yang didaftarkan</li>
                    <li>Jenis notifikasi: konfirmasi pendaftaran, konfirmasi donasi, pengingat donasi</li>
                    <li>Donatur dapat mengubah pengaturan notifikasi melalui dashboard</li>
                    <li>BMH tidak bertanggung jawab jika notifikasi tidak diterima karena masalah di sisi donatur</li>
                </ul>

                <h2>10. Gangguan Layanan</h2>
                <p>BMH berusaha memberikan layanan terbaik namun tidak dapat menjamin layanan bebas gangguan 100%:</p>
                <ul>
                    <li>Pemeliharaan sistem rutin dapat menyebabkan gangguan sementara</li>
                    <li>Gangguan jaringan dari penyedia layanan dapat mempengaruhi akses</li>
                    <li>BMH akan memberikan informasi jika terjadi gangguan besar</li>
                    <li>Kompensasi dapat diberikan sesuai kebijakan jika terjadi kerugian akibat gangguan sistem</li>
                </ul>

                <h2>11. Perubahan Ketentuan</h2>
                <p>BMH berhak melakukan perubahan terhadap syarat dan ketentuan ini kapan pun diperlukan dengan ketentuan:</p>
                <ul>
                    <li>Perubahan akan diumumkan melalui situs resmi minimal 7 hari sebelum berlaku</li>
                    <li>Perubahan signifikan akan diberitahukan melalui email atau WhatsApp</li>
                    <li>Perubahan berlaku sejak tanggal diumumkan kecuali ditetapkan lain</li>
                    <li>Donatur yang tidak menyetujui perubahan dapat menghentikan penggunaan layanan</li>
                </ul>

                <h2>12. Penyelesaian Sengketa</h2>
                <p>Setiap perselisihan yang timbul akan diselesaikan dengan tahapan:</p>
                <ol>
                    <li><strong>Musyawarah:</strong> Penyelesaian secara kekeluargaan melalui komunikasi langsung</li>
                    <li><strong>Mediasi:</strong> Melibatkan pihak ketiga yang netral jika musyawarah tidak berhasil</li>
                    <li><strong>Jalur Hukum:</strong> Melalui pengadilan sesuai peraturan perundang-undangan Indonesia</li>
                </ol>

                <h2>13. Hukum yang Berlaku</h2>
                <p>Syarat dan ketentuan ini tunduk pada:</p>
                <ul>
                    <li>Hukum yang berlaku di Republik Indonesia</li>
                    <li>Peraturan tentang lembaga amil zakat</li>
                    <li>Undang-undang tentang transaksi elektronik</li>
                    <li>Peraturan tentang perlindungan data pribadi</li>
                    <li>Ketentuan syariah Islam yang tidak bertentangan dengan hukum nasional</li>
                </ul>

                <div class="important-note">
                    <strong>Disclaimer:</strong> BMH tidak bertanggung jawab atas kerugian yang timbul akibat kesalahan pengguna, gangguan teknis di luar kendali BMH, atau force majeure. Tanggung jawab BMH terbatas pada nilai donasi yang diterima.
                </div>

                <h2>14. Kontak dan Informasi</h2>
                <p>Untuk pertanyaan, keluhan, atau informasi lebih lanjut mengenai syarat dan ketentuan ini, donatur dapat menghubungi:</p>
                
                <div class="highlight-box">
                    <strong>Baitul Maal Hidayatullah (BMH)</strong><br>
                    Website: <a href="https://bmh.or.id" target="_blank">https://bmh.or.id</a><br>
                    Email: info@bmh.or.id<br>
                    Telepon: (021) 1234-5678<br>
                    WhatsApp: +62 812-3456-7890<br>
                    <br>
                    <strong>Platform Sedekah Subuh:</strong><br>
                    Website: <a href="https://subuh.berbagikebaikan.or.id" target="_blank">https://subuh.berbagikebaikan.or.id</a><br>
                    Email: subuh@berbagikebaikan.or.id
                </div>

            </div>

            <div class="last-updated">
                Dokumen ini terakhir diperbarui pada <strong>Oktober 2025</strong>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="back-button">← Kembali ke Dashboard</a>
                <?php else: ?>
                    <a href="index.php" class="back-button">← Kembali ke Beranda</a>
                    <a href="register.php" class="btn btn-primary" style="margin-left: 10px;">Daftar Sekarang</a>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <script>
        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Print functionality
        function printTerms() {
            window.print();
        }

        // Add print button if needed
        if (window.location.search.includes('print=1')) {
            const printBtn = document.createElement('button');
            printBtn.innerHTML = '🖨️ Cetak Dokumen';
            printBtn.className = 'btn btn-secondary';
            printBtn.onclick = printTerms;
            printBtn.style.margin = '20px 10px';
            document.querySelector('.form-container').appendChild(printBtn);
        }
    </script>

</body>
</html>