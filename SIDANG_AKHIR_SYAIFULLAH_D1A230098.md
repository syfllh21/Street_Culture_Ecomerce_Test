**PENGEMBANGAN SISTEM INFORMASI *****E-COMMERCE *****MENGGUNAKAN PENDEKATAN *****UPSELLING***** PADA BRAND STREET CULTURE**

**SKRIPSI**

Disusun sebagai salah satu syarat untuk memperoleh gelar Sarjana Komputer dari Universitas Subang

disusun oleh:

**Syaifullah**

**D1A230098**

**PROGRAM STUDI SISTEM INFORMASI**

**FAKULTAS ILMU KOMPUTER**

**UNIVERSITAS SUBANG**

**2026**

# LEMBAR PERSETUJUAN SKRIPSI

**PENGEMBANGAN SISTEM INFORMAIS E-COMMERCE MENGGUNAKAN PENDEKATAN UPSELLING PADA BRAND STREET CULTURE**

**SKRIPSI**

**PROGRAM STUDI SISTEM INDFORMASI**

**JENJANG STRATA 1**

Disusun oleh:

**Syaifullah**** **

**D1A220098**

**Telah**** ****Diperiksa**** ****dan**** ****Disetujui**** ****oleh**** ****Pembimbing**

**Subang****,                              2026**

| **Pembimbing**** I,** | **Pembimbing**** II,** |
| --- | --- |
|  |  |
| **Jaja**** , ****M.Kom** | **Drs.**** M. ****Hairiyanov****, M.T** |
| **NIDN. 0409018701** | **NIDN. 9904011167** |

# DAFTAR ISI

	LEMBAR PERSETUJUAN SKRIPSI	i

	DAFTAR ISI	ii

	BAB I PENDAHULUAN	1

		1.1.	Latar Belakang	1

		1.2.	Rumusan Masalah	3

		1.3.	Batasan Masalah	3

		1.4.	Tujuan Penelitian	4

		1.5.	Manfaat Penelitian	4

		1.6.	Waktu dan Lokasi Penelitian	5

		1.7.	Sistematika Penulisan	6

	BAB II Landasan Teori	7

		2.1.	Penelitian Terdahulu	7

		2.2.	Sistem Informasi	9

		2.3.	Rational Unified Process (RUP)	10

		2.4.	E-Commerce	11

		2.5.	Website	11

		2.6.	HTML	12

		2.7.	Upselling	12

		2.8.	Diskon	13

		2.9.	Payment Gateway	13

		2.10.	Data Base	14

		2.11.	Mysql	14

		2.12.	UML	15

		2.13.	BPMN	16

		2.14.	Figma	17

		2.15.	Black Box Testing	17

	BAB III Objek dan Metode Penelitian	18

		3.1.	Objek Penelitian	18

		3.1.1.	Profil Brand Steet Culture	18

		3.1.2.	Sejarah Brand Street Culture	19

		3.1.3.	Visi dan Misi	20

		3.1.4.	Struktur Organisasi Brand Street Culture	21

		3.1.5.	Tugas dan Fungsi Organisasi	21

		3.2.	Metode Penelitian	22

		3.2.1.	Kerangka Berfikir	22

		3.2.2.	Metode Pengumpulan Data	22

		3.2.3.	Metode Pengembangan Sistem	25

	DAFTAR PUSTAKA	29

# PENDAHULUAN

## Latar Belakang

Perkembangan teknologi informasi telah memberikan perubahan dalam cara pelaku usaha melakukan kegiatan penjualan dan memberikan pelayanan kepada pelanggan. Salah satu penerapannya adalah melalui sistem informasi e-commerce yang memungkinkan proses pemasaran dan transaksi dilakukan secara digital. Dalam e-commerce, selain menyediakan informasi produk dan memudahkan proses pembelian, sistem juga dapat dikembangkan dengan fitur rekomendasi produk untuk membantu pelanggan menemukan produk yang sesuai dengan kebutuhannya. Salah satu pendekatan yang dapat diterapkan adalah upselling, yaitu memberikan rekomendasi produk dengan nilai atau tingkatan yang lebih tinggi dari produk yang sedang dipilih pelanggan. Penerapan pendekatan tersebut diharapkan dapat memberikan pilihan produk yang lebih sesuai sekaligus mendukung peningkatan nilai transaksi.

Brand Street Culture merupakan salah satu usaha yang bergerak di bidang fashion atau streetwear yang menyediakan berbagai produk seperti kaos, celana, longsleeve, dan aksesoris. Berdasarkan data penjualan periode Agustus 2026, produk kaos tercatat terjual sebanyak 48 pcs atau 4 lusin, sedangkan produk longsleeve terjual sebanyak 48 pcs atau 4 lusin pada periode Juni 2026. Data tersebut menunjukkan bahwa kedua jenis produk tersebut memiliki aktivitas penjualan yang dapat dijadikan pertimbangan dalam pengembangan fitur rekomendasi produk. Selain jumlah penjualan, variasi bahan dan harga produk juga menjadi aspek yang perlu diperhatikan, terutama dalam memberikan alternatif produk dengan kualitas atau nilai yang lebih tinggi kepada pelanggan.

Sistem e-commerce yang telah dikembangkan sebelumnya pada Brand Street Culture sudah menerapkan pendekatan cross-selling untuk menawarkan produk tambahan yang berkaitan dengan produk pilihan pelanggan. Pada penelitian ini, pendekatan upselling dikembangkan dengan menampilkan rekomendasi produk pada halaman pesanan selesai. Rekomendasi diberikan berdasarkan produk yang telah dibeli pelanggan, dengan menawarkan produk sejenis yang memiliki tingkatan lebih tinggi, seperti dari reguler ke premium atau eksklusif. Produk, jenis bahan, dan harga ditentukan oleh admin. Sistem kemudian menampilkan produk yang direkomendasikan beserta informasi bahan dan harganya agar pelanggan dapat membandingkan produk tersebut dengan produk yang telah dibeli. Pelanggan bebas menerima atau menolak rekomendasi yang diberikan. Apabila pelanggan tidak tertarik, pesanan yang telah diselesaikan tetap tidak berubah. Namun, apabila pelanggan tertarik, pelanggan dapat melanjutkan pembelian produk yang direkomendasikan melalui transaksi baru.

Dalam pengembangan sistem ini digunakan metodologi Rational Unified Process (RUP) sebagai metode pengembangan perangkat lunak. RUP merupakan metodologi yang membagi proses pengembangan sistem ke dalam beberapa fase dan workflow sehingga proses pengembangan dapat dilakukan secara terarah dan sistematis. Pengembangan pada penelitian ini dibatasi sampai pada fase Construction, yang meliputi proses analisis dan perancangan yang telah ditentukan, implementasi sistem, serta penyempurnaan fitur yang dibutuhkan. Pendekatan upselling kemudian diterapkan pada sistem e-commerce sebagai pengembangan dari fitur cross-selling yang telah tersedia sebelumnya, sehingga sistem dapat memberikan rekomendasi produk dengan nilai atau tingkatan yang lebih tinggi kepada pelanggan.

Ketertarikan terhadap judul “Pengembangan Sistem Informasi E-Commerce Menggunakan Pendekatan Upselling pada Brand Street Culture” didasari oleh adanya kebutuhan untuk mengembangkan sistem e-commerce yang telah ada agar tidak hanya berfungsi sebagai media transaksi, tetapi juga dapat memberikan rekomendasi produk yang lebih relevan kepada pelanggan. Penambahan pendekatan upselling dipilih karena dapat melengkapi pendekatan cross-selling yang sudah diterapkan sebelumnya, sehingga rekomendasi yang diberikan tidak hanya berupa produk tambahan, tetapi juga dapat menawarkan alternatif produk dengan nilai yang lebih tinggi. Dengan adanya pengembangan tersebut, diharapkan sistem dapat memberikan pengalaman berbelanja yang lebih baik kepada pelanggan serta membantu Brand Street Culture dalam mengoptimalkan potensi nilai transaksi melalui pengembangan fitur rekomendasi produk pada sistem e-commerce.

## Rumusan Masalah

- Bagaimana merancang dan mengembangkan sistem informasi e-commerce berbasis web pada Brand Street Culture?

- Bagaimana mengimplementasikan upselling sebagai pelengkap cross-selling untuk memberikan rekomendasi produk bernilai lebih tinggi yang relevan kepada konsumen?

- Bagaimana penerapan metode upselling pada sistem e-commerce Brand Street Culture diharapkan dapat membantu mengoptimalkan penjualan produk?

## Batasan Masalah

- Penelitian tidak membahas pemasaran offline, manajemen stok gudang secara luas, maupun proses pengiriman internal.

- Pengembangan sistem menggunakan metodologi Rational Unified Process (RUP) hingga tahap Construction, meliputi Business Modeling, Requirements, Analysis & Design, Implementation, dan Testing.

- Penelitian berfokus pada perancangan dan implementasi fitur upselling.

## Tujuan Penelitian

- Mengembangkan sistem informasi e-commerce berbasis web pada Brand Street Culture untuk mendukung proses penjualan secara digital.

- Mengimplementasikan metode upselling sebagai pelengkap cross-selling dalam memberikan rekomendasi produk yang bernilai lebih tinggi dan relevan kepada konsumen.

- Menerapkan metode upselling untuk membantu mengoptimalkan penjualan produk pada Brand Street Culture.

## Manfaat Penelitian

- Penelitian ini memberikan kesempatan bagi penulis untuk meningkatkan pengetahuan dan keterampilan dalam pengembangan sistem informasi e-commerce, khususnya dalam penerapan strategi upselling pada proses penjualan di Brand Street Culture.

- Penelitian ini membantu Brand Street Culture dalam mengembangkan sistem informasi e-commerce sebagai media penjualan digital serta menerapkan fitur upselling untuk memberikan rekomendasi produk dengan nilai lebih tinggi yang relevan kepada konsumen.

