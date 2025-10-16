<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class ComprehensiveNewsSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $newsData = [
      // Politik
      [
        'title' => 'Presiden Jokowi Resmikan Infrastruktur Digital Nasional',
        'excerpt' => 'Pemerintah meluncurkan program infrastruktur digital nasional untuk meningkatkan konektivitas di seluruh Indonesia.',
        'content' => 'Presiden Joko Widodo resmi meluncurkan program infrastruktur digital nasional yang bertujuan untuk meningkatkan konektivitas internet di seluruh Indonesia. Program ini mencakup pembangunan fiber optik hingga daerah terpencil, pengembangan data center, dan peningkatan kualitas jaringan 5G di kota-kota besar. Diharapkan dengan adanya program ini, kesenjangan digital antara wilayah urban dan rural dapat diminimalisir. Pemerintah mengalokasikan anggaran sebesar Rp 150 triliun untuk program ini dalam kurun waktu 5 tahun. Infrastruktur digital ini juga akan mendukung transformasi ekonomi digital Indonesia yang ditargetkan mencapai Rp 4.500 triliun pada tahun 2030.',
        'category' => 'Politik',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(1),
      ],
      [
        'title' => 'DPR Sahkan RUU Perlindungan Data Pribadi',
        'excerpt' => 'Dewan Perwakilan Rakyat mengesahkan Rancangan Undang-Undang Perlindungan Data Pribadi setelah pembahasan panjang.',
        'content' => 'Dewan Perwakilan Rakyat (DPR) resmi mengesahkan Rancangan Undang-Undang (RUU) Perlindungan Data Pribadi menjadi undang-undang. Pengesahan ini dilakukan setelah melalui pembahasan panjang selama hampir dua tahun dengan melibatkan berbagai stakeholder. UU ini mengatur tentang perlindungan data pribadi warga negara Indonesia, hak-hak individu atas data pribadi, dan kewajiban organisasi dalam mengelola data pribadi. Sanksi yang diberikan cukup berat, mulai dari denda hingga pidana penjara. Implementasi UU ini diharapkan dapat meningkatkan kepercayaan masyarakat terhadap layanan digital dan melindungi privasi warga negara di era digital.',
        'category' => 'Politik',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(2),
      ],
      [
        'title' => 'Pemilihan Kepala Daerah Serentak 2024 Digelar di 548 Daerah',
        'excerpt' => 'Komisi Pemilihan Umum menetapkan jadwal Pilkada serentak yang akan diselenggarakan di 548 daerah di seluruh Indonesia.',
        'content' => 'Komisi Pemilihan Umum (KPU) resmi menetapkan jadwal Pemilihan Kepala Daerah (Pilkada) serentak tahun 2024 yang akan diselenggarakan di 548 daerah di seluruh Indonesia. Pilkada ini meliputi pemilihan gubernur, bupati, dan walikota. KPU menekankan pentingnya partisipasi masyarakat dalam proses demokrasi ini. Tahapan pilkada dimulai dari pendaftaran calon, kampanye, hingga pemungutan suara. KPU juga telah menyiapkan protokol kesehatan yang ketat untuk memastikan pilkada berjalan aman. Anggaran yang dialokasikan untuk pilkada serentak ini mencapai Rp 25 triliun. Berbagai inovasi teknologi juga akan diterapkan untuk meningkatkan transparansi dan akurasi pemilihan.',
        'category' => 'Politik',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(3),
      ],

      // Ekonomi
      [
        'title' => 'Bank Indonesia Pertahankan Suku Bunga Acuan 6%',
        'excerpt' => 'Bank Indonesia memutuskan untuk mempertahankan suku bunga acuan di level 6% untuk menjaga stabilitas ekonomi.',
        'content' => 'Bank Indonesia (BI) memutuskan untuk mempertahankan suku bunga acuan (BI Rate) di level 6% dalam Rapat Dewan Gubernur (RDG) bulan ini. Keputusan ini diambil untuk menjaga stabilitas nilai tukar rupiah dan mengendalikan inflasi yang masih dalam kisaran target. Gubernur BI menyatakan bahwa kondisi ekonomi global yang masih tidak pasti membuat BI perlu berhati-hati dalam mengambil kebijakan moneter. Inflasi saat ini berada di level 3,2%, masih dalam target 2,5% ± 1%. BI juga akan terus memantau perkembangan ekonomi global, terutama kebijakan bank sentral negara maju yang dapat mempengaruhi aliran modal ke Indonesia.',
        'category' => 'Ekonomi',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(4),
      ],
      [
        'title' => 'Ekspor Indonesia Capai Rekor Tertinggi Rp 2.500 Triliun',
        'excerpt' => 'Nilai ekspor Indonesia mencapai rekor tertinggi sepanjang sejarah dengan nilai Rp 2.500 triliun pada tahun ini.',
        'content' => 'Kementerian Perdagangan melaporkan bahwa nilai ekspor Indonesia mencapai rekor tertinggi sepanjang sejarah dengan nilai Rp 2.500 triliun pada tahun ini. Pencapaian ini didorong oleh kenaikan harga komoditas global, terutama CPO, batu bara, dan nikel. Ekspor CPO mengalami kenaikan 35% dibanding tahun lalu, sementara batu bara naik 28%. Sektor manufaktur juga memberikan kontribusi signifikan dengan pertumbuhan 15%. Menteri Perdagangan optimis target ekspor tahun depan dapat mencapai Rp 2.800 triliun. Pemerintah terus mendorong diversifikasi produk ekspor dan memperluas akses pasar ke negara-negara baru untuk mengurangi ketergantungan pada komoditas tertentu.',
        'category' => 'Ekonomi',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(5),
      ],
      [
        'title' => 'Startup Indonesia Raih Pendanaan Total USD 2,5 Miliar',
        'excerpt' => 'Ekosistem startup Indonesia menunjukkan tren positif dengan total pendanaan mencapai USD 2,5 miliar tahun ini.',
        'content' => 'Ekosistem startup Indonesia menunjukkan pemulihan yang menggembirakan dengan total pendanaan mencapai USD 2,5 miliar pada tahun ini, naik 40% dibanding tahun lalu. Sektor fintech masih mendominasi dengan 35% dari total pendanaan, diikuti e-commerce 25%, dan healthtech 15%. Beberapa startup unicorn baru bermunculan, termasuk di sektor agritech dan edtech. Investor asing mulai kembali melirik pasar Indonesia setelah sempat menurun akibat kondisi ekonomi global. Pemerintah mendukung perkembangan startup melalui berbagai program inkubasi dan akselerasi. Diperkirakan tahun depan akan ada lebih banyak startup Indonesia yang mencapai valuasi unicorn.',
        'category' => 'Ekonomi',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(6),
      ],

      // Teknologi
      [
        'title' => 'Indonesia Luncurkan Satelit Komunikasi Generasi Terbaru',
        'excerpt' => 'LAPAN berhasil meluncurkan satelit komunikasi generasi terbaru untuk meningkatkan konektivitas di daerah terpencil.',
        'content' => 'Lembaga Penerbangan dan Antariksa Nasional (LAPAN) berhasil meluncurkan satelit komunikasi generasi terbaru yang diberi nama Nusantara-5. Satelit ini diluncurkan dari Kourou, Guyana Prancis menggunakan roket Ariane 5. Nusantara-5 dilengkapi dengan teknologi terdepan yang mampu menyediakan layanan internet berkecepatan tinggi hingga ke daerah terpencil di Indonesia. Satelit ini memiliki 24 transponder dengan kapasitas bandwidth yang lebih besar dibanding satelit sebelumnya. Diharapkan dengan adanya satelit ini, program internet untuk semua dapat terealisasi dan mendukung transformasi digital Indonesia. Masa operasional satelit diperkirakan 15 tahun dengan cakupan seluruh wilayah NKRI.',
        'category' => 'Teknologi',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(7),
      ],
      [
        'title' => 'Teknologi AI Buatan Anak Bangsa Raih Penghargaan Internasional',
        'excerpt' => 'Tim peneliti dari ITB berhasil mengembangkan teknologi AI yang meraih penghargaan di kompetisi internasional.',
        'content' => 'Tim peneliti dari Institut Teknologi Bandung (ITB) berhasil meraih penghargaan bergengsi di kompetisi AI internasional dengan teknologi machine learning untuk prediksi bencana alam. Teknologi yang diberi nama "DisasterPredict AI" mampu memprediksi potensi bencana gempa bumi dan tsunami dengan akurasi 95%. Sistem ini menggunakan data seismik real-time dan algoritma deep learning yang telah dilatih dengan data historis selama 50 tahun. Tim yang dipimpin Prof. Dr. Sari Wahyuni ini mengalahkan 200 tim dari 50 negara. Teknologi ini akan diimplementasikan di BMKG untuk meningkatkan sistem peringatan dini bencana. Pemerintah memberikan apresiasi dan akan mendukung pengembangan lebih lanjut.',
        'category' => 'Teknologi',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(8),
      ],
      [
        'title' => 'Platform E-Learning Nasional Diluncurkan untuk Seluruh Indonesia',
        'excerpt' => 'Kemendikbudristek meluncurkan platform e-learning nasional untuk mendukung pendidikan di era digital.',
        'content' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi (Kemendikbudristek) resmi meluncurkan platform e-learning nasional "BelajarNusantara" yang akan digunakan di seluruh Indonesia. Platform ini mengintegrasikan kurikulum nasional dengan teknologi pembelajaran adaptif yang dapat menyesuaikan dengan gaya belajar masing-masing siswa. Fitur unggulan meliputi virtual classroom, interactive learning modules, dan AI-powered assessment. Platform ini dapat diakses gratis oleh seluruh siswa, guru, dan orang tua di Indonesia. Konten pembelajaran tersedia dari tingkat SD hingga SMA dengan standar internasional. Diharapkan platform ini dapat meningkatkan kualitas pendidikan dan mengurangi kesenjangan akses pendidikan di Indonesia.',
        'category' => 'Teknologi',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(9),
      ],

      // Olahraga
      [
        'title' => 'Timnas Indonesia Lolos ke Piala Asia 2024',
        'excerpt' => 'Tim nasional sepak bola Indonesia berhasil lolos ke Piala Asia 2024 setelah mengalahkan Vietnam 2-1.',
        'content' => 'Tim nasional sepak bola Indonesia berhasil meraih tiket ke Piala Asia 2024 setelah mengalahkan Vietnam dengan skor 2-1 dalam laga crucial di Stadion Gelora Bung Karno. Gol kemenangan dicetak oleh Egy Maulana Vikri di menit ke-89 setelah sebelumnya Witan Sulaeman menyamakan kedudukan di menit ke-73. Pelatih Shin Tae-yong memuji perjuangan keras para pemain dan dukungan luar biasa dari suporter. Ini merupakan pencapaian bersejarah bagi sepak bola Indonesia setelah terakhir kali tampil di Piala Asia tahun 2007. Persiapan intensif akan dilakukan menjelang turnamen dengan menggelar beberapa laga uji coba melawan tim-tim Asia. PSSI optimis timnas dapat memberikan performa terbaik di Piala Asia nanti.',
        'category' => 'Olahraga',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(10),
      ],
      [
        'title' => 'Atlet Bulu Tangkis Indonesia Dominasi Ranking Dunia',
        'excerpt' => 'Prestasi membanggakan atlet bulu tangkis Indonesia yang mendominasi peringkat teratas BWF World Ranking.',
        'content' => 'Atlet bulu tangkis Indonesia kembali membuktikan dominasinya di tingkat dunia dengan menguasai peringkat teratas BWF World Ranking di beberapa kategori. Marcus Fernaldi Gideon/Kevin Sanjaya Sukamuljo bertengger di posisi pertama ganda putra, sementara Greysia Polii/Apriyani Rahayu memimpin di ganda putri. Di sektor tunggal, Anthony Sinisuka Ginting berada di posisi ketiga dunia. Prestasi ini tidak lepas dari program pembinaan yang intensif dari PB PBSI dan dukungan pemerintah. Pelatih kepala berharap dominasi ini dapat dipertahankan hingga Olimpiade Paris 2024. Indonesia menargetkan minimal 2 medali emas dari cabang bulu tangkis di Olimpiade mendatang.',
        'category' => 'Olahraga',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(11),
      ],
      [
        'title' => 'PON Papua Sukses Digelar dengan Rekor Peserta Terbanyak',
        'excerpt' => 'Pekan Olahraga Nasional Papua berhasil digelar dengan peserta terbanyak dalam sejarah PON Indonesia.',
        'content' => 'Pekan Olahraga Nasional (PON) Papua berhasil digelar dengan sukses dan mencatat rekor peserta terbanyak dalam sejarah PON Indonesia dengan 6.500 atlet dari 34 provinsi. Ajang ini mempertandingkan 37 cabang olahraga di berbagai venue yang tersebar di empat kabupaten/kota di Papua. Jawa Barat keluar sebagai juara umum dengan 55 medali emas, diikuti DKI Jakarta dan Jawa Timur. PON Papua juga berhasil memperkenalkan olahraga tradisional Papua kepada masyarakat Indonesia. Presiden memberikan apresiasi tinggi atas kesuksesan penyelenggaraan PON Papua yang dinilai dapat meningkatkan persatuan dan prestasi olahraga nasional. Venue olahraga yang dibangun akan menjadi legacy untuk pengembangan olahraga di Indonesia Timur.',
        'category' => 'Olahraga',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(12),
      ],

      // Hiburan
      [
        'title' => 'Film Indonesia Raih Penghargaan di Festival Film Cannes',
        'excerpt' => 'Film Indonesia berjudul "Senja di Jakarta" berhasil meraih penghargaan Special Mention di Festival Film Cannes.',
        'content' => 'Film Indonesia berjudul "Senja di Jakarta" yang disutradarai oleh Garin Nugroho berhasil meraih penghargaan Special Mention di Festival Film Cannes 2024. Film yang mengangkat tema kehidupan urban Jakarta ini mendapat apresiasi tinggi dari juri internasional. Penghargaan ini merupakan yang ketiga bagi perfilman Indonesia di Cannes setelah sebelumnya "Leaf on a Pillow" dan "Poetri di Ujung Aspal". Sutradara mengucapkan terima kasih kepada seluruh kru dan pemerintah yang mendukung produksi film ini. Film akan dirilis di Indonesia pada bulan depan dan diharapkan dapat meningkatkan apresiasi masyarakat terhadap film lokal. Kemendikbudristek memberikan apresiasi dan akan meningkatkan dukungan untuk industri perfilman Indonesia.',
        'category' => 'Hiburan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(13),
      ],
      [
        'title' => 'Konser Musik Tradisional Nusantara Pecahkan Rekor Penonton',
        'excerpt' => 'Konser "Harmoni Nusantara" berhasil memecahkan rekor dengan 100.000 penonton di Stadion GBK.',
        'content' => 'Konser musik tradisional "Harmoni Nusantara" berhasil memecahkan rekor dengan menghadirkan 100.000 penonton di Stadion Gelora Bung Karno. Konser yang menampilkan kolaborasi musisi tradisional dari 34 provinsi ini berlangsung selama 4 jam dengan penampilan yang memukau. Alat musik tradisional seperti gamelan, sasando, tifa, dan angklung dimainkan dalam harmoni yang sempurna. Konser ini juga menampilkan teknologi hologram untuk memvisualisasikan keindahan budaya Indonesia. Presiden yang hadir memberikan apresiasi tinggi atas upaya pelestarian budaya Indonesia. Konser ini akan dilanjutkan dengan tur ke berbagai kota besar di Indonesia untuk mempromosikan kekayaan budaya nusantara.',
        'category' => 'Hiburan',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(14),
      ],
      [
        'title' => 'Platform Streaming Lokal Capai 50 Juta Pengguna',
        'excerpt' => 'Platform streaming musik lokal "Nusantara Music" berhasil mencapai 50 juta pengguna aktif di Indonesia.',
        'content' => 'Platform streaming musik lokal "Nusantara Music" berhasil mencapai milestone 50 juta pengguna aktif di Indonesia, menjadikannya platform streaming terbesar buatan anak bangsa. Platform ini fokus mempromosikan musisi lokal dengan menyediakan 70% konten musik Indonesia. Fitur unggulan termasuk discovery algorithm yang membantu pengguna menemukan musik lokal dan sistem royalti yang lebih menguntungkan musisi Indonesia. CEO platform menyatakan akan ekspansi ke negara ASEAN tahun depan. Kolaborasi dengan label musik major dan indie telah menghadirkan lebih dari 10 juta lagu Indonesia. Platform ini juga menyediakan konten podcast dan audiobook dalam bahasa Indonesia untuk memperkaya ekosistem audio digital lokal.',
        'category' => 'Hiburan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(15),
      ],

      // Kesehatan
      [
        'title' => 'Vaksin COVID-19 Buatan Indonesia Masuk Tahap Uji Klinis Fase III',
        'excerpt' => 'Vaksin COVID-19 produksi Bio Farma berhasil masuk tahap uji klinis fase III dengan hasil yang menjanjikan.',
        'content' => 'Vaksin COVID-19 produksi PT Bio Farma yang diberi nama "IndoVac" berhasil masuk tahap uji klinis fase III setelah melewati fase I dan II dengan hasil yang sangat menjanjikan. Vaksin ini menggunakan teknologi protein subunit yang terbukti aman dan efektif. Uji klinis fase II menunjukkan efektivitas 94% dalam mencegah COVID-19 dengan efek samping minimal. Sebanyak 30.000 relawan akan berpartisipasi dalam uji klinis fase III yang dilakukan di 10 kota besar Indonesia. Jika berhasil, Indonesia akan menjadi negara pertama di Asia Tenggara yang memproduksi vaksin COVID-19 sendiri. Target produksi 100 juta dosis per tahun untuk memenuhi kebutuhan domestik dan ekspor ke negara tetangga.',
        'category' => 'Kesehatan',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(16),
      ],
      [
        'title' => 'Telemedicine Indonesia Layani 10 Juta Pasien Selama Pandemi',
        'excerpt' => 'Platform telemedicine Indonesia berhasil melayani 10 juta pasien dan mengubah cara masyarakat mengakses layanan kesehatan.',
        'content' => 'Platform telemedicine terkemuka Indonesia telah berhasil melayani lebih dari 10 juta pasien selama pandemi COVID-19, menandai transformasi digital yang signifikan dalam sektor kesehatan. Layanan konsultasi online ini mencakup lebih dari 5.000 dokter spesialis dan umum yang tersebar di seluruh Indonesia. Rata-rata waktu tunggu konsultasi hanya 15 menit dengan tingkat kepuasan pasien mencapai 96%. Platform ini juga menyediakan layanan pengiriman obat hingga ke rumah dan lab test home service. Kementerian Kesehatan memberikan apresiasi dan akan mengintegrasikan telemedicine dalam sistem kesehatan nasional. Inovasi ini terbukti efektif meningkatkan akses kesehatan, terutama bagi masyarakat di daerah terpencil.',
        'category' => 'Kesehatan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(17),
      ],
      [
        'title' => 'Rumah Sakit Indonesia Pertama Raih Akreditasi Internasional JCI',
        'excerpt' => 'RSUP Dr. Sardjito menjadi rumah sakit pertama di Indonesia yang meraih akreditasi JCI dengan standar internasional.',
        'content' => 'RSUP Dr. Sardjito Yogyakarta menjadi rumah sakit pertama di Indonesia yang berhasil meraih akreditasi dari Joint Commission International (JCI), standar kualitas rumah sakit tertinggi di dunia. Pencapaian ini menempatkan RSUP Sardjito setara dengan rumah sakit terbaik di dunia dalam hal kualitas pelayanan dan keselamatan pasien. Proses akreditasi berlangsung selama 2 tahun dengan perbaikan sistem manajemen, fasilitas medis, dan pelatihan tenaga medis. Tim surveyor JCI memberikan penilaian sempurna untuk 14 standar yang dinilai. Direktur rumah sakit berharap pencapaian ini dapat memotivasi rumah sakit lain di Indonesia untuk meningkatkan kualitas layanan. Akreditasi JCI juga membuka peluang kerja sama internasional dan medical tourism.',
        'category' => 'Kesehatan',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(18),
      ],

      // Pendidikan
      [
        'title' => 'Universitas Indonesia Masuk 100 Besar Ranking Dunia',
        'excerpt' => 'Universitas Indonesia berhasil masuk dalam 100 besar universitas terbaik dunia versi QS World University Rankings.',
        'content' => 'Universitas Indonesia (UI) berhasil meraih pencapaian membanggakan dengan masuk dalam 100 besar universitas terbaik dunia versi QS World University Rankings 2024. UI menempati posisi ke-87, naik signifikan dari posisi 305 tahun lalu. Pencapaian ini tidak lepas dari peningkatan kualitas riset, publikasi internasional, dan kerja sama global. UI unggul dalam bidang kedokteran, teknik, dan ilmu sosial dengan beberapa program studi masuk top 50 dunia. Rektor UI menyatakan akan terus meningkatkan kualitas pendidikan dan riset untuk bersaing di tingkat global. Target UI adalah masuk 50 besar dunia dalam 5 tahun ke depan. Pencapaian ini diharapkan dapat meningkatkan daya saing lulusan Indonesia di pasar global.',
        'category' => 'Pendidikan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(19),
      ],
      [
        'title' => 'Program Merdeka Belajar Jangkau 100.000 Sekolah di Indonesia',
        'excerpt' => 'Program Merdeka Belajar Kemendikbudristek berhasil diimplementasikan di 100.000 sekolah seluruh Indonesia.',
        'content' => 'Program Merdeka Belajar yang diinisiasi Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi telah berhasil diimplementasikan di 100.000 sekolah di seluruh Indonesia. Program ini memberikan kebebasan kepada sekolah untuk mengembangkan kurikulum yang sesuai dengan kebutuhan lokal dan karakteristik siswa. Hasil evaluasi menunjukkan peningkatan minat belajar siswa sebesar 40% dan kreativitas guru meningkat drastis. Program ini juga mengurangi beban administrasi guru sehingga mereka dapat fokus pada pengajaran. Lebih dari 2 juta guru telah mengikuti pelatihan Merdeka Belajar. Menteri Pendidikan optimis program ini akan menghasilkan generasi yang lebih kreatif, inovatif, dan berkarakter. Target 2025 seluruh sekolah di Indonesia telah menerapkan konsep Merdeka Belajar.',
        'category' => 'Pendidikan',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(20),
      ],
      [
        'title' => 'Mahasiswa Indonesia Juara Kompetisi Robotika Internasional',
        'excerpt' => 'Tim robotika ITB berhasil menjuarai kompetisi robotika internasional RoboCup 2024 di Bordeaux, Prancis.',
        'content' => 'Tim robotika Institut Teknologi Bandung (ITB) berhasil menjuarai kompetisi robotika internasional RoboCup 2024 di Bordeaux, Prancis. Tim yang terdiri dari 8 mahasiswa teknik elektro dan informatika ini mengalahkan 120 tim dari 40 negara. Robot yang mereka kembangkan mampu bermain sepak bola dengan strategi yang sangat canggih menggunakan AI dan computer vision. Ini merupakan kemenangan pertama Indonesia di kompetisi bergengsi ini. Tim mendapat apresiasi dari Presiden dan akan mendapat beasiswa penuh untuk melanjutkan riset robotika. ITB akan mendirikan pusat riset robotika baru dengan dukungan pemerintah dan industri. Prestasi ini membuktikan kemampuan mahasiswa Indonesia bersaing di tingkat internasional dalam bidang teknologi.',
        'category' => 'Pendidikan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(21),
      ],

      // Additional articles for variety
      [
        'title' => 'Indonesia Terpilih sebagai Tuan Rumah World Ocean Conference 2025',
        'excerpt' => 'Indonesia resmi ditunjuk sebagai tuan rumah World Ocean Conference 2025 yang akan dihadiri 150 negara.',
        'content' => 'Indonesia resmi ditunjuk sebagai tuan rumah World Ocean Conference 2025 yang akan diselenggarakan di Bali pada bulan Oktober tahun depan. Konferensi ini akan dihadiri oleh delegasi dari 150 negara untuk membahas isu-isu kelautan global termasuk perubahan iklim, konservasi laut, dan ekonomi biru. Indonesia dipilih karena komitmennya dalam pelestarian laut dan posisinya sebagai negara maritim terbesar di dunia. Konferensi akan menghasilkan "Bali Ocean Declaration" yang akan menjadi panduan global untuk pelestarian laut. Persiapan intensif telah dimulai dengan membangun fasilitas konferensi berstandar internasional. Diharapkan konferensi ini dapat meningkatkan diplomasi Indonesia dan komitmen global terhadap pelestarian laut.',
        'category' => 'Politik',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(22),
      ],
      [
        'title' => 'Kopi Indonesia Raih Predikat Terbaik di World Coffee Championship',
        'excerpt' => 'Kopi Gayo Aceh berhasil meraih gelar juara di World Coffee Championship 2024 mengalahkan pesaing dari 50 negara.',
        'content' => 'Kopi Gayo Aceh berhasil meraih gelar juara di World Coffee Championship 2024 yang diselenggarakan di Seattle, Amerika Serikat. Kompetisi ini diikuti oleh petani kopi dari 50 negara dengan standar penilaian yang sangat ketat. Kopi Gayo dinilai unggul dalam hal aroma, rasa, dan aftertaste yang khas. Petani kopi Gayo yang diwakili oleh Pak Mahmud mendapat apresiasi tinggi dari para juri internasional. Kemenangan ini diharapkan dapat meningkatkan harga jual kopi Indonesia di pasar global dan kesejahteraan petani. Pemerintah akan memberikan dukungan lebih besar untuk pengembangan kopi specialty Indonesia. Indonesia menargetkan menjadi eksportir kopi specialty terbesar di dunia dalam 5 tahun ke depan.',
        'category' => 'Ekonomi',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(23),
      ],
      [
        'title' => 'Aplikasi Fintech Indonesia Ekspansi ke 10 Negara ASEAN',
        'excerpt' => 'Startup fintech terkemuka Indonesia berhasil ekspansi ke 10 negara ASEAN dengan valuasi mencapai USD 5 miliar.',
        'content' => 'Startup fintech terkemuka Indonesia, PayNusa, berhasil melakukan ekspansi ke 10 negara ASEAN setelah meraih pendanaan Series D sebesar USD 800 juta. Valuasi perusahaan kini mencapai USD 5 miliar, menjadikannya decacorn pertama di Indonesia. Layanan yang ditawarkan meliputi digital payment, lending, dan wealth management dengan teknologi AI yang canggih. Pengguna aktif bulanan telah mencapai 100 juta di seluruh Asia Tenggara. CEO menyatakan akan IPO di bursa Amerika dalam 2 tahun ke depan. Ekspansi ini membuka lapangan kerja untuk 10.000 orang di berbagai negara. PayNusa membuktikan bahwa startup Indonesia mampu bersaing dan memimpin di tingkat regional.',
        'category' => 'Teknologi',
        'status' => 'published',
        'id_user' => 2,
        'published_at' => now()->subDays(24),
      ],
      [
        'title' => 'Taman Nasional Komodo Masuk Nominasi UNESCO World Heritage',
        'excerpt' => 'Taman Nasional Komodo dinominasikan sebagai UNESCO World Heritage Site kategori alam dan budaya.',
        'content' => 'Taman Nasional Komodo resmi dinominasikan sebagai UNESCO World Heritage Site dalam kategori alam dan budaya, mengakui keunikan ekosistem dan warisan budaya masyarakat lokal. Nominasi ini didukung oleh keberadaan komodo sebagai spesies endemik dan ekosistem laut yang sangat kaya. Tim evaluator UNESCO telah melakukan survei mendalam dan memberikan rekomendasi positif. Penetapan diharapkan dapat meningkatkan konservasi komodo dan pengembangan ekowisata berkelanjutan. Masyarakat lokal akan mendapat manfaat ekonomi dari peningkatan kunjungan wisatawan internasional. Pemerintah berkomitmen menjaga kelestarian taman nasional sambil mengembangkan pariwisata yang bertanggung jawab. Keputusan final UNESCO akan diumumkan pada sidang World Heritage Committee tahun depan.',
        'category' => 'Hiburan',
        'status' => 'published',
        'id_user' => 3,
        'published_at' => now()->subDays(25),
      ],
    ];

    foreach ($newsData as $data) {
      News::create($data);
    }
  }
}