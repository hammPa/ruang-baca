<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->books() as $book) {
            Buku::query()->firstOrCreate(
                ['judul' => $book['judul']],
                $book,
            );
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function books(): array
    {
        $tersedia = Buku::STATUS_TERSEDIA;
        $tidakTersedia = Buku::STATUS_TIDAK_TERSEDIA;

        return [
            // Pemrograman
            [
                'judul' => 'Logika dan Algoritma: Fondasi Berpikir Komputasional',
                'pengarang' => 'Raka Pramudita',
                'kategori' => 'Pemrograman',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini mengajak pembaca membangun cara berpikir komputasional sebelum menyentuh bahasa pemrograman apa pun. Pembahasan dimulai dari cara memecah persoalan menjadi langkah kecil, menyusun pseudocode, hingga membaca alur kendali dan struktur data dasar. Setiap bab dilengkapi contoh soal yang dikerjakan bertahap, latihan mandiri, dan catatan kesalahan yang sering dialami pemula. Cocok bagi mahasiswa semester awal maupun pembelajar mandiri yang ingin memiliki dasar logika yang kuat untuk mempelajari pemrograman web, analisis data, atau rekayasa perangkat lunak.',
            ],
            [
                'judul' => 'Menulis Kode yang Mudah Dirawat',
                'pengarang' => 'Sinta Maharani',
                'kategori' => 'Pemrograman',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Kode yang baik bukan hanya berjalan, tetapi juga mudah dipahami dan diubah oleh orang lain di kemudian hari. Buku ini membahas penamaan yang jelas, pemisahan tanggung jawab, penulisan fungsi yang ringkas, serta pentingnya pengujian otomatis dalam pekerjaan sehari-hari seorang pengembang. Penulis mengajak pembaca mengenali tanda-tanda kode yang rapuh, melakukan refaktor secara aman, dan menulis dokumentasi secukupnya tanpa membebani tim. Studi kasus diambil dari proyek aplikasi web berskala kecil hingga menengah agar mudah diterapkan oleh mahasiswa dan pengembang pemula.',
            ],
            [
                'judul' => 'Pengantar Kecerdasan Buatan Terapan',
                'pengarang' => 'Bagas Nurwanto',
                'kategori' => 'Pemrograman',
                'status_ketersediaan' => $tidakTersedia,
                'abstrak' => 'Buku ini memperkenalkan gagasan dasar kecerdasan buatan melalui pendekatan yang praktis dan tidak berlebihan. Pembaca diajak memahami cara mesin belajar dari data, perbedaan pembelajaran terbimbing dan tak terbimbing, serta cara menilai apakah sebuah model benar-benar berguna. Pembahasan mencakup contoh penerapan di bidang layanan publik, pendidikan, dan usaha kecil, disertai catatan tentang bias data dan tanggung jawab etis. Tidak diperlukan latar belakang matematika lanjutan karena setiap konsep dijelaskan dengan analogi dan studi kasus yang dekat dengan keseharian.',
            ],
            [
                'judul' => 'Basis Data Relasional: Perancangan hingga Optimasi',
                'pengarang' => 'Dewi Anggraeni',
                'kategori' => 'Pemrograman',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini menuntun pembaca merancang basis data relasional dari kebutuhan nyata hingga menjadi skema yang siap digunakan. Pembahasan mencakup pemodelan entitas dan relasi, normalisasi, penulisan query SQL, transaksi, indeks, serta teknik membaca rencana eksekusi untuk memperbaiki query yang lambat. Penulis menggunakan MariaDB dan MySQL sebagai lingkungan contoh sehingga pembaca dapat langsung mempraktikkannya di komputer sendiri. Dilengkapi studi kasus perpustakaan, inventaris, dan pencatatan keuangan sederhana yang dikembangkan secara bertahap.',
            ],
            [
                'judul' => 'Jaringan Komputer dan Keamanan Informasi',
                'pengarang' => 'Fajar Setiawan',
                'kategori' => 'Pemrograman',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini menjelaskan cara data bergerak melintasi jaringan komputer sekaligus memperkenalkan prinsip dasar menjaga keamanannya. Materi disusun dari lapisan fisik dan pengalamatan IP, protokol TCP/IP, perutean, hingga konsep firewall, enkripsi, dan pengelolaan akses. Pembaca diajak memahami cara berpikir penyerang agar dapat merancang pertahanan yang proporsional tanpa rasa panik. Setiap bab ditutup dengan daftar periksa keamanan dasar yang dapat diterapkan pada jaringan kampus, kantor kecil, maupun laboratorium komputer.',
            ],

            // Ekonomi
            [
                'judul' => 'Membaca Perilaku Ekonomi Indonesia',
                'pengarang' => 'Hendra Wijaya',
                'kategori' => 'Ekonomi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini mengajak pembaca memahami ekonomi Indonesia melalui kebiasaan sehari-hari masyarakatnya, dari belanja di pasar tradisional hingga cara keluarga mengatur pengeluaran. Pembahasan mencakup konsumsi rumah tangga, inflasi, lapangan kerja informal, kebijakan moneter, dan peran sektor usaha kecil dalam perekonomian nasional. Penulis menyajikan data statistik dengan bahasa yang mudah dicerna dan menghubungkannya dengan keputusan nyata yang diambil pemerintah maupun pelaku usaha. Cocok untuk mahasiswa ekonomi, praktisi kebijakan, dan pembaca umum yang ingin membaca berita ekonomi tanpa merasa tersesat.',
            ],
            [
                'judul' => 'Keuangan Pribadi dan Keputusan Jangka Panjang',
                'pengarang' => 'Ratna Kusuma',
                'kategori' => 'Ekonomi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini membahas cara mengambil keputusan keuangan pribadi dengan lebih tenang dan terukur, mulai dari menyusun anggaran hingga menyiapkan dana pensiun. Pembaca diperkenalkan pada nilai waktu uang, hubungan risiko dan imbal hasil, pengelolaan utang, serta pentingnya dana darurat sebelum mulai berinvestasi. Penulis menghindari janji keuntungan cepat dan lebih menekankan kebiasaan kecil yang konsisten dalam jangka panjang. Disertai lembar kerja sederhana yang dapat diisi pembaca untuk memetakan pemasukan, tujuan, dan toleransi risiko masing-masing.',
            ],
            [
                'judul' => 'Ekonomi Kreatif: Nilai dari Gagasan',
                'pengarang' => 'Maya Puspitasari',
                'kategori' => 'Ekonomi',
                'status_ketersediaan' => $tidakTersedia,
                'abstrak' => 'Gagasan, karya seni, dan warisan budaya memiliki nilai ekonomi yang semakin penting di era digital. Buku ini mengupas cara industri kreatif bekerja, mulai dari rantai nilai produk budaya, perlindungan kekayaan intelektual, hingga pemanfaatan platform digital untuk menjangkau pasar yang lebih luas. Penulis menyoroti peluang dan tantangan pelaku kreatif di daerah, termasuk akses pembiayaan dan kerja sama antarsektor. Dilengkapi contoh nyata brand lokal, komunitas perajin, dan pelaku ekonomi kreatif yang berhasil membangun usaha dari identitas budayanya.',
            ],
            [
                'judul' => 'Manajemen Risiko untuk Usaha Kecil',
                'pengarang' => 'Arif Budiman',
                'kategori' => 'Ekonomi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Usaha kecil sering menghadapi ketidakpastian tanpa memiliki tim khusus untuk mengelolanya. Buku ini menawarkan pendekatan praktis untuk mengenali risiko yang paling mungkin terjadi, menilai dampaknya terhadap arus kas, dan menyusun langkah pencegahan yang sederhana. Pembahasan mencakup risiko pasokan, fluktuasi harga bahan baku, ketergantungan pada satu pelanggan, hingga kesiapan menghadapi keadaan darurat. Setiap bab dilengkapi lembar penilaian risiko dan contoh rencana cadangan yang dapat langsung diadaptasi oleh pemilik usaha mikro dan kecil.',
            ],

            // Psikologi
            [
                'judul' => 'Cara Kerja Memori Manusia',
                'pengarang' => 'Laras Ayuningtyas',
                'kategori' => 'Psikologi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Mengapa kita mudah mengingat wajah seseorang tetapi lupa nama yang baru saja didengar? Buku ini menjelaskan bagaimana informasi masuk, disimpan, dan dipanggil kembali oleh memori manusia. Pembaca diajak mengenal memori kerja, memori jangka panjang, proses lupa, serta peran tidur dan emosi dalam membentuk ingatan. Penulis juga membahas strategi belajar yang didukung penelitian, seperti pengulangan berjarak dan pengujian mandiri, untuk membantu pelajar dan pengajar merancang cara belajar yang lebih efektif. Ditulis dengan bahasa yang jernih dan diperkaya contoh sehari-hari.',
            ],
            [
                'judul' => 'Psikologi Belajar dan Motivasi',
                'pengarang' => 'Naufal Hakim',
                'kategori' => 'Psikologi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini menelaah bagaimana manusia belajar dan apa yang membuat seseorang tetap termotivasi dalam jangka panjang. Berbagai sudut pandang dibahas secara berimbang, mulai dari teori perilaku, kognitif, hingga konstruktivis, kemudian dihubungkan dengan praktik di ruang kelas dan tempat kerja. Penulis menguraikan peran umpan balik, otonomi, rasa mampu, dan hubungan sosial dalam menumbuhkan motivasi dari dalam. Dilengkapi refleksi kasus dan strategi pengajaran yang dapat dicoba oleh guru, dosen, instruktur pelatihan, maupun pembelajar mandiri.',
            ],
            [
                'judul' => 'Ketenangan di Tengah Tekanan',
                'pengarang' => 'Anindya Putri',
                'kategori' => 'Psikologi',
                'status_ketersediaan' => $tidakTersedia,
                'abstrak' => 'Tekanan hidup dan pekerjaan tidak selalu bisa dihilangkan, tetapi cara kita meresponsnya dapat dilatih. Buku ini membahas bagaimana tubuh dan pikiran bereaksi terhadap stres, tanda-tanda kelelahan emosional, serta strategi mengelola perhatian dan emosi secara lebih sehat. Penulis memperkenalkan teknik pernapasan, penilaian ulang pikiran, dan kebiasaan istirahat yang didukung riset psikologi, tanpa menjanjikan solusi instan. Setiap bab disertai latihan singkat yang dapat dipraktikkan di sela kesibukan sehari-hari untuk membantu pembaca merawat ketenangan secara bertahap.',
            ],
            [
                'judul' => 'Memahami Orang Lain: Dasar Psikologi Sosial',
                'pengarang' => 'Yoga Pratama',
                'kategori' => 'Psikologi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini mengupas cara manusia memahami, menilai, dan memengaruhi satu sama lain dalam kehidupan sosial. Pembaca diajak menelusuri bagaimana kesan pertama terbentuk, mengapa orang cenderung mengikuti kelompok, bagaimana prasangka muncul, serta faktor apa saja yang membuat komunikasi terasa lebih meyakinkan. Setiap konsep dijelaskan melalui penelitian klasik dan contoh kontemporer seperti interaksi di media sosial dan lingkungan kerja. Penulis menutup dengan ajakan untuk bersikap kritis terhadap penilaian sendiri dan lebih peka terhadap konteks perilaku orang lain.',
            ],
            [
                'judul' => 'Perkembangan Anak dan Remaja',
                'pengarang' => 'Citra Lestari',
                'kategori' => 'Psikologi',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini memaparkan perjalanan perkembangan manusia sejak masa kanak-kanak hingga remaja melalui sudut pandang fisik, kognitif, sosial, dan emosional. Pembahasan mencakup pembentukan ikatan aman, perkembangan bahasa, peran teman sebaya, serta pencarian identitas diri yang menonjol pada masa remaja. Penulis mengaitkan temuan penelitian dengan situasi nyata di keluarga dan sekolah Indonesia sehingga mudah dipahami oleh orang tua, guru, dan mahasiswa. Setiap bab dilengkapi pertanyaan refleksi untuk membantu pembaca mengamati tahapan perkembangan secara lebih peka.',
            ],

            // Fiksi Sejarah
            [
                'judul' => 'Jejak Rempah di Nusantara',
                'pengarang' => 'Taufik Hidayat',
                'kategori' => 'Fiksi Sejarah',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Buku ini menuturkan sejarah perdagangan rempah Nusantara melalui kisah para pelaut, pedagang, dan penulis catatan perjalanan dari berbagai zaman. Pembaca diajak menelusuri pelabuhan-pelabuhan di Maluku, jalur pelayaran menuju Eropa, serta pergulatan politik yang lahir dari perebutan cengkeh dan pala. Alih-alih menyajikan daftar tahun, penulis menghidupkan kembali suasana pasar, kehidupan di kapal, dan pertemuan antarbudaya yang membentuk wajah kepulauan ini. Dilengkapi peta sederhana dan catatan sumber sejarah untuk memperkaya pemahaman pembaca.',
            ],
            [
                'judul' => 'Hujan di Kota Tua',
                'pengarang' => 'Sekar Wulandari',
                'kategori' => 'Fiksi Sejarah',
                'status_ketersediaan' => $tidakTersedia,
                'abstrak' => 'Batavia pada awal 1930-an menjadi latar bagi kisah seorang jurnalis muda yang ditugaskan meliput kehidupan pelabuhan dan pasar lama. Di tengah hujan yang tak kunjung reda, ia bertemu berbagai tokoh dari lapisan masyarakat yang berbeda dan mulai mempertanyakan berita yang selama ini ia tulis. Novel sejarah ini merajut persahabatan, rahasia keluarga, dan pergulatan kelas sosial dengan latar kota yang penuh kontras. Melalui detail bangunan, kuliner, dan bunyi kereta, pembaca diajak merasakan denyut kota tua pada masa menjelang perubahan besar.',
            ],
            [
                'judul' => 'Catatan dari Jalur Pos',
                'pengarang' => 'Dimas Anggara',
                'kategori' => 'Fiksi Sejarah',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Seorang pengantar surat menempuh perjalanan panjang melintasi Jawa pada awal abad kesembilan belas untuk mengantarkan kiriman dari satu pos ke pos berikutnya. Di sepanjang jalan, ia bertemu pedagang, petani, guru desa, dan pejabat kolonial yang masing-masing menyimpan cerita tentang perubahan zaman. Surat-surat yang dibawanya perlahan membuka tabir hubungan antara pusat kekuasaan dan kehidupan rakyat kecil. Novel ini menawarkan kisah perjalanan yang tenang sekaligus potret sejarah sosial yang hangat tentang kesetiaan, jarak, dan kabar yang tertunda.',
            ],
            [
                'judul' => 'Api di Pelabuhan Utara',
                'pengarang' => 'Rendra Mahesa',
                'kategori' => 'Fiksi Sejarah',
                'status_ketersediaan' => $tersedia,
                'abstrak' => 'Di sebuah kota pelabuhan pada akhir masa kolonial, para pekerja dermaga bergulat dengan upah yang tidak layak dan janji kemerdekaan yang belum jelas ujungnya. Novel ini mengikuti sekelompok buruh pelabuhan yang belajar berorganisasi, bernegosiasi, dan saling menjaga di tengah tekanan penguasa. Persahabatan, cinta, dan pengkhianatan tumbuh di antara gudang-gudang tembakau dan lampu kapal yang berpendar. Dengan latar sejarah yang diteliti dengan teliti, cerita ini menghidupkan keberanian orang-orang biasa yang menentukan arah zaman dari bawah.',
            ],
        ];
    }
}