- Penelitian ini dapat menjadi referensi dalam pengembangan sistem e-commerce, penerapan strategi upselling, serta pemanfaatan teknologi digital untuk mendukung optimalisasi penjualan pada bisnis fashion dan streetwear.

## Waktu dan Lokasi Penelitian

Penelitian ini dilaksanakan pada usaha rumahan Brand Street Culture yang bergerak di bidang penjualan produk fashion streetwear, berlokasi di Jalan Raya Panglejar No. 27, Panglejar, Kabupaten Subang, Jawa Barat. Lokasi tersebut dipilih karena sesuai dengan objek penelitian pengembangan sistem e-commerce menggunakan metode upselling, sehingga peneliti dapat melakukan observasi terhadap proses bisnis, transaksi penjualan, dan kebutuhan konsumen sebagai dasar pengembangan sistem.

| **Fase** | **WorkFlow** | **September** | **Oktober** | **November** | **Desember** | **Januari** |
| --- | --- | --- | --- | --- | --- | --- |
|  |  | **1** | **2** | **3** | **4** | **1** | **2** | **3** | **4** | **1** | **2** | **3** | **4** | **1** | **2** | **3** | **4** | **1** | **2** | **3** | **4** |
| Inception | Pemodelan Bisnis |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |
|  | Kebutuhan Sistem |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |
| Elaboration | Analisis & Desain |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |
| Construction | Implementasi |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |  |

| No | Tanda | Keterangan |
| --- | --- | --- |
|  |  | Tinggi |
|  |  | Sedang |
|  |  | Rendah |

## Sistematika Penulisan

**BAB I: Pendahuluan**

Bab ini membahas latar belakang, rumusan masalah, batasan masalah, tujuan, manfaat, serta waktu dan lokasi penelitian sebagai dasar pengembangan sistem e-commerce dengan metode upselling pada Brand Street Culture.

**BAB II: Landasan Teori/Tinjauan Pustaka**

Bab ini membahas teori yang berkaitan dengan penelitian, meliputi sistem informasi, e-commerce, upselling, cross-selling, metode RUP, serta penelitian terdahulu yang relevan.

**BAB III: Objek dan Metodologi Penelitian**

Bab ini membahas objek penelitian, metode pengumpulan data, serta tahapan pengembangan sistem menggunakan RUP yang meliputi Business Modeling, Requirements, Analysis & Design, Implementation, dan Testing.

**BAB IV: Hasil dan Pembahasan**

Bab ini membahas hasil pengembangan sistem berdasarkan tahapan RUP, mulai dari analisis, perancangan, implementasi, hingga pengujian, termasuk penerapan upselling sebagai pelengkap cross-selling.

**BAB V: Penutup**

Bab ini berisi kesimpulan hasil penelitian serta saran untuk pengembangan sistem dan penelitian selanjutnya.

# Landasan Teori

##  Penelitian Terdahulu

| **No** | **Penulis dan Tahun** | **Objek** | **Judul Penelitian** | **Hasil Penelitian** | **Metode** | **Perbandingan dengan Penelitian saya** |
| --- | --- | --- | --- | --- | --- | --- |
|  | Agung Prabowo Deny Hidayatullah (2022) | Berkah Profil, Kabupaten Bogor | Implementasi Metode Up-Selling Pada Aplikasi Penjualan Online Berbasis E-Commerce | Menghasilkan aplikasi e-commerce yang menerapkan metode up-selling untuk menawarkan produk dengan nilai lebih tinggi dan tetap berkaitan dengan produk yang dipilih konsumen. | Agile dengan model Extreme Programming (XP) | Persamaan Sama-sama menggunakan e-commerce dan up-selling untuk menawarkan produk yang harganya lebih tinggi kepada pelanggan. Perbedaan Penelitian sebelumnya menggunakan Agile/Extreme Programming pada Berkah Profil, sedangkan penelitian saya menggunakan RUP untuk mengembangkan sistem Brand Street Culture dengan menambahkan up-selling sebagai pelengkap cross-selling. |
|  | Annastasya Tiflathurrahimma Dede Wira Trise Putra Ganda Yoga Swara, Minarni & Busran (2025) | Toko Kampoenk Djat | Implementasi Sistem Informasi Pemesanan dan Penjualan Furniture Dengan Metode Upselling | Menghasilkan sistem penjualan berbasis website dengan metode upselling untuk menawarkan produk bernilai lebih tinggi. Hasil kuesioner dari 26 responden memperoleh rata-rata 59,82% dan sistem dinilai cukup layak. | Waterfall, Laravel 10, dan Upselling | Persamaan Sama-sama mengembangkan e-commerce dengan menerapkan upselling. Perbedaan Penelitian sebelumnya berfokus pada penjualan furniture, sedangkan penelitian saya berfokus pada produk fashion streetwear dan menggabungkan upselling dengan cross-selling. |
|  | Rizal Amegia Saputra (2015) | Toko On Komputer | Penerapan Metode Cross Selling dan Upselling pada Aplikasi Web E-Commerce | Menghasilkan aplikasi e-commerce dengan penerapan cross-selling dan upselling untuk mengoptimalkan penjualan. | Waterfall, UML, Cross Selling dan Upselling | Persamaan Sama-sama menerapkan cross-selling dan upselling pada e-commerce. Perbedaan Penelitian sebelumnya berfokus pada penjualan komputer, sedangkan penelitian saya berfokus pada fashion streetwear dengan mengembangkan sistem yang sudah ada. |
|  | Fernando Halim Ardie Halim Wijaya & Wiyono (2022) | PT. Citra Warna Muliatama | Analisis dan Perancangan E-Commerce Berbasis WebDengan   Penerapan   Sistem   Perekomendasian Menggunakan Metode Collaborative FilteringSerta Metode Up, Down, CrossSelling | Menghasilkan e-commerce berbasis web dengan sistem rekomendasi menggunakan Collaborative Filtering serta up-selling, down-selling, dan cross-selling. | Collaborative Filtering, Up Selling, Down Selling, Cross Selling | Persamaan Sama-sama menggunakan e-commerce dengan penerapan up-selling dan cross-selling. Perbedaan Penelitian sebelumnya menggunakan Collaborative Filtering untuk rekomendasi, sedangkan penelitian saya berfokus pada pengembangan sistem yang sudah ada dengan menambahkan up-selling pada Brand Street Culture. |
|  | Muhamad Alda Ibnu Sajali Alfarizi Rangkuti Rizky Alvio Purba (2026) | PT Perkebunan Nusantara III | Sistem Informasi Pemesanan Produk Online Berbasis Website dengan Penerapan CRM dan Strategi Upselling untuk Mendukung Pertumbuhan Bisnis dan Engangment Pelanggan | Menghasilkan sistem pemesanan berbasis website dengan CRM dan upselling yang membantu meningkatkan efisiensi pemesanan dan nilai transaksi. | CRM dan Upselling | Persamaan Sama-sama menerapkan upselling pada sistem penjualan berbasis website. Perbedaan Penelitian sebelumnya menggabungkan CRM dan upselling, sedangkan penelitian saya fokus pada pengembangan e-commerce fashion dengan upselling sebagai pelengkap cross-selling. |
|  | Santi Purwanti Jaja Rakhmayudhi Dian Perdiansyah Sahrul Ramdan (2023) | Miftahul Huda Mosque Prosperity Council | Wireframe Website Interface Design Miftahul Huda Mosque Prosperity Council Using the Design Thinking Method | Menghasilkan rancangan wireframe antarmuka website yang dapat digunakan sebagai dasar dalam pengembangan sistem informasi. | Design Thinking | Persamaan Sama-sama merancang sistem berbasis website sesuai dengan kebutuhan pengguna. Perbedaan: Penelitian sebelumnya berfokus pada perancangan wireframe menggunakan Design Thinking, sedangkan penelitian saya berfokus pada pengembangan e-commerce fashion dengan penerapan upselling sebagai pelengkap cross-selling. |

Penelitian (Prabowo 2022) membahas penerapan upselling pada e-commerce Berkah Profil untuk menawarkan produk dengan nilai lebih tinggi menggunakan metode Agile model Extreme Programming (XP).

- Perbedaan Objek Penelitian

Penelitian terdahulu dilakukan pada Berkah Profil yang menjual produk dekorasi rumah. Sementara itu, penelitian saya dilakukan pada Brand Street Culture yang menjual produk streetwear, seperti kaos, long sleeve, celana, topi, dan aksesori.

- Perbedaan Metode Pengembangan Sistem

Penelitian terdahulu menggunakan metode Agile dengan model Extreme Programming (XP), yang meliputi perencanaan, desain, pengkodean, dan pengujian. Sementara itu, penelitian saya menggunakan metode Rational Unified Process (RUP), yang terdiri dari tiga tahap, yaitu Inception, Elaboration, dan Construction.

- Perbedaan Penerapan Fitur Upselling

Penelitian terdahulu menerapkan fitur upselling pada halaman detail barang. Ketika pelanggan memilih suatu barang, sistem secara otomatis menampilkan penawaran barang dari kategori yang sama dengan harga dan ukuran yang naik satu tingkat dari barang yang dipilih.

Sementara itu, penelitian saya menerapkan fitur upselling pada halaman pesanan selesai. Setelah pelanggan menyelesaikan pesanan, sistem menampilkan rekomendasi produk yang berkaitan dengan produk yang telah dibeli, tetapi memiliki tingkatan lebih tinggi, yaitu dari reguler ke premium atau eksklusif, berdasarkan produk yang ditentukan oleh admin. Penawaran juga disertai informasi perbedaan kualitas bahan dan harga agar pelanggan dapat mempertimbangkan produk yang direkomendasikan. Pelanggan tetap dapat menolak penawaran tersebut.

- Perbedaan Fitur yang Dikembangkan

Penelitian terdahulu berfokus pada pembangunan aplikasi penjualan online dengan penerapan fitur upselling. Sementara itu, penelitian saya mengembangkan sistem e-commerce Brand Street Culture dengan menambahkan fitur upselling, fitur diskon, pengembangan metode pembayaran, perbaikan tampilan antarmuka, serta penyempurnaan tampilan ulasan produk.

## Sistem Informasi

Sistem informasi merupakan suatu sistem yang memanfaatkan teknologi informasi untuk mengelola data dan mendukung proses kerja dalam suatu organisasi. Sistem informasi tidak hanya digunakan untuk menyimpan data, tetapi juga dapat mengintegrasikan proses bisnis, data, dan pengguna sehingga informasi dapat dikelola dan disajikan sesuai dengan kebutuhan. Penerapan sistem informasi dapat membantu organisasi dalam meningkatkan efektivitas dan efisiensi proses kerja serta menyediakan informasi yang dapat digunakan sebagai pendukung dalam pelaksanaan kegiatan dan pengambilan keputusan (Aldi, A., and Ikaputra 2023).

Menurut (Indrawan and Jaja 2018) , sistem informasi merupakan suatu sistem yang terdapat dalam organisasi yang digunakan untuk memenuhi kebutuhan pengolahan transaksi serta mendukung kegiatan operasional, manajerial, dan strategi organisasi. Sistem informasi berperan dalam mengolah data menjadi informasi yang dapat digunakan untuk membantu pihak yang berkepentingan dalam menjalankan kegiatan dan mengambil keputusan. Pemanfaatan sistem informasi juga dapat meningkatkan efisiensi dan efektivitas dalam pengelolaan data sehingga informasi yang dibutuhkan dapat diperoleh dengan lebih mudah.

## Rational Unified Process (RUP)

Rational Unified Process (RUP) merupakan metode pengembangan perangkat lunak yang digunakan secara terstruktur dalam proses pengembangan sistem. RUP membantu pengembang dalam mengatur proses pengembangan mulai dari identifikasi kebutuhan sistem, analisis dan perancangan, hingga implementasi sistem. Dalam penerapannya, RUP memiliki beberapa tahapan yang dilakukan secara berurutan untuk menghasilkan sistem sesuai dengan kebutuhan pengguna (Aldi, A., and Ikaputra 2023).

Pada penelitian ini, penggunaan RUP dibatasi sampai tiga fase, yaitu :

- **Inception**** **

Inception merupakan tahap awal pada RUP yang digunakan untuk menentukan ruang lingkup dan kebutuhan dasar sistem. Tahap ini mencakup pemodelan proses bisnis serta identifikasi kebutuhan fungsional dan nonfungsional sebagai dasar untuk proses analisis, perancangan, dan pengembangan sistem selanjutnya (Purwanti 2026).

- **Elaboration**

Menurut (Supriatna, Fatimah, and Nurrohman 2022), Elaboration merupakan tahap perancangan aplikasi yang menghasilkan pemodelan menggunakan Use Case Diagram, Activity Diagram, Sequence Diagram, dan Class Diagram sebagai dasar untuk pembangunan aplikasi pada tahap Construction.

- **Construction**

Construction merupakan tahap implementasi yang dilakukan dengan menerapkan hasil analisis dan perancangan ke dalam sistem. Pada tahap ini, komponen dan fitur sistem mulai dibangun sesuai dengan rancangan yang telah dibuat sebelumnya sehingga menghasilkan sistem yang dapat digunakan oleh pengguna (Nur Zaman, Maulana, and Dwicahya Supriatman 2026).

## E-Commerce

e-commerce merupakan teknologi yang digunakan untuk mendukung kegiatan jual beli dalam bidang perdagangan. Penerapan e-commerce memungkinkan proses penjualan dan pembelian dilakukan secara lebih efisien melalui sistem berbasis web. Dalam penerapannya, e-commerce dapat menyediakan informasi mengenai produk, seperti katalog, ketersediaan stok, dan rincian produk, serta membantu pengguna dalam melakukan transaksi secara online (M. T. Hidayat, Nuryasin, and Marthasari 2023).

## Website

Menurut (Affif Valensyah and Irnawati 2024) ,website merupakan kumpulan halaman yang saling terhubung dan digunakan untuk menyajikan berbagai jenis informasi kepada pengguna, seperti teks, gambar, animasi, suara, maupun gabungan dari beberapa elemen tersebut. Website dapat bersifat statis maupun dinamis sesuai dengan kebutuhan dan fungsi yang diterapkan dalam suatu sistem.

## HTML

HTML (HyperText Markup Language) merupakan bahasa dasar yang digunakan untuk membangun struktur sebuah halaman web. HTML berfungsi mengatur susunan berbagai elemen yang terdapat pada halaman, seperti teks, gambar, tautan, dan formulir, sehingga informasi dapat ditampilkan secara terstruktur pada website (Mardiansyah et al. 2025).

##  Upselling 

Upselling merupakan strategi pemasaran yang dilakukan dengan menawarkan produk alternatif yang memiliki nilai lebih tinggi atau kualitas yang lebih baik dibandingkan produk yang sebelumnya dipilih oleh pelanggan. Penawaran tersebut tetap disesuaikan dengan kebutuhan dan minat pelanggan sehingga produk yang direkomendasikan masih memiliki keterkaitan dengan produk yang dipilih (Puwanti and Sari 2026).

Tujuan strategi upselling adalah meningkatkan nilai transaksi yang dilakukan oleh pelanggan serta meningkatkan pendapatan yang diperoleh dalam setiap transaksi. Hal tersebut dilakukan dengan menawarkan produk yang memiliki nilai lebih tinggi dibandingkan produk yang sebelumnya dipilih pelanggan (Oktaviani.J et al. 2024).

Menurut (Ardiansah et al. 2024), penerapan upselling memberikan manfaat bagi pelanggan maupun perusahaan. Bagi pelanggan, upselling memberikan pilihan produk atau layanan yang lebih baik dan sesuai dengan kebutuhan. Bagi perusahaan, upselling dapat membantu meningkatkan keuntungan dan nilai transaksi dari pelanggan yang sudah ada. Selain itu, penerapan upselling juga dapat meningkatkan customer lifetime value serta customer engagement melalui penawaran yang lebih sesuai dengan kebutuhan pelanggan. Dengan demikian, upselling dapat menjadi strategi untuk meningkatkan nilai transaksi sekaligus membangun hubungan yang lebih baik dengan pelanggan.

Upselling merupakan strategi penjualan yang dilakukan dengan menawarkan produk sejenis yang memiliki nilai jual lebih tinggi dibandingkan produk yang sebelumnya dipilih oleh pelanggan. Penawaran tersebut memberikan alternatif bagi pelanggan untuk memperoleh produk dengan kualitas atau manfaat yang lebih baik sesuai dengan kebutuhannya. Menurut (Tiflathurrahimma et al. 2025),penerapan upselling dalam sistem informasi pemesanan dan penjualan berbasis website dapat membantu menawarkan produk bernilai lebih tinggi serta memberikan informasi mengenai spesifikasi produk yang dijual. Dengan demikian, upselling dapat diterapkan sebagai salah satu upaya untuk memberikan pilihan produk yang lebih beragam dan membuka peluang peningkatan nilai transaksi.

Menurut (Priambodo and Prehanto 2022), upselling merupakan metode penjualan yang dilakukan dengan menawarkan produk sejenis yang memiliki kualitas, kuantitas, atau harga lebih tinggi dibandingkan produk yang sedang dilihat oleh pelanggan. Metode ini bertujuan memberikan alternatif produk kepada pelanggan sehingga pelanggan dapat mempertimbangkan pilihan yang lebih sesuai dengan kebutuhan mereka. Dalam penelitian tersebut, metode upselling diterapkan pada halaman detail produk bersama dengan metode cross-selling pada aplikasi penjualan berbasis website. Berdasarkan penelitian tersebut, upselling dapat dijadikan sebagai salah satu pendekatan dalam pengembangan sistem e-commerce untuk menawarkan produk dengan nilai yang lebih tinggi kepada pelanggan.

## Diskon

Diskon merupakan potongan harga yang diberikan kepada konsumen dalam pembelian suatu produk selama periode tertentu. Menurut (Lestari 2021), diskon menjadi salah satu strategi promosi yang digunakan dalam kegiatan e-commerce untuk menarik minat konsumen dalam melakukan pembelian. Pemberian diskon memungkinkan konsumen memperoleh produk dengan harga yang lebih rendah dibandingkan harga normal, sehingga dapat menjadi salah satu pertimbangan dalam mengambil keputusan pembelian.

## Payment Gateway

Menurut (Djuwitaningrum and Jati 2025), payment gateway merupakan layanan pembayaran digital yang dapat diintegrasikan ke dalam sistem e-commerce untuk memfasilitasi transaksi secara online. Penerapan layanan ini memungkinkan pelanggan melakukan pembayaran melalui berbagai metode pembayaran yang tersedia. Selain memberikan kemudahan dalam bertransaksi, integrasi payment gateway juga dapat mendukung efisiensi dan keamanan proses pembayaran serta meningkatkan kepercayaan pelanggan terhadap transaksi online.

## Data Base

Database merupakan bagian penting dalam pengembangan sistem informasi yang berfungsi untuk mendukung proses pengelolaan dan penggunaan data pada suatu sistem. Pada sistem berbasis website, database digunakan untuk mengelola data secara terstruktur sehingga data yang dibutuhkan oleh sistem dapat disimpan dan digunakan dengan baik. Oleh karena itu, perancangan database perlu disesuaikan dengan kebutuhan pengguna dan alur data yang terdapat pada sistem (Pradipta, Wintoro, and Budiyanto 2022).

Pada sistem e-commerce, database digunakan untuk menyimpan, mengelola, dan menyediakan data yang diperlukan dalam setiap proses transaksi. Data produk digunakan untuk menampilkan informasi mengenai nama produk, harga, kategori, dan ketersediaan produk. Sementara itu, data pelanggan, pesanan, dan transaksi digunakan untuk mencatat informasi pembelian serta riwayat transaksi pelanggan. Dengan pengelolaan data yang terstruktur, informasi dapat disimpan dan diakses dengan lebih mudah sesuai dengan kebutuhan sistem (Baihaqi et al. 2024).

## Mysql

Menurut (Dylan and Tony 2024), MySQL merupakan sistem basis data yang digunakan dalam pengembangan aplikasi berbasis website untuk mendukung penyimpanan dan pengelolaan data. Penggunaan MySQL sebagai basis data memungkinkan aplikasi website mengelola informasi yang dibutuhkan sesuai dengan fungsi sistem yang dikembangkan.

## UML

Unified Modeling Language (UML) merupakan bahasa pemodelan yang digunakan untuk menganalisis dan merancang sistem informasi berorientasi objek. UML membantu menggambarkan struktur dan proses sistem secara visual sehingga dapat mempermudah pengembang dalam memahami kebutuhan dan rancangan sistem (Purwanti et al. 2024).

- **Use Case Diagram**

Use Case Diagram merupakan salah satu diagram dalam Unified Modeling Language (UML) yang digunakan untuk menggambarkan interaksi antara aktor dengan sistem. Diagram ini memberikan gambaran mengenai konteks interaksi dalam sistem serta menunjukkan fungsionalitas yang dibutuhkan oleh aktor untuk mencapai tujuannya. Dengan demikian, Use Case Diagram dapat digunakan untuk menggambarkan kebutuhan fungsional dan batasan interaksi antara aktor dengan sistem (Kurniawan 2018).

- **Activity Diagram**

Activity Diagram merupakan salah satu diagram dalam Unified Modeling Language (UML) yang digunakan untuk menggambarkan aliran aktivitas dalam suatu sistem. Diagram ini menunjukkan urutan proses yang terjadi mulai dari aktivitas awal hingga aktivitas selesai. Selain itu, Activity Diagram dapat menggambarkan aliran data atau kontrol serta aksi yang dilakukan oleh aktor dan sistem. Dengan demikian, diagram ini membantu menjelaskan proses kerja suatu fitur secara lebih terstruktur dan mudah dipahami (Sunarsa et al. 2024).

- **Robustness Diagram**

Menurut (Safitri, Wicaksono, and Saputra 2018), Robustness Diagram merupakan diagram yang menggambarkan objek dan perilaku sistem berdasarkan Use Case yang telah dibuat. Diagram ini merupakan gabungan antara konsep Class Diagram dan Activity Diagram yang digunakan untuk menunjukkan objek serta alur perilaku yang terlibat dalam suatu proses sistem.

- **Class Diagram**

Class Diagram merupakan diagram UML yang digunakan untuk menggambarkan struktur kelas dalam suatu sistem. Diagram ini menunjukkan atribut, fungsi, serta hubungan antar kelas. Class Diagram membantu menggambarkan struktur sistem secara lebih terorganisir dan mudah dipahami (Sunarsa et al. 2024).

- **Sequence  Diagram**

Sequence Diagram merupakan diagram UML yang digunakan untuk menggambarkan interaksi antarobjek dalam suatu sistem berdasarkan urutan waktu. Diagram ini menunjukkan pesan atau proses yang terjadi antara aktor dan objek selama suatu aktivitas berlangsung. Sequence Diagram membantu menjelaskan alur interaksi sistem secara terstruktur dan mudah dipahami (Sunarsa et al. 2024).

## BPMN

Business Process Model and Notation (BPMN) merupakan bahasa pemodelan grafis yang digunakan untuk menggambarkan proses bisnis dalam suatu organisasi. BPMN dapat menunjukkan aktivitas, alur proses, serta aliran informasi antar pihak yang terlibat sehingga proses bisnis lebih mudah dipahami dan dianalisis (Yunitarini and Hastarita 2016).

## Figma

Figma merupakan perangkat lunak yang digunakan untuk merancang tampilan antarmuka dan prototipe sistem. Figma memungkinkan perancangan berbagai elemen antarmuka, seperti tata letak, warna, teks, tombol, dan navigasi. Selain itu, Figma dapat digunakan untuk menggambarkan alur interaksi pengguna dengan sistem melalui prototipe. Dengan demikian, rancangan tampilan sistem dapat dibuat dan diperlihatkan sebelum masuk ke tahap pengembangan (Okty Dea Pratama and Suwarni 2022).

## Black Box Testing 

Black Box Testing merupakan metode pengujian perangkat lunak yang dilakukan dengan melihat fungsi dari sisi luar aplikasi tanpa memperhatikan struktur kode program. Pengujian ini berfokus pada tampilan, input, dan keluaran sistem untuk mengetahui apakah fungsi yang tersedia telah berjalan sesuai dengan yang diharapkan (T. Hidayat and Putri 2019).

# Objek dan Metode Penelitian

## Objek Penelitian

### Profil Brand Steet Culture

Brand Street Culture adalah salah satu brand lokal yang bergerak pada bidang fashion streetwear dengan karakter gaya kasual dan urban. Brand ini mulai berdiri pada tahun 2020 yang didirikan oleh sekelompok anak muda kreatif dengan ketertarikan terhadap budaya jalanan. Ketertarikan tersebut kemudian diwujudkan melalui berbagai produk fashion, seperti kaos, long sleeve, celana, topi, dan aksesoris. Setiap produk Street Culture dirancang dengan desain orisinal serta menyesuaikan perkembangan tren fashion yang ada. Produk-produk tersebut juga memiliki karakter yang kuat, mengedepankan kebebasan berekspresi dan kreativitas yang menjadi bagian dari gaya generasi muda. Hal tersebut menjadikan Street Culture mulai dikenal oleh kalangan anak muda yang memiliki ketertarikan terhadap fashion streetwear.

Saat ini, proses penjualan produk Street Culture masih menggunakan sistem pre-order (PO) melalui platform Instagram. Konsumen melakukan pemesanan terlebih dahulu sebelum produk diproses ke tahap produksi. Kegiatan produksi dilakukan secara rumahan dengan kapasitas yang masih terbatas, namun tetap memperhatikan kualitas produk serta ketepatan waktu dalam penyelesaian pesanan. Selain sebagai tempat produksi, lokasi tersebut juga digunakan untuk menyimpan produk yang dimiliki oleh Street Culture.

Seluruh kegiatan produksi dan penyimpanan produk dilakukan di Jalan Raya Panglejar No. 27, Kabupaten Subang, Jawa Barat. Lokasi tersebut sekaligus menjadi pusat operasional Brand Street Culture dalam menjalankan kegiatan usahanya.

### Sejarah Brand Street Culture

Street Culture merupakan brand yang mulai berkembang sejak tahun 2020 dengan mengangkat karakter fashion streetwear dan budaya jalanan. Brand ini dibentuk oleh sekelompok anak muda yang memiliki ketertarikan terhadap gaya berpakaian tersebut. Kehadiran Street Culture didasari oleh keinginan untuk menghasilkan produk fashion lokal yang dapat menjadi bagian dari identitas serta bentuk ekspresi anak muda dalam menjalani aktivitas sehari-hari. Selain menghasilkan produk, Street Culture juga menjadikan kreativitas sebagai bagian dari identitas brand dengan membawa nuansa gaya urban yang dekat dengan kehidupan generasi muda.

Pada awal menjalankan kegiatan usahanya, proses pemasaran produk Street Culture dilakukan melalui Instagram dengan menerapkan sistem pre-order (PO). Konsumen terlebih dahulu melakukan pemesanan secara daring sebelum produk diproses. Penerapan sistem tersebut disesuaikan dengan kondisi produksi Street Culture yang pada saat itu masih memiliki kapasitas terbatas, sehingga memberikan fleksibilitas dalam memenuhi pesanan yang masuk. Seiring berjalannya kegiatan pemasaran, Street Culture mulai memperoleh perhatian dari kalangan anak muda melalui produk yang memiliki ciri khas desain serta tetap mempertahankan kualitasnya. Perkembangan teknologi digital kemudian menjadi salah satu peluang bagi Street Culture untuk meningkatkan kegiatan usahanya. Pemanfaatan teknologi tersebut diarahkan pada pengembangan sistem informasi e-commerce sebagai sarana pendukung proses penjualan. Pengembangan sistem ini diharapkan dapat membuat kegiatan penjualan menjadi lebih efektif serta membantu Street Culture dalam menjangkau pasar yang lebih luas.

### Visi dan Misi 

- **Visi**

Menjadikan Street Culture sebagai brand streetwear lokal yang memiliki jangkauan luas di kalangan generasi muda dengan menghadirkan produk fashion yang berkualitas, kreatif, inovatif, serta memiliki karakter gaya urban yang autentik.

- **Misi**

- Menghadirkan produk fashion lokal dengan konsep dan desain yang khas sebagai bentuk kreativitas serta representasi karakter generasi muda.

- Mempertahankan kualitas bahan dan proses pembuatan produk agar dapat memberikan rasa nyaman serta memenuhi kepuasan konsumen.

- Menciptakan pengembangan ide dan inovasi secara berkelanjutan pada produk untuk membangun dan memperkuat identitas Street Culture sebagai brand streetwear lokal.

### Struktur Organisasi Brand Street Culture

### Tugas dan Fungsi Organisasi

Struktur organisasi Brand Street Culture menerapkan sistem kerja yang sederhana dan kolektif. Setiap anggota memiliki kedudukan yang setara dan keputusan dilakukan melalui musyawarah. Adapun pembagian tugas dalam Brand Street Culture terdiri atas:

- **Owner**

Bertanggung jawab mengarahkan kegiatan brand, mengambil keputusan, menjaga kualitas produk, serta mengelola hubungan dengan supplier dan pihak luar.

- **Tim Desain**

Bertugas membuat desain produk yang sesuai dengan identitas Street Culture dan perkembangan tren fashion urban.

- **Tim Produksi**

Bertanggung jawab dalam pengadaan bahan baku dan proses produksi secara rumahan dengan memperhatikan kualitas serta ketepatan waktu.

- **Tim Media Sosial**

Bertugas mengelola promosi, konten, komunikasi dengan konsumen, serta pemesanan melalui platform digital, khususnya Instagram.

## Metode Penelitian

### Kerangka Berfikir

### Metode Pengumpulan Data

##### Observasi

Observasi dilakukan untuk memahami proses penjualan dan pengelolaan produk pada Brand Street Culture serta mengidentifikasi permasalahan yang terjadi. Observasi dilaksanakan di Jalan Raya Panglejar No. 27, Kabupaten Subang, Jawa Barat, pada 15 September 2026. Berdasarkan hasil pengamatan, konsumen dapat memilih produk dan ukuran serta mendapatkan penawaran produk tambahan, seperti penawaran topi ketika memilih baju, melalui fitur cross-selling. Penawaran tersebut berfokus pada produk tambahan yang berkaitan dengan produk yang dipilih. Kondisi ini menjadi peluang untuk mengembangkan penawaran produk dengan memberikan pilihan yang memiliki kualitas dan nilai lebih tinggi, seperti bahan yang lebih premium, melalui penambahan fitur upselling. Selain itu, belum tersedia fitur diskon, pembayaran masih menggunakan QRIS, dan beberapa tampilan halaman masih perlu disederhanakan. Berdasarkan permasalahan tersebut, peneliti mengembangkan sistem dengan menambahkan fitur upselling, diskon, payment gateway, serta mengembangkan antarmuka.

##### Wawancara

Wawancara dilakukan pada 15 September 2026 dengan Owner, Tim Desain, Tim Produksi, dan Tim Media Sosial Brand Street Culture. Wawancara dilakukan untuk memperoleh informasi mengenai proses penjualan, pengelolaan produk, pemasaran, serta kebutuhan dalam pengembangan sistem e-commerce.

Berdasarkan hasil wawancara, diketahui bahwa proses penjualan Brand Street Culture membutuhkan sistem yang dapat menyediakan informasi produk, mendukung proses transaksi, serta memberikan rekomendasi produk kepada pelanggan. Dalam proses penawaran produk, terdapat kebutuhan untuk memberikan alternatif produk dengan nilai yang lebih tinggi sebagai bentuk upselling. Selain itu, diperlukan fitur diskon, metode pembayaran yang lebih beragam melalui payment gateway, serta tampilan antarmuka yang lebih sederhana dan mudah digunakan.

Berdasarkan hasil wawancara tersebut, kebutuhan pengembangan sistem diarahkan pada penerapan upselling sebagai pendekatan utama, serta pengembangan fitur diskon, payment gateway, dan tampilan antarmuka untuk mendukung proses penjualan dan memberikan kemudahan bagi pelanggan.

##### Studi Literatur

Metode studi literatur dilakukan dengan mengumpulkan dan mempelajari berbagai referensi yang relevan, seperti buku, jurnal ilmiah, artikel, dan penelitian terdahulu yang berkaitan dengan sistem informasi e-commerce, strategi upselling, metode pengembangan sistem, serta penjualan berbasis digital. Kegiatan ini dilakukan untuk memperoleh landasan teori dan informasi yang dapat mendukung proses penelitian dan pengembangan sistem.

Melalui studi literatur, peneliti memperoleh pemahaman mengenai konsep e-commerce dan penerapan pendekatan upselling dalam proses penjualan. Literatur yang dipelajari digunakan sebagai acuan dalam melakukan analisis, perancangan, dan pengembangan sistem informasi e-commerce pada Brand Street Culture agar sesuai dengan kebutuhan penelitian.

### Metode Pengembangan Sistem

Penelitian ini menggunakan metode pengembangan sistem Rational Unified Process (RUP) yang memiliki proses terstruktur, dilakukan secara iteratif, serta menerapkan pendekatan berorientasi objek. Dalam penelitian ini, RUP mencakup tiga tahapan utama, yaitu Inception, Elaboration, dan Construction.

##### Inception ( Perencaan Awal )

Tahap Inception merupakan tahap awal dalam pengembangan sistem yang bertujuan untuk memahami proses bisnis, mengidentifikasi permasalahan, serta menentukan kebutuhan awal pada proses penjualan Brand Street Culture. Pada tahap ini dilakukan pengumpulan informasi mengenai kondisi sistem yang sedang berjalan dan kebutuhan pengguna sebagai dasar dalam menentukan ruang lingkup serta pengembangan sistem e-commerce yang akan dilakukan.

###### Business Modelling

Business Modelling dilakukan untuk menggambarkan alur proses bisnis penjualan pada Brand Street Culture sebelum dan sesudah pengembangan sistem e-commerce. Proses penjualan dimulai dari penyediaan produk dan informasi produk, kemudian produk dipromosikan melalui media sosial untuk menarik konsumen. Konsumen dapat melihat produk, memilih produk dan ukuran, kemudian melakukan pemesanan. Pada proses tersebut telah terdapat penawaran produk tambahan melalui cross-selling, seperti penawaran topi ketika konsumen memilih baju. Selanjutnya konsumen melakukan checkout dan pembayaran, kemudian pesanan diproses, dikemas, dan dikirim kepada konsumen. Berdasarkan proses bisnis tersebut, sistem e-commerce dikembangkan dengan menambahkan upselling untuk memberikan alternatif produk atau bahan dengan nilai lebih tinggi, fitur diskon, payment gateway, serta pengembangan antarmuka agar proses pembelian dapat dilakukan dengan lebih mudah dan sederhana.

Pada pengembangan fitur upselling, admin terlebih dahulu menentukan produk, seperti reguler, premium, dan eksklusif, serta mengelola informasi bahan dan harga setiap produk. Setelah pelanggan menyelesaikan pesanan, sistem menampilkan rekomendasi produk sejenis yang memiliki tingkatan lebih tinggi berdasarkan produk yang telah dibeli. Pelanggan dapat melihat informasi produk yang direkomendasikan dan memilih untuk melanjutkan pembelian atau mengabaikan penawaran tersebut. Apabila pelanggan melanjutkan pembelian, sistem memprosesnya sebagai transaksi tersendiri sehingga pesanan sebelumnya tetap tercatat sesuai kondisi semula.

###### System Requirement

Tahap ini bertujuan untuk menentukan kebutuhan sistem berdasarkan permasalahan dan proses bisnis yang telah dianalisis. Kebutuhan tersebut menjadi acuan dalam menentukan fungsi dan fitur yang akan dikembangkan pada sistem e-commerce Brand Street Culture.

##### Elaboration (Analisis & Desain)

Tahap Elaboration merupakan tahap analisis dan perancangan sistem berdasarkan kebutuhan yang telah diperoleh pada tahap Inception. Pada tahap ini dilakukan perancangan proses sistem, struktur data, dan tampilan antarmuka sebagai acuan dalam proses pembangunan sistem e-commerce Brand Street Culture. Kegiatan pada tahap ini meliputi:

###### Desain Sistem

Desain sistem dilakukan untuk menggambarkan fungsi dan alur kerja sistem yang akan dikembangkan. Perancangan sistem menggunakan beberapa diagram UML, yaitu:

- **Use Case Diagram:** menggambarkan aktor yang terlibat serta fungsi yang dapat dilakukan dalam sistem.

- **Activity Diagram:** menggambarkan alur aktivitas atau proses yang terjadi pada setiap fungsi sistem.

- **Robustness Diagram:** menggambarkan hubungan antara aktor, antarmuka (boundary), proses (control), dan data atau objek (entity) dalam menjalankan suatu fungsi sistem. Diagram ini digunakan untuk memperjelas hubungan antara proses bisnis dan komponen sistem sebelum dilanjutkan ke perancangan struktur kelas.

- **Class Diagram:** menggambarkan struktur kelas, atribut, serta hubungan antar kelas dalam sistem.

- **Sequence Diagram:** menggambarkan urutan interaksi antara aktor dan sistem dalam menjalankan suatu proses.

###### Desain Database

Desain database dilakukan untuk menentukan struktur data yang diperlukan dalam sistem e-commerce Brand Street Culture. Perancangan mencakup tabel, atribut, serta hubungan antar data yang digunakan untuk mendukung pengelolaan produk, pelanggan, transaksi, diskon, pembayaran, dan upselling.

###### Desain Antarmuka

Desain antarmuka merupakan tahap perancangan tampilan halaman website yang memperhatikan kemudahan pengguna dalam memahami informasi dan menjalankan fungsi sistem. Perancangan dilakukan dengan mengatur tata letak, navigasi, serta elemen visual pada halaman e-commerce Brand Street Culture agar lebih sederhana dan mudah digunakan. Pada penelitian ini, desain antarmuka dibuat menggunakan Figma sebagai acuan dalam proses implementasi sistem.

##### Construction

Tahap Construction merupakan tahap pembangunan sistem berdasarkan hasil analisis dan perancangan yang telah dilakukan pada tahap sebelumnya. Pada tahap ini sistem e-commerce Brand Street Culture dikembangkan sesuai dengan rancangan yang telah dibuat. Kegiatan pada tahap ini meliputi:

###### Black Box Testing

Black Box Testing merupakan pengujian yang dilakukan untuk memastikan setiap fitur sistem berjalan sesuai dengan fungsi yang telah ditentukan. Pengujian dilakukan dengan memberikan input dan memeriksa output yang dihasilkan tanpa melihat kode program. Pengujian ini bertujuan untuk mengetahui apakah setiap fitur pada sistem e-commerce Brand Street Culture telah berjalan sesuai dengan kebutuhan dan rancangan yang ditetapkan.

# Hasil dan Pembahasan

## Inception (Perencanaan Awal)

### Business Modelling

Business Modelling menggambarkan alur penjualan e-commerce Brand Street Culture, mulai dari pelanggan melihat dan memilih produk, login, hingga melakukan checkout dan pembayaran QRIS. Admin mengelola pesanan, memverifikasi pembayaran, dan memperbarui status pengiriman. Pelanggan dapat melihat resi dan riwayat pembelian serta memberikan ulasan, sedangkan owner dapat melihat laporan dan statistik penjualan.

### System Requirement

##### Kebutuan informasi

Kebutuhan informasi merupakan data yang diperlukan untuk mendukung proses penjualan dan pengelolaan sistem e-commerce Brand Street Culture. Informasi yang dibutuhkan meliputi data produk, kategori, bahan, harga, diskon, pelanggan, pesanan, pembayaran, pengiriman, ulasan, serta data upselling dan cross-selling. Informasi tersebut digunakan untuk mendukung proses penyajian produk, transaksi, penawaran produk, pembayaran, dan pengelolaan penjualan.

| **Kebutuhan Informasi** | **Keterangan** |
| --- | --- |
| Informasi Produk | Nama, gambar, deskripsi, harga, ukuran, dan stok produk. |
| Informasi Bahan | Informasi bahan yang digunakan sebagai pilihan dalam proses upselling. |
| Informasi Diskon | Besaran potongan harga dan produk yang mendapatkan diskon. |
| Informasi Pelanggan | Data akun pelanggan yang digunakan dalam proses transaksi. |
| Informasi Pesanan | Produk yang dipesan, jumlah, total harga, dan status pesanan. |
| Informasi Pembayaran | Informasi metode dan status pembayaran melalui payment gateway. |
| Informasi Pengiriman | Nomor resi dan status pengiriman pesanan. |
| Informasi Ulasan | Penilaian dan ulasan pelanggan terhadap produk. |
| Informasi Upselling | produk, kategori atau jenis produk, bahan, harga, dan ketersediaan produk yang digunakan untuk menampilkan rekomendasi produk dengan tingkatan lebih tinggi berdasarkan produk yang telah dibeli pelanggan. |
| Informasi Cross-selling | Produk tambahan yang direkomendasikan berdasarkan produk yang dipilih. |

##### Kebutuhan Fungsional 

Kebutuhan Fungsional merupakan kebutuhan yang menjelaskan fungsi utama yang harus tersedia pada sistem informasi e-commerce Brand Street Culture. Kebutuhan ini mencakup fungsi bagi Tamu, Pelanggan, Admin, dan Owner, mulai dari pengelolaan produk, transaksi, cross-selling, upselling, diskon, payment gateway, ulasan, hingga pengelolaan pesanan dan laporan penjualan. Adapun kebutuhan fungsional sistem ditunjukkan pada tabel berikut.

| **No** | **Kode SRS** | **Aktor** | **Deskripsi** |
| --- | --- | --- | --- |
| 1 | SRS-F-1 | Tamu | Sistem menyediakan fitur melihat daftar produk tanpa harus melakukan login. |
| 2 | SRS-F-2 |  | Sistem menyediakan fitur pencarian produk berdasarkan nama atau kategori produk. |
| 3 |  |  | Sistem menyediakan fitur registrasi |
| 4 | SRS-F-3 | Pelanggan | Login pelanggan untuk dapat mengakses fitur pembelian. |
| 5 | SRS-F-4 |  | Sistem menyediakan fitur melihat daftar produk serta detail informasi produk. |
| 6 | SRS-F-5 |  | Sistem menyediakan fitur pengelolaan keranjang belanja dan proses checkout pembelian produk. |
| 7 | SRS-F-6 |  | Sistem menampilkan rekomendasi produk terkait (cross-selling) berdasarkan produk yang dipilih. |
| 8 | SRS-F-7 |  | Sistem menyediakan fitur upselling dengan menawarkan pilihan bahan dengan kualitas dan nilai yang lebih tinggi dari produk produk yang suda di beli awal. |
| 9 | SRS-F-8 |  | Sistem menyediakan fitur diskon dan menampilkan potongan harga pada produk yang memiliki diskon. |
| 10 | SRS-F-9 |  | Sistem menyediakan proses pembayaran melalui payment gateway dengan metode pembayaran yang tersedia. |
| 12 | SRS-F-10 |  | Sistem menampilkan riwayat pembelian serta informasi status pesanan pelanggan. Pelacakan pengiriman dilakukan melalui aplikasi J&T Express menggunakan nomor resi yang diinput oleh admin. |
| 13 | SRS-F-11 |  | Sistem menyediakan fitur bagi pelanggan untuk memberikan ulasan terhadap produk yang telah dibeli. |
| 14 | SRS-F-12 | Admin | Sistem menyediakan fitur login bagi admin untuk mengakses halaman pengelolaan sistem. |
| 15 | SRS-F-13 |  | Sistem menyediakan fitur pengelolaan data pengguna dan data produk yang meliputi tambah, ubah, hapus, dan melihat data. |
| 16 | SRS-F-14 |  | Sistem menyediakan fitur pengelolaan upselling bagi admin untuk menentukan produk, kategori atau jenis produk, informasi bahan, dan harga yang digunakan sebagai dasar rekomendasi produk dengan tingkatan lebih tinggi. |
| 17 | SRS-F-15 |  | Sistem menyediakan fitur pengelolaan diskon pada produk. |
| 18 | SRS-F-16 |  | Sistem menyediakan fitur pengelolaan pesanan, pemantauan pembayaran, serta penginputan nomor resi pengiriman J&T Express. |
| 19 | SRS-F-17 |  | Sistem menyediakan fitur verifikasi status pembayaran melalui payment gateway untuk memastikan status pembayaran transaksi pelanggan. |
| 20 | SRS-F-17 | Owner | Sistem menyediakan fitur login bagi Owner untuk mengakses laporan dan statistik penjualan serta melakukan verifikasi pembayaran melalui payment gateway. |

##### Kebutuhan Non-Fungsional

Kebutuhan Non-Fungsional merupakan kebutuhan yang berkaitan dengan kualitas sistem di luar fungsi utama. Kebutuhan ini meliputi kinerja, keamanan, kemudahan penggunaan, kompatibilitas, dan pemeliharaan sistem informasi e-commerce Brand Street Culture. Adapun kebutuhan non-fungsional sistem ditunjukkan pada tabel berikut.

| **NO SRS** | **DESKRIPSI** |
| --- | --- |
| SRS-NF-01 | Sistem mampu memberikan respons terhadap permintaan pengguna dalam waktu maksimal 3 detik dengan tingkat ketersediaan layanan minimal 95%. |
| SRS-NF-02 | Sistem menerapkan mekanisme keamanan untuk melindungi data dan akses pengguna dari penggunaan yang tidak sah. |
| SRS-NF-03 | Tampilan sistem dirancang responsif, sederhana, dan mudah dipahami pada berbagai ukuran perangkat. |
| SRS-NF-04 | Sistem dapat dioperasikan pada lingkungan hosting yang mendukung teknologi PHP dan database MySQL. |
| SRS-NF-05 | Sistem mendukung proses pemeliharaan melalui pengelolaan backup data dan pengaturan batas waktu sesi pengguna (session timeout). |

- **Kebutuhan Perangkat Lunak**

| **No** | **Perangkat Lunak** | **Keterangan** |
| --- | --- | --- |
| 1 | Windows 10 | Sebagai sistem operasi |
| 2 | Figma | Digunakan untuk mendesign UI UX |
| 3 | Visual Studio Code | Digunakan untuk editor PHP,HTML,CSS,Java Script |
| 4 | XAMPP | Aplikasi untuk web server |
| 5 | Google Chrome dan Safari | Untuk mengakses aplikasi system |
| 6 | MySQL | Digunakan sebagai database |
| 7 | CodeIgniter | Digunakan sebagai framework dalam pengembangan sistem informasi e-commerce. |
| 8 | Midtrans | Digunakan sebagai payment gateway untuk mendukung proses pembayaran pada sistem. |

- **Kebutuhan Perangkat ****Keras**

| **No** | **Perangkat Keras** | **Spesifikasi** |
| --- | --- | --- |
| 1 | Processor | Intel Core i3 |
| 2 | Memory | 4GB DDR3 |
| 3 | Storage | SSD 256GB / HDD 512GB |
| 4 | Mouse | Standar |
| 5 | Keyboard | Standar |
| 6 | Monitor | 14” Inci HD |

## Elaboration (Analisis & Desain)

### Desain Sistem

#### Use Case Diagram

##### Use Case Keseluruhan

###### Definisi Use Case

- Tamu

| **No** | **Use Case** | **Deskripsi** |
| --- | --- | --- |
| UC-T01 | Lihat Produk | Sistem menampilkan daftar dan detail produk kepada tamu tanpa perlu login. |
| UC-T02 | Cari Produk | Sistem menyediakan fitur pencarian produk berdasarkan nama atau kategori tanpa login. |
| UC-T03 | Registrasi | Tamu melakukan pendaftaran akun untuk dapat menggunakan fitur pembelian. |
| UC-T04 | Lihat Diskon Produk | Sistem menampilkan informasi diskon produk kepada tamu, termasuk harga sebelum dan sesudah diskon, tanpa perlu login. |

- Pelanggan

| **No** | **Use Case** | **Deskripsi** |
| --- | --- | --- |
| UC-P01 | Login dan Logout | Pelanggan melakukan autentikasi untuk mengakses sistem. |
| UC-P02 | Lihat Produk | Sistem menampilkan daftar dan detail produk kepada pelanggan. |
| UC-P03 | Cari Produk | Pelanggan mencari produk berdasarkan nama atau kategori. |
| UC-P04 | Kelola Keranjang | Pelanggan menambahkan, mengubah, atau menghapus produk dalam keranjang belanja. |
| UC-P05 | Checkout | Pelanggan melakukan konfirmasi pembelian dan membuat pesanan. |
| UC-P06 | Pembayaran Via Payment Gateway | Pelanggan membayar pesanan melalui payment gateway dengan metode pembayaran yang tersedia. |
| UC-P07 | Lihat Rekomendasi Produk Cross-selling | Sistem menampilkan produk terkait berdasarkan produk yang dipilih pelanggan. |
| UC-P08 | Lihat Penawaran Upselling | Sistem menampilkan rekomendasi produk sejenis dengan tingkatan lebih tinggi pada halaman pesanan selesai berdasarkan produk yang telah dibeli pelanggan. Rekomendasi dilengkapi informasi bahan dan harga, serta memberikan pilihan kepada pelanggan untuk melanjutkan pembelian atau menolak penawaran. |
| UC-P9 | Lihat Diskon Produk | Sistem menampilkan potongan harga pada produk yang memiliki diskon. |
| UC-P10 | Lihat Riwayat Pembelian | Sistem menampilkan daftar transaksi yang pernah dilakukan pelanggan. |
| UC-P11 | Lihat Nomor Resi | Sistem menampilkan nomor resi pengiriman yang telah diinput oleh admin untuk pelacakan melalui aplikasi J&T Express. |
| UC-P12 | Beri Ulasan | Pelanggan memberikan penilaian atau komentar terhadap produk yang telah dibeli. |

- Admin

| **No** | **Use Case** | **Deskripsi** |
| --- | --- | --- |
| UC-A01 | Login Admin | Admin melakukan autentikasi untuk mengakses sistem. |
| UC-A02 | Kelola Data Pengguna | Admin mengelola data pengguna (tambah, ubah, hapus, lihat). |
| UC-A03 | Kelola Produk | Admin mengelola data produk (tambah, ubah, hapus, lihat). |
| UC-A04 | Kelola Kategori | Admin mengelola kategori produk. |
| UC-A05 | Kelola Upselling | Admin mengatur bahan yang ditawarkan sebagai pilihan dengan nilai lebih tinggi. |
| UC-A06 | Kelola Diskon Produk | Admin mengatur diskon pada produk. |
| UC-A07 | Kelola Pesanan | Admin mengelola data pesanan pelanggan, melakukan verifikasi pembayaran pelanggan, memasukkan nomor resi J&T Express setelah pesanan dikirim. |

- Owner

| **No** | **Use Case** | **Deskripsi** |
| --- | --- | --- |
| UC-O01 | Login Owner | Owner melakukan autentikasi untuk mengakses sistem. |
| UC-O02 | Lihat Laporan Penjualan | Owner melihat laporan penjualan yang tersedia pada sistem. |
| UC-O03 | Lihat Statistik Penjualan | Owner melihat statistik atau grafik kinerja penjualan. |

###### Definisi Aktor

| **No** | **Use Case** | **Deskripsi** |
| --- | --- | --- |
| A1 | Tamu | Pengguna yang mengakses sistem tanpa melakukan login. Tamu hanya dapat melihat daftar dan detail produk serta mencari produk yang tersedia pada sistem. |
| A2 | Pelanggan | Pengguna yang telah terdaftar dan melakukan login ke dalam sistem untuk melakukan pembelian produk, melakukan pembayaran melalui payment gateway, melihat rekomendasi produk, penawaran upselling, dan diskon produk, melihat riwayat dan status pesanan, melihat nomor resi, serta memberikan ulasan produk. |
| A3 | Admin | Pengguna yang memiliki hak akses untuk mengelola data sistem, termasuk data pengguna, produk, kategori, pilihan upselling, diskon produk, dan pesanan, serta melakukan verifikasi pembayaran dan input nomor resi pengiriman. |
| A4 | Owner | Pengguna yang memiliki hak akses untuk memantau laporan dan statistik penjualan sebagai bahan evaluasi kinerja sistem, tanpa melakukan pengelolaan data operasional. |

##### Skenario Use Case

###### Use Case Lihat Produk (Tamu dan Pelanggan)

- Aktor: Tamu dan Pelanggan

- Kondisi Awal: Tamu atau Pelanggan dapat mengakses website

- Hal yang Diharapkan: Tamu dan Pelanggan dapat melihat daftar produk dan detail produk

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Tamu atau Pelanggan membuka halaman daftar produk. | Sistem menampilkan daftar produk yang tersedia. |
| **2** | Tamu atau Pelanggan memilih salah satu produk. | Sistem menampilkan halaman detail produk (Lihat Detail Produk). |
| **3** |  | Sistem menampilkan nama, gambar, deskripsi, dan harga produk. |
| **Ekstensi Lihat Diskon (jika produk sedang diskon)** |
| **No** | **Aksi Aktor** | **Aksi Sitem** |
| 1E | Tamu atau Pelanggan melihat daftar produk. | Sistem menampilkan harga asli, potongan, dan harga setelah diskon pada produk yang sedang diskon (Lihat Diskon). |
| **Ekstensi Lihat Rekomendasi Cross-Selling (jika ada produk terkait)** |
| **No** | **Aksi Aktor** | **Aksi Sitem** |
| 1E | Tamu atau Pelanggan melihat halaman detail produk. | Sistem menampilkan produk lain yang berkaitan dengan produk tersebut (Lihat Rekomendasi Cross-Selling). |
| 2E | Tamu atau pelanggan memilih salah satu produk rekomendasi. | Sistem menampilkan halaman detail produk yang dipilih. |

###### Use Case Registrasi (Tamu)

- Aktor: Tamu

- Kondisi Awal: Tamu mengakses website, belum login, dan belum memiliki akun

- Hal yang Diharapkan: Akun baru berhasil dibuat sehingga tamu dapat login dan menggunakan fitur pembelian

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Tamu membuka halaman website. | Sistem menampilkan halaman utama dan katalog produk. |
| **2** | Tamu memilih menu “Daftar” atau “Registrasi”. | Sistem menampilkan form registrasi. |
| **3** | Tamu mengisi data registrasi (nama, email, dan kata sandi). | Sistem menerima data yang diisi tamu. |
| **4** | Tamu menekan tombol “Daftar”. | Sistem memeriksa kelengkapan dan kesesuaian data (Validasi Data Registrasi). |
| **5** |  | Sistem menyimpan akun baru ke dalam data pengguna. |
| **6** |  | Sistem menampilkan pesan “Registrasi berhasil”. |
| **Alternatif A Data Tidak Lengkap atau Tidak Valid** |
|  | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Tamu mengosongkan isian atau mengisi data yang tidak sesuai, lalu menekan tombol “Daftar”. |  |
| 2A |  | Sistem mendeteksi data tidak lengkap atau tidak valid. |
| 3A |  | Sistem menampilkan pesan kesalahan pada isian yang bermasalah. |
| 4A | Tamu memperbaiki data. | Sistem kembali memeriksa data (kembali ke langkah 4 skenario utama). |

###### Use Case Cari Produk (Tamu Dan Pelanggan)

- Aktor: Tamu dan Pelanggan

- Kondisi Awal: Tamu atau Pelanggan mengakses website

- Hal yang Diharapkan: Tamu dan Pelanggan dapat menemukan produk yang dicari dan melihat detailnya

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Tamu atau Pelanggan membuka halaman website. | Sistem menampilkan halaman utama dan katalog produk. |
| **2** | Tamu atau Pelanggan memasukkan kata kunci pada kolom pencarian atau memilih kategori produk. | Sistem menerima kata kunci atau kategori yang dipilih. |
| **3** | Tamu atau Pelanggan menekan tombol “Cari”. | Sistem memproses pencarian produk berdasarkan kata kunci atau kategori. |
| **4** |  | Sistem menampilkan daftar produk hasil pencarian (Lihat Hasil Pencarian). |
| **5** | Tamu atau Pelanggan memilih salah satu produk dari hasil pencarian. | Sistem menampilkan halaman detail produk (Lihat Detail Produk). |
| **Alternatif A Produk Tidak Ditemukan** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Tamu atau Pelanggan  memasukkan kata kunci yang tidak sesuai. |  |
| 2A |  | Sistem tidak menemukan produk. |
| 3A |  | Sistem menampilkan pesan “Produk tidak ditemukan”. |

###### Use case Kelola Keranjang (Pelanggan)

- Aktor: Pelanggan

- Kondisi Awal: Pelanggan sudah login ke sistem

- Hal yang Diharapkan: Isi keranjang belanja pelanggan sesuai dengan produk yang ditambah, diubah jumlahnya, atau dihapus

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Pelanggan membuka halaman detail produk. | Sistem menampilkan detail produk yang dipilih. |
| **2** | Pelanggan menekan tombol “Tambah ke Keranjang. | Sistem menyimpan produk ke keranjang belanja (Tambah Produk ke Keranjang). |
| **3** | Pelanggan membuka halaman keranjang. | Sistem menampilkan daftar produk di keranjang beserta total harga. |
| **4** | Pelanggan mengubah jumlah produk. | Sistem memperbarui jumlah produk dan total harga (Ubah Jumlah Produk). |
| **5** | Pelanggan menghapus produk dari keranjang. | Sistem menghapus produk dan memperbarui total harga (Hapus Produk dari Keranjang). |
| **Alternatif A Keranjang Kosong** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Pelanggan membuka halaman keranjang yang belum berisi produk. |  |
| 2A |  | Sistem mendeteksi keranjang belum berisi produk. |
| 3A |  | Sistem menampilkan pesan “Keranjang masih kosong”. |

###### Use Case Checkout (Pelanggan)

- Aktor: Pelanggan

- Kondisi Awal: pelanggan sudah login dan berada di halaman katalog produk

- Hal yang Diharapkan: data pesanan tersimpan dan pembayaran berhasil melalui payment gateway

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Pelanggan membuka halaman katalog produk. | Sistem menampilkan daftar produk yang tersedia. |
| **2** | Pelanggan memilih salah satu produk (Pilih Produk). | Sistem menampilkan halaman detail produk (Lihat Detail Produk). |
| **3** | Pelanggan memilih ukuran produk (Pilih Ukuran) lalu menekan tombol Checkout. | Sistem menampilkan halaman checkout beserta formulir data diri. |
| **4** | Pelanggan mengisi data diri dan alamat pengiriman (Input Data Diri). | Sistem memeriksa data yang diisi. |
| **5** | Pelanggan menekan tombol Simpan. | Sistem menyimpan data diri dan data pesanan (Simpan Data Diri). |
| **6** |  | Sistem menampilkan halaman pembayaran melalui payment gateway. |
| **7** | Pelanggan memilih metode pembayaran dan menyelesaikan pembayaran (Pembayaran Via Payment Gateway). | Sistem menerima konfirmasi pembayaran dan mengubah status pesanan menjadi sudah dibayar. |
| **8** |  | Sistem menampilkan pesan bahwa pesanan berhasil. |
| **Alternatif A Data Diri Belum Lengkap** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Pelanggan menekan tombol Simpan dengan data yang belum lengkap. | Sistem menampilkan pesan bahwa data harus diisi dengan lengkap. |
| 2A |  | Sistem menyimpan data (kembali ke langkah 5 skenario utama). |
| **Alternatif B Ukuran Belum Dipilih** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1B | Pelanggan menekan tombol Checkout tanpa memilih ukuran. | Sistem menampilkan pesan agar pelanggan memilih ukuran terlebih dahulu. |
| **Alternatif C Pembayaran Gagal atau Dibatalkan** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1C | Pelanggan membatalkan pembayaran atau pembayaran tidak berhasil. | Sistem menampilkan pesan pembayaran gagal dan status pesanan tetap belum dibayar. |
| 2C | Pelanggan memilih membayar ulang. | Sistem menampilkan kembali halaman pembayaran. |

###### Use Case Lihat Diskon Produk (Pelanggan)

- Aktor: Tamu dan Pelanggan

- Kondisi Awal: aktor membuka website (Tamu tidak perlu login)

- Hal yang Diharapkan: sistem menampilkan produk yang sedang diskon beserta harga setelah diskon

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Tamu Atau Pelanggan membuka halaman daftar produk (Lihat Produk). | Sistem menampilkan daftar produk yang tersedia. |
| **2** |  | Sistem menandai produk yang sedang diskon dan menampilkan harga asli serta harga setelah diskon. |
| **3** | Tamu Atau Pelanggan memilih salah satu produk yang sedang diskon. | Sistem menampilkan halaman detail produk (Lihat Detail Produk). |
| **4** |  | Sistem menampilkan potongan harga dan harga akhir setelah diskon (Tampilkan Harga Setelah Diskon). |
| **Ekstensi Pilih Produk Diskon (jika aktor ingin membeli produk diskon)** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1E | Tamu Atau Pelanggan memilih produk diskon tersebut untuk dibeli (Tamu diminta login atau registrasi terlebih dahulu). | Sistem memakai harga setelah diskon pada pesanan. |
| **Alternatif A Tidak Ada Produk Diskon** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Tamu Atau Pelanggan membuka halaman daftar produk saat tidak ada diskon. | Sistem hanya menampilkan produk dengan harga normal. |

###### Use Case Lihat Riwayat Pembelian (Pelanggan)

- Aktor: Pelanggan

- Kondisi Awal: pelanggan sudah login

- Hal yang Diharapkan: sistem menampilkan daftar pesanan yang pernah dibuat pelanggan beserta detailnya

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Pelanggan memilih menu Riwayat Pembelian. | Sistem mengambil data pesanan milik pelanggan. |
| **2** |  | Sistem menampilkan daftar pesanan (nomor pesanan, tanggal, total, dan status) dari yang terbaru (Tampilkan Daftar Pesanan). |
| **3** | Pelanggan memilih salah satu pesanan. | Sistem menampilkan detail pesanan: produk, ukuran, jumlah, harga, dan alamat pengiriman (Lihat Detail Pesanan). |
| **Ekstensi Lihat Status Pesanan (jika pelanggan ingin mengecek status)** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1E | Pelanggan melihat status pesanan pada detail pesanan. | Sistem menampilkan status pembayaran dan status pesanan saat ini (misalnya belum dibayar, diproses, dikirim, selesai). |
| **Alternatif A Tidak Ada Riwayat Pembelian** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Pelanggan memilih menu Riwayat Pembelian dan belum pernah memesan. | Sistem menampilkan pesan bahwa belum ada riwayat pembelian. |

###### Use Case Lihat Nomor Resi (Pelanggan)

- Aktor: Pelanggan

- Kondisi Awal: pelanggan sudah login dan sudah memiliki pesanan

- Hal yang Diharapkan: pelanggan diarahkan ke tracking J&T untuk melihat posisi paket

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Pelanggan memilih menu “Pesanan”. | Sistem menampilkan daftar pesanan aktif. |
| **2** | Pelanggan memilih salah satu pesanan. | Sistem menampilkan detail pesanan. |
| **3** |  | Sistem menampilkan nomor resi dan tombol “Lacak Pesanan”. |
| **4** | Pelanggan mengklik tombol “Lacak Pesanan”. | Sistem mengarahkan ke link tracking J&T. |
| **5** |  | Sistem membuka aplikasi/website J&T. |
| **Alternatif A Belum Ada Nomor Resi** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Pelanggan membuka menu “Pesanan”. | Sistem mendeteksi nomor resi belum tersedia. |
| 2A |  | Sistem menampilkan “Pesanan sedang diproses”. Tombol “Lacak Pesanan” belum aktif. |

###### Use Case Beri Ulasan (Pelanggan)

- Aktor: Pelanggan

- Kondisi Awal: pelanggan sudah login dan memiliki pesanan yang sudah selesai

- Hal yang Diharapkan: ulasan tersimpan, dan pelanggan dapat melihat penawaran produk tingkat lebih tinggi di daftar pesanan selesai

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Pelanggan memilih menu “Beri Ulasan”. | Sistem menampilkan daftar pesanan yang sudah selesai. |
| **2** | Pelanggan memilih salah satu pesanan. | Sistem menampilkan form ulasan. |
| **3** | Pelanggan mengisi rating dan komentar, lalu mengklik “Kirim Ulasan”. | Sistem memeriksa dan menyimpan ulasan. |
| **4** |  | Sistem menampilkan pesan “Ulasan berhasil dikirim”. |
| **Ekstensi Lihat Penawaran Upselling (tampil di daftar pesanan selesai)** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1E |  | Sistem menampilkan penawaran produk sejenis dengan tingkat lebih tinggi di samping setiap pesanan selesai (misalnya reguler ke premium atau eksklusif). |
| 2E | Pelanggan memilih penawaran (opsional). | Sistem menampilkan detail produk yang ditawarkan. |
| 3E | Pelanggan tidak memilih penawaran. | Sistem tetap menampilkan daftar pesanan selesai. |
| **Alternatif A Rating Belum Diisi** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Pelanggan mengklik “Kirim Ulasan” tanpa rating. | Sistem meminta pelanggan mengisi rating dan ulasan tidak disimpan. |
| **Alternatif B Belum Ada Pesanan Selesai** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1B | Pelanggan memilih menu “Beri Ulasan”. | Sistem menampilkan pesan “Belum ada pesanan selesai”. |

###### Use Case Login (Owner, Pelanggan, Admin)

- Aktor: Pelanggan, Admin, dan Owner

- Kondisi Awal: aktor sudah memiliki akun dan berada di halaman login

- Hal yang Diharapkan: aktor berhasil masuk dan diarahkan ke halaman sesuai perannya

| **Skenario Utama** |
| --- |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| **1** | Aktor membuka halaman login. | Sistem menampilkan form login. |
| **2** | Aktor mengisi email dan password lalu mengklik tombol “Login”. | Sistem memeriksa email dan password (Validasi Data Login). |
| **3** |  | Sistem mengenali peran aktor dan membuka halaman sesuai peran: Pelanggan ke halaman beranda, Admin ke dashboard admin, Owner ke dashboard owner. |
| **Alternatif A Email atau Password Salah** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Aktor mengisi email atau password yang salah. | Sistem menampilkan pesan “Email atau password salah”. |
| 2A | Aktor mengisi ulang data login. | Sistem memeriksa kembali (kembali ke langkah 2 skenario utama). |
| **Alternatif B Data Login Belum Diisi** |
| **No** | **Aksi Aktor** | **Aksi Sistem** |
| 1A | Aktor mengklik “Login” dengan kolom masih kosong. | Sistem menampilkan pesan agar email dan password diisi. |

###### Use case Kelola Data Pengguna (Admin)

###### Use Case Kelola Data Produk (Admin)

###### Use Case Kelola Kategori (Admin)

###### Use case Kelola Upselling (Admin)

###### Use Case Kelola Diskon Produk (Admin)

###### Use Case Kelola Pesanan (Admin)

###### Use Case Lihat Laporan Penjualan (Owner)

###### Use Case Lihat Stastik Penjualan (Owner)

### Desain Data Base

### Desain Antarmuka

## Construction (Implementasi & Test)

### Implementasi Sistem

### Black Box Testing

# DAFTAR PUSTAKA
