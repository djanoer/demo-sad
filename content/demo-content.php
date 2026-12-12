<?php
/**
 * Structured Demo Content Repository (ID & EN)
 *
 * All demo copy, verified facts, placeholder products, gallery items, and
 * promo/news entries live here so real client content can replace them later
 * without modifying any theme templates.
 *
 * STRICT COMPLIANCE:
 * - Zero prices anywhere.
 * - All product, gallery, and promo entries are clearly marked DEMO / CONTOH.
 * - Credibility contains ONLY verified facts.
 * - Email and WhatsApp are explicit placeholders until OQ-03 is resolved.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns all bilingual section content and seed datasets.
 *
 * @return array<string, mixed>
 */
function sad_get_demo_content() {
	return array(
		'hero'        => array(
			'demo_ribbon' => array(
				'id' => 'SITUS DEMO — Seluruh produk, galeri, dan promo adalah CONTOH tanpa harga',
				'en' => 'DEMO SITE — All products, gallery items, and promos are SAMPLES with no prices',
			),
			'eyebrow'     => array(
				'id' => 'Tabanan, Bali · Berdiri ' . SAD_ESTABLISHED_YEAR,
				'en' => 'Tabanan, Bali · Established ' . SAD_ESTABLISHED_YEAR,
			),
			'headline'    => array(
				'id' => 'PT Sumber Air Dewa',
				'en' => 'PT Sumber Air Dewa',
			),
			'tagline'     => array(
				'id' => 'Drink From The Fountain of Gods — Air Mineral Kemasan (AMDK) & Minuman Craft Merek SUADE dari Tabanan, Bali.',
				'en' => 'Drink From The Fountain of Gods — Bottled Mineral Water (AMDK) & SUADE Craft Beverages from Tabanan, Bali.',
			),
			'subcopy'     => array(
				'id' => 'Pratinjau konsep website WordPress resmi yang menampilkan dua lini usaha utama perusahaan serta kemudahan pengelolaan konten mandiri melalui admin WordPress.',
				'en' => 'A concept WordPress website preview showcasing both core product lines and self-managed content publishing via WordPress admin.',
			),
			'cta_primary' => array(
				'id' => 'Jelajahi Produk Demo',
				'en' => 'Explore Demo Products',
			),
			'cta_secondary' => array(
				'id' => 'Lihat Cerita Merek',
				'en' => 'Read Brand Story',
			),
		),

		'story'       => array(
			'eyebrow'    => array(
				'id' => 'Cerita Merek',
				'en' => 'Brand Story',
			),
			'heading'    => array(
				'id' => 'Lahir di Tabanan, Menyatukan Kemurnian Air & Seni Peracikan',
				'en' => 'Born in Tabanan, Uniting Pure Water & Craft Beverage Heritage',
			),
			'lead'       => array(
				'id' => 'Berdiri sejak 2022 di Desa Bantas, Selemadeg Timur, Tabanan, Bali, PT Sumber Air Dewa mengembangkan dua lini produk minuman yang saling melengkapi: Air Minum Dalam Kemasan (AMDK) dan lini minuman beralkohol craft merek SUADE (wine, bir, dan spirits).',
				'en' => 'Established in 2022 in Desa Bantas, Selemadeg Timur, Tabanan, Bali, PT Sumber Air Dewa develops two complementary beverage lines: Bottled Mineral Water (AMDK) and the SUADE craft beverage portfolio (wine, beer, and spirits).',
			),
			'body'       => array(
				'id' => 'Dengan dukungan izin cukai NPPBKC yang terbit pada 29 Oktober 2026 serta penggunaan bahan baku pilihan impor Eropa, perusahaan terus membangun kualitas produksi yang konsisten untuk konsumen lokal Bali dan mitra perhotelan.',
				'en' => 'Backed by its NPPBKC excise licence issued on 29 October 2026 and selected European raw-material imports, the company focuses on consistent production quality for local Bali consumers and hospitality partners.',
			),
			'pillars'    => array(
				array(
					'number'   => '01',
					'title_id' => 'Berdiri Sejak 2022',
					'title_en' => 'Established Since 2022',
					'text_id'  => 'Berlokasi di Selemadeg Timur, Kabupaten Tabanan, Bali dengan fasilitas produksi sendiri.',
					'text_en'  => 'Located in Selemadeg Timur, Tabanan Regency, Bali with dedicated production facilities.',
				),
				array(
					'number'   => '02',
					'title_id' => 'Dua Lini Terpisah',
					'title_en' => 'Two Distinct Lines',
					'text_id'  => 'AMDK air mineral kemasan untuk kebutuhan sehari-hari dan merek SUADE (21+) untuk segmen craft.',
					'text_en'  => 'AMDK bottled mineral water for everyday hydration and the SUADE brand (21+) for craft beverages.',
				),
				array(
					'number'   => '03',
					'title_id' => 'Legalitas & Kualitas',
					'title_en' => 'Compliance & Quality',
					'text_id'  => 'Berizin resmi NPPBKC (29 Oktober 2026) dan menggunakan bahan baku impor dari Eropa.',
					'text_en'  => 'Licensed with NPPBKC (29 October 2026) and crafted with raw materials imported from Europe.',
				),
			),
		),

		'profile'     => array(
			'eyebrow'     => array(
				'id' => 'Profil Perusahaan',
				'en' => 'Company Profile',
			),
			'heading'     => array(
				'id' => 'Profil PT Sumber Air Dewa',
				'en' => 'PT Sumber Air Dewa Profile',
			),
			'intro'       => array(
				'id' => 'PT Sumber Air Dewa adalah perusahaan produsen minuman yang berdiri pada tahun 2022 dan berbasis di Tabanan, Bali, dengan fokus pada kualitas produksi yang legal dan terukur.',
				'en' => 'PT Sumber Air Dewa is a beverage producer established in 2022 and based in Tabanan, Bali, focused on licensed, consistent beverage production.',
			),
			'facts'       => array(
				array(
					'label_id' => 'Didirikan & Lokasi',
					'label_en' => 'Established & Base',
					'value_id' => '2022 · Tabanan, Bali',
					'value_en' => '2022 · Tabanan, Bali',
					'note_id'  => 'Beroperasi di Desa Bantas, Selemadeg Timur.',
					'note_en'  => 'Operating in Desa Bantas, Selemadeg Timur.',
				),
				array(
					'label_id' => 'Lini Produksi',
					'label_en' => 'Product Lines',
					'value_id' => 'SUADE & AMDK',
					'value_en' => 'SUADE & AMDK',
					'note_id'  => 'Wine, bir, dan spirits (SUADE) serta air mineral kemasan (AMDK).',
					'note_en'  => 'Wine, beer, and spirits (SUADE) plus bottled mineral water (AMDK).',
				),
				array(
					'label_id' => 'Izin Cukai Resmi',
					'label_en' => 'Excise Licence',
					'value_id' => 'NPPBKC · 29 Okt 2026',
					'value_en' => 'NPPBKC · 29 Oct 2026',
					'note_id'  => 'Izin NPPBKC terbit resmi pada 29 Oktober 2026.',
					'note_en'  => 'Official NPPBKC excise licence issued on 29 October 2026.',
				),
				array(
					'label_id' => 'Bahan Baku & Aktivitas',
					'label_en' => 'Sourcing & Presence',
					'value_id' => 'Impor Eropa · Reli',
					'value_en' => 'European Imports · Rally',
					'note_id'  => 'Menggunakan bahan baku impor Eropa serta mendukung sponsor reli.',
					'note_en'  => 'Uses European raw-material imports and supports rally sponsorship.',
				),
			),
			'summary'     => array(
				'id' => 'Perusahaan memproduksi rangkaian minuman beralkohol merek SUADE (wine, bir, dan spirits) yang memanfaatkan bahan baku impor Eropa dengan izin cukai NPPBKC resmi, berdampingan dengan lini Air Minum Dalam Kemasan (AMDK) untuk kebutuhan konsumsi sehari-hari.',
				'en' => 'The company produces the SUADE portfolio of wine, beer, and spirits crafted with European raw-material imports under its official NPPBKC excise licence, alongside its Bottled Mineral Water (AMDK) line for everyday consumption.',
			),
			'address_lbl' => array(
				'id' => 'Alamat Resmi',
				'en' => 'Official Address',
			),
			'social_lbl'  => array(
				'id' => 'Profil LinkedIn',
				'en' => 'LinkedIn Profile',
			),
		),

		'products_section' => array(
			'eyebrow'      => array(
				'id' => 'Katalog Produk Demo',
				'en' => 'Demo Product Catalogue',
			),
			'heading'      => array(
				'id' => 'Dua Lini Produk PT Sumber Air Dewa',
				'en' => 'Two Product Lines of PT Sumber Air Dewa',
			),
			'disclaimer'   => array(
				'id' => 'Seluruh entri di bawah adalah CONTOH / DEMO tanpa harga dan tanpa fitur belanja online. Daftar produk, foto, dan spesifikasi resmi akan menggantikan contoh ini setelah data perusahaan dikonfirmasi.',
				'en' => 'All entries below are DEMO / SAMPLE items with no prices and no online shop. Official product lists, photography, and specifications will replace these examples once confirmed by the company.',
			),
			'amdk_label'   => array(
				'id' => 'Lini 01 — AMDK (Air Minum Dalam Kemasan)',
				'en' => 'Line 01 — AMDK (Bottled Mineral Water)',
			),
			'amdk_title'   => array(
				'id' => 'Air Mineral Kemasan (AMDK)',
				'en' => 'Bottled Mineral Water (AMDK)',
			),
			'amdk_desc'    => array(
				'id' => 'Contoh struktur tampilan katalog air mineral kemasan untuk segala usia. Ukuran kemasan di bawah ini bersifat placeholder generik.',
				'en' => 'Sample catalogue layout for bottled mineral water suitable for all ages. Packaging sizes shown below are generic demo placeholders.',
			),
			'suade_label'  => array(
				'id' => 'Lini 02 — SUADE (Khusus 21+)',
				'en' => 'Line 02 — SUADE (21+ Only)',
			),
			'suade_title'  => array(
				'id' => 'SUADE — Craft Beer, Wine & Spirits',
				'en' => 'SUADE — Craft Beer, Wine & Spirits',
			),
			'suade_desc'   => array(
				'id' => 'Contoh entri katalog berdasarkan gaya bir SUADE yang tercatat di Untappd. Khusus pengunjung berusia 21 tahun ke atas. Tidak menampilkan harga maupun transaksi online.',
				'en' => 'Sample catalogue entries referencing verified SUADE beer styles on Untappd. Strictly for visitors aged 21 and older. No prices or online ordering.',
			),
		),

		'products'    => array(
			// Line 1: AMDK (3 generic demo entries, no prices).
			array(
				'slug'           => 'amdk-600ml-demo',
				'line'           => SAD_LINE_AMDK,
				'menu_order'     => 10,
				'demo_image'     => 'demo-amdk-600ml.svg',
				'title_id'       => 'Air Mineral Kemasan 600 ml',
				'title_en'       => 'Bottled Mineral Water 600 ml',
				'variant_id'     => 'Placeholder Kemasan Botol 600 ml',
				'variant_en'     => 'Generic 600 ml Bottle Placeholder',
				'summary_id'     => 'Contoh entri katalog AMDK ukuran botol praktis 600 ml untuk kebutuhan harian, acara, dan perhotelan.',
				'summary_en'     => 'Sample AMDK catalogue entry representing a convenient 600 ml bottle for daily hydration, events, and hospitality.',
				'description_id' => 'Halaman detail contoh ini menunjukkan bagaimana setiap varian AMDK PT Sumber Air Dewa dapat ditampilkan lengkap dengan informasi kemasan, deskripsi produk, dan catatan penyajian melalui admin WordPress — tanpa menampilkan harga dan tanpa fitur toko online.',
				'description_en' => 'This sample detail page demonstrates how each PT Sumber Air Dewa AMDK variant can be presented with packaging details, product descriptions, and serving notes managed in WordPress admin — without prices or e-commerce.',
				'notes_id'       => 'Kategori: Air Minum Dalam Kemasan (AMDK) · Segala usia · Data kemasan bersifat placeholder demo.',
				'notes_en'       => 'Category: Bottled Mineral Water (AMDK) · All ages · Packaging details are generic demo placeholders.',
				'serving_id'     => 'Saran tampilan demo: sajikan dingin atau suhu ruang. Spesifikasi asli diisi sesudah konfirmasi klien.',
				'serving_en'     => 'Demo display note: serve chilled or at room temperature. Official specifications to be added after client confirmation.',
			),
			array(
				'slug'           => 'amdk-1500ml-demo',
				'line'           => SAD_LINE_AMDK,
				'menu_order'     => 20,
				'demo_image'     => 'demo-amdk-1500ml.svg',
				'title_id'       => 'Air Mineral Kemasan 1,5 L',
				'title_en'       => 'Bottled Mineral Water 1.5 L',
				'variant_id'     => 'Placeholder Kemasan Botol 1,5 L',
				'variant_en'     => 'Generic 1.5 L Bottle Placeholder',
				'summary_id'     => 'Contoh entri katalog AMDK ukuran botol besar 1,5 liter untuk meja makan keluarga, restoran, dan perjalanan.',
				'summary_en'     => 'Sample AMDK catalogue entry representing a 1.5-liter family bottle for dining tables, restaurants, and travel.',
				'description_id' => 'Entri contoh ini memperlihatkan fleksibilitas admin WordPress untuk menambah atau memperbarui varian ukuran botol AMDK secara mandiri, lengkap dengan foto produk asli perusahaan di tahap produksi.',
				'description_en' => 'This sample entry showcases how WordPress admin allows adding or updating AMDK bottle sizes independently, ready to receive official product photography in production.',
				'notes_id'       => 'Kategori: Air Minum Dalam Kemasan (AMDK) · Segala usia · Ukuran kemasan merupakan placeholder demo.',
				'notes_en'       => 'Category: Bottled Mineral Water (AMDK) · All ages · Bottle volume is a generic demo placeholder.',
				'serving_id'     => 'Saran tampilan demo: ideal untuk penyajian bersama. Detail resmi menunggu konfirmasi OQ-01.',
				'serving_en'     => 'Demo display note: ideal for shared table service. Official details pending OQ-01 confirmation.',
			),
			array(
				'slug'           => 'amdk-19l-gallon-demo',
				'line'           => SAD_LINE_AMDK,
				'menu_order'     => 30,
				'demo_image'     => 'demo-amdk-19l.svg',
				'title_id'       => 'Air Mineral Galon 19 L',
				'title_en'       => 'Mineral Water Gallon 19 L',
				'variant_id'     => 'Placeholder Kemasan Galon 19 L',
				'variant_en'     => 'Generic 19 L Gallon Placeholder',
				'summary_id'     => 'Contoh entri katalog AMDK kemasan galon 19 liter untuk rumah tangga, perkantoran, dan kebutuhan operasional.',
				'summary_en'     => 'Sample AMDK catalogue entry representing a 19-liter gallon container for homes, offices, and daily operations.',
				'description_id' => 'Struktur halaman produk ini siap menampung informasi kapasitas galon, informasi distribusi lokal, dan kontak pemesanan resmi begitu data klien tersedia.',
				'description_en' => 'This product page structure is ready to hold official gallon specifications, local distribution details, and verified contact instructions once supplied by the client.',
				'notes_id'       => 'Kategori: Air Minum Dalam Kemasan (AMDK) · Segala usia · Contoh struktur katalog demo.',
				'notes_en'       => 'Category: Bottled Mineral Water (AMDK) · All ages · Sample catalogue structure for demo.',
				'serving_id'     => 'Saran tampilan demo: untuk dispenser rumah & kantor. Detail resmi menunggu konfirmasi OQ-01.',
				'serving_en'     => 'Demo display note: suited for home and office dispensers. Official details pending OQ-01 confirmation.',
			),

			// Line 2: SUADE (4 real Untappd beer styles, marked DEMO, no prices, 21+ gated).
			array(
				'slug'           => 'suade-table-rye-saison-demo',
				'line'           => SAD_LINE_SUADE,
				'menu_order'     => 40,
				'demo_image'     => 'demo-suade-saison.svg',
				'title_id'       => 'SUADE — Table Rye Saison',
				'title_en'       => 'SUADE — Table Rye Saison',
				'variant_id'     => 'Gaya Bir Saison · Referensi Untappd',
				'variant_en'     => 'Saison Beer Style · Untappd Verified Style',
				'summary_id'     => 'Contoh entri katalog SUADE berdasarkan gaya bir Table Rye Saison yang tercatat di Untappd. Khusus dewasa 21+.',
				'summary_en'     => 'Sample SUADE catalogue entry based on the Table Rye Saison beer style recorded on Untappd. Adults 21+ only.',
				'description_id' => 'Halaman detail contoh ini menampilkan struktur katalog untuk lini craft SUADE (dilindungi gerbang usia 21+). Informasi gaya merujuk pada daftar Untappd terverifikasi; profil rasa lengkap, kadar alkohol, dan foto resmi akan diisi dengan data langsung dari PT Sumber Air Dewa.',
				'description_en' => 'This sample detail page illustrates the catalogue layout for the SUADE craft portfolio (protected by a 21+ age gate). Style reference comes from verified Untappd records; official tasting notes, ABV, and photography will be populated with direct client data.',
				'notes_id'       => 'Lini: SUADE (MMEA · Khusus 21+) · Referensi gaya: Table Rye Saison (Untappd) · Konten demo tanpa harga.',
				'notes_en'       => 'Line: SUADE (Alcoholic Beverage · 21+ Only) · Style reference: Table Rye Saison (Untappd) · Demo entry with no price.',
				'serving_id'     => 'Konsumsi secara bertanggung jawab. Hanya untuk usia 21 tahun ke atas.',
				'serving_en'     => 'Please enjoy responsibly. Strictly for visitors aged 21 and older.',
			),
			array(
				'slug'           => 'suade-blonde-demo',
				'line'           => SAD_LINE_SUADE,
				'menu_order'     => 50,
				'demo_image'     => 'demo-suade-blonde.svg',
				'title_id'       => 'SUADE — Blonde',
				'title_en'       => 'SUADE — Blonde',
				'variant_id'     => 'Gaya Bir Blonde Ale · Referensi Untappd',
				'variant_en'     => 'Blonde Ale Style · Untappd Verified Style',
				'summary_id'     => 'Contoh entri katalog SUADE berdasarkan gaya bir Blonde yang tercatat di Untappd. Khusus dewasa 21+.',
				'summary_en'     => 'Sample SUADE catalogue entry based on the Blonde beer style recorded on Untappd. Adults 21+ only.',
				'description_id' => 'Menampilkan tata letak halaman detail untuk varian Blonde dari lini SUADE. Seluruh detail resmi seperti spesifikasi penyeduhan dan foto botol asli dapat diperbarui dengan mudah melalui dashboard admin WordPress.',
				'description_en' => 'Displays the detail page template for the Blonde style under the SUADE line. All official brewing specifications and bottle photography can be updated directly through the WordPress admin dashboard.',
				'notes_id'       => 'Lini: SUADE (MMEA · Khusus 21+) · Referensi gaya: Blonde (Untappd) · Konten demo tanpa harga.',
				'notes_en'       => 'Line: SUADE (Alcoholic Beverage · 21+ Only) · Style reference: Blonde (Untappd) · Demo entry with no price.',
				'serving_id'     => 'Konsumsi secara bertanggung jawab. Hanya untuk usia 21 tahun ke atas.',
				'serving_en'     => 'Please enjoy responsibly. Strictly for visitors aged 21 and older.',
			),
			array(
				'slug'           => 'suade-raspberry-gose-demo',
				'line'           => SAD_LINE_SUADE,
				'menu_order'     => 60,
				'demo_image'     => 'demo-suade-gose.svg',
				'title_id'       => 'SUADE — Raspberry Gose',
				'title_en'       => 'SUADE — Raspberry Gose',
				'variant_id'     => 'Gaya Bir Raspberry Gose · Referensi Untappd',
				'variant_en'     => 'Raspberry Gose Style · Untappd Verified Style',
				'summary_id'     => 'Contoh entri katalog SUADE berdasarkan gaya bir Raspberry Gose yang tercatat di Untappd. Khusus dewasa 21+.',
				'summary_en'     => 'Sample SUADE catalogue entry based on the Raspberry Gose beer style recorded on Untappd. Adults 21+ only.',
				'description_id' => 'Contoh halaman detail produk untuk gaya Raspberry Gose dalam lini craft SUADE. Struktur ini mendukung penambahan varian bir, wine, maupun spirits lainnya kapan saja tanpa menyentuh kode.',
				'description_en' => 'Sample product detail page for the Raspberry Gose style within the SUADE craft portfolio. This structure supports adding new beer, wine, or spirit entries anytime without touching code.',
				'notes_id'       => 'Lini: SUADE (MMEA · Khusus 21+) · Referensi gaya: Raspberry Gose (Untappd) · Konten demo tanpa harga.',
				'notes_en'       => 'Line: SUADE (Alcoholic Beverage · 21+ Only) · Style reference: Raspberry Gose (Untappd) · Demo entry with no price.',
				'serving_id'     => 'Konsumsi secara bertanggung jawab. Hanya untuk usia 21 tahun ke atas.',
				'serving_en'     => 'Please enjoy responsibly. Strictly for visitors aged 21 and older.',
			),
			array(
				'slug'           => 'suade-island-shadow-porter-demo',
				'line'           => SAD_LINE_SUADE,
				'menu_order'     => 70,
				'demo_image'     => 'demo-suade-porter.svg',
				'title_id'       => 'SUADE — Island Shadow Porter',
				'title_en'       => 'SUADE — Island Shadow Porter',
				'variant_id'     => 'Gaya Bir Porter · Referensi Untappd',
				'variant_en'     => 'Porter Beer Style · Untappd Verified Style',
				'summary_id'     => 'Contoh entri katalog SUADE berdasarkan gaya bir Island Shadow Porter yang tercatat di Untappd. Khusus dewasa 21+.',
				'summary_en'     => 'Sample SUADE catalogue entry based on the Island Shadow Porter beer style recorded on Untappd. Adults 21+ only.',
				'description_id' => 'Halaman detail contoh untuk gaya Island Shadow Porter di bawah merek SUADE. Tidak menampilkan harga maupun transaksi online; siap diisi deskripsi resmi pembuat bir dan foto produk asli setelah kerja sama disepakati.',
				'description_en' => 'Sample detail page for the Island Shadow Porter style under the SUADE brand. Contains no prices or online ordering; ready for official brewer tasting notes and real photography once approved.',
				'notes_id'       => 'Lini: SUADE (MMEA · Khusus 21+) · Referensi gaya: Island Shadow Porter (Untappd) · Konten demo tanpa harga.',
				'notes_en'       => 'Line: SUADE (Alcoholic Beverage · 21+ Only) · Style reference: Island Shadow Porter (Untappd) · Demo entry with no price.',
				'serving_id'     => 'Konsumsi secara bertanggung jawab. Hanya untuk usia 21 tahun ke atas.',
				'serving_en'     => 'Please enjoy responsibly. Strictly for visitors aged 21 and older.',
			),
		),

		'gallery_section' => array(
			'eyebrow'  => array(
				'id' => 'Galeri Visual Demo',
				'en' => 'Demo Visual Gallery',
			),
			'heading'  => array(
				'id' => 'Ruang Galeri yang Mudah Diperbarui dari Admin',
				'en' => 'A Visual Gallery Easy to Update from Admin',
			),
			'subtitle' => array(
				'id' => 'Enam visual konsep di bawah adalah contoh ilustrasi demo. Melalui admin WordPress, tim perusahaan dapat langsung mengunggah foto pabrik, proses penyeduhan, acara, dan produk asli tanpa menyentuh kode.',
				'en' => 'The six concept visuals below are demo illustrations. Through WordPress admin, your team can upload authentic facility, brewing, event, and product photography directly without touching code.',
			),
		),

		'gallery'     => array(
			array(
				'slug'        => 'gallery-tabanan-spring-demo',
				'menu_order'  => 10,
				'category'    => 'heritage',
				'demo_image'  => 'demo-gallery-01.svg',
				'title_id'    => 'Lanskap Tabanan, Bali (CONTOH)',
				'title_en'    => 'Tabanan, Bali Landscape (DEMO)',
				'caption_id'  => 'CONTOH — Slot foto suasana alam Tabanan, Bali tempat PT Sumber Air Dewa berdiri sejak 2022.',
				'caption_en'  => 'DEMO — Photo slot for the natural Tabanan, Bali setting where PT Sumber Air Dewa has operated since 2022.',
			),
			array(
				'slug'        => 'gallery-amdk-line-demo',
				'menu_order'  => 20,
				'category'    => 'amdk',
				'demo_image'  => 'demo-gallery-02.svg',
				'title_id'    => 'Lini Produksi AMDK (CONTOH)',
				'title_en'    => 'AMDK Bottling Line (DEMO)',
				'caption_id'  => 'CONTOH — Slot foto lini pengemasan Air Minum Dalam Kemasan (AMDK) dan kontrol kualitas air.',
				'caption_en'  => 'DEMO — Photo slot for the Bottled Mineral Water (AMDK) bottling line and water quality control.',
			),
			array(
				'slug'        => 'gallery-craft-brewhouse-demo',
				'menu_order'  => 30,
				'category'    => 'suade',
				'demo_image'  => 'demo-gallery-03.svg',
				'title_id'    => 'Ruang Peracikan Craft SUADE (CONTOH)',
				'title_en'    => 'SUADE Craft Brewhouse (DEMO)',
				'caption_id'  => 'CONTOH — Slot foto fasilitas microbrewery & winery SUADE yang menggunakan bahan baku impor Eropa.',
				'caption_en'  => 'DEMO — Photo slot for the SUADE microbrewery & winery facility utilizing European raw-material imports.',
			),
			array(
				'slug'        => 'gallery-european-ingredients-demo',
				'menu_order'  => 40,
				'category'    => 'facility',
				'demo_image'  => 'demo-gallery-04.svg',
				'title_id'    => 'Bahan Baku Impor Pilihan (CONTOH)',
				'title_en'    => 'Selected European Ingredients (DEMO)',
				'caption_id'  => 'CONTOH — Slot foto bahan baku malt, hops, dan komponen produksi pilihan asal Eropa.',
				'caption_en'  => 'DEMO — Photo slot for selected European malt, hops, and brewing raw materials.',
			),
			array(
				'slug'        => 'gallery-rally-sponsorship-demo',
				'menu_order'  => 50,
				'category'    => 'heritage',
				'demo_image'  => 'demo-gallery-05.svg',
				'title_id'    => 'Dukungan Sponsor Reli (CONTOH)',
				'title_en'    => 'Rally Sponsorship Presence (DEMO)',
				'caption_id'  => 'CONTOH — Slot dokumentasi partisipasi merek perusahaan pada ajang sponsor kegiatan reli.',
				'caption_en'  => 'DEMO — Photo slot documenting the company brand presence in rally sponsorship activities.',
			),
			array(
				'slug'        => 'gallery-hospitality-showcase-demo',
				'menu_order'  => 60,
				'category'    => 'suade',
				'demo_image'  => 'demo-gallery-06.svg',
				'title_id'    => 'Penyajian Mitra Lokal Bali (CONTOH)',
				'title_en'    => 'Local Bali Hospitality Showcase (DEMO)',
				'caption_id'  => 'CONTOH — Slot foto penyajian minuman di mitra lokal, restoran, dan acara di Bali.',
				'caption_en'  => 'DEMO — Photo slot for beverage presentation across local venues, dining rooms, and Bali events.',
			),
		),

		'promo_section' => array(
			'eyebrow'  => array(
				'id' => 'Promo & Berita Demo',
				'en' => 'Demo Promo & News',
			),
			'heading'  => array(
				'id' => 'Kabar Terbaru & Sorotan Kegiatan',
				'en' => 'Latest News & Activity Highlights',
			),
			'subtitle' => array(
				'id' => 'Entri berikut adalah contoh berita dan promosi yang dapat ditambah, diubah, atau dijadwalkan sendiri oleh tim klien dari dashboard WordPress.',
				'en' => 'The following entries are sample news and promotional cards that the client team can add, edit, or schedule independently from the WordPress dashboard.',
			),
		),

		'promos'      => array(
			array(
				'slug'           => 'promo-nppbkc-milestone-demo',
				'menu_order'     => 10,
				'demo_image'     => 'demo-promo-01.svg',
				'tag_id'         => 'CONTOH BERITA',
				'tag_en'         => 'DEMO NEWS',
				'period_id'      => 'Contoh Entri · Oktober 2026',
				'period_en'      => 'Sample Entry · October 2026',
				'title_id'       => 'Tonggak Legalitas: Penerbitan Izin Cukai NPPBKC 2026 (CONTOH)',
				'title_en'       => 'Regulatory Milestone: 2026 NPPBKC Excise Licence Issued (DEMO)',
				'summary_id'     => 'Contoh artikel berita perusahaan yang menyoroti terbitnya izin NPPBKC pada 29 Oktober 2026 dari Bea Cukai Denpasar sebagai fondasi kepatuhan produksi MMEA.',
				'summary_en'     => 'Sample company news article highlighting the NPPBKC excise licence issued on 29 October 2026 by Bea Cukai Denpasar as the compliance foundation for craft beverage production.',
				'description_id' => 'Ini adalah halaman contoh artikel berita di WordPress. Melalui menu Promo & Berita di admin WordPress, PT Sumber Air Dewa dapat mempublikasikan siaran pers, pencapaian legalitas, maupun pengumuman peluncuran produk baru dalam Bahasa Indonesia dan Inggris.',
				'description_en' => 'This is a sample WordPress news article page. Through the Promo & News menu in WordPress admin, PT Sumber Air Dewa can publish press releases, licensing milestones, and new product announcements in both Indonesian and English.',
			),
			array(
				'slug'           => 'promo-rally-event-highlight-demo',
				'menu_order'     => 20,
				'demo_image'     => 'demo-promo-02.svg',
				'tag_id'         => 'CONTOH PROMO',
				'tag_en'         => 'DEMO PROMO',
				'period_id'      => 'Contoh Entri · Kegiatan Merek',
				'period_en'      => 'Sample Entry · Brand Activity',
				'title_id'       => 'Sorotan Sponsor Reli & Aktivasi Komunitas Lokal (CONTOH)',
				'title_en'       => 'Rally Sponsorship & Local Community Highlight (DEMO)',
				'summary_id'     => 'Contoh kartu promosi kegiatan untuk menampilkan dukungan sponsor reli, jadwal pameran, atau kolaborasi acara lokal — tanpa harga dan siap diganti konten resmi.',
				'summary_en'     => 'Sample promotional card designed to showcase rally sponsorships, event appearances, or local collaborations — with no prices and ready for official updates.',
				'description_id' => 'Halaman contoh ini memperlihatkan bagaimana tim pemasaran dapat membuat pengumuman promo acara atau liputan sponsor langsung dari WordPress Admin tanpa perlu bantuan pengembang.',
				'description_en' => 'This sample page demonstrates how your marketing team can publish event promos or sponsorship recaps directly from WordPress Admin without developer assistance.',
			),
		),

		'credibility' => array(
			'eyebrow'  => array(
				'id' => 'Fakta Terverifikasi',
				'en' => 'Verified Facts',
			),
			'heading'  => array(
				'id' => 'Kredibilitas & Rekam Jejak Perusahaan',
				'en' => 'Company Credibility & Track Record',
			),
			'subtitle' => array(
				'id' => 'Setiap butir di bawah ini bersumber dari data publik terverifikasi — tanpa klaim fiktif atau tambahan yang tidak berdasar.',
				'en' => 'Every point below is grounded in verified public records — with zero invented or unsubstantiated claims.',
			),
			'facts'    => array(
				array(
					'metric_id' => '29 Okt 2026',
					'metric_en' => '29 Oct 2026',
					'label_id'  => 'Izin Cukai NPPBKC Resmi',
					'label_en'  => 'Official NPPBKC Excise Licence',
					'detail_id' => 'Nomor Pokok Pengusaha Barang Kena Cukai (NPPBKC) untuk produksi MMEA terbit resmi melalui Bea Cukai Denpasar.',
					'detail_en' => 'Official NPPBKC excise licence for alcoholic beverage production issued via Bea Cukai Denpasar.',
				),
				array(
					'metric_id' => 'Eropa',
					'metric_en' => 'Europe',
					'label_id'  => 'Bahan Baku Impor Eropa',
					'label_en'  => 'European Raw-Material Imports',
					'detail_id' => 'Menggunakan bahan baku pilihan yang diimpor dari Eropa untuk menjaga standar karakter produksi minuman.',
					'detail_en' => 'Utilizes selected raw materials imported from Europe to uphold consistent beverage production standards.',
				),
				array(
					'metric_id' => 'Reli',
					'metric_en' => 'Rally',
					'label_id'  => 'Dukungan Sponsor Reli',
					'label_en'  => 'Rally Sponsorship',
					'detail_id' => 'Berpartisipasi aktif memperkenalkan identitas perusahaan melalui dukungan sponsor pada ajang reli.',
					'detail_en' => 'Active brand presence through rally sponsorship support.',
				),
				array(
					'metric_id' => '2022',
					'metric_en' => '2022',
					'label_id'  => 'Berdiri di Tabanan, Bali',
					'label_en'  => 'Established in Tabanan, Bali',
					'detail_id' => 'PT Sumber Air Dewa beroperasi di Desa Bantas, Selemadeg Timur, Tabanan, Bali sejak tahun 2022.',
					'detail_en' => 'PT Sumber Air Dewa has operated in Desa Bantas, Selemadeg Timur, Tabanan, Bali since 2022.',
				),
				array(
					'metric_id' => '15 Bir · 5,0★',
					'metric_en' => '15 Beers · 5.0★',
					'label_id'  => 'Rekam Jejak Microbrewery & Winery',
					'label_en'  => 'Microbrewery & Winery Record',
					'detail_id' => 'Tercatat 15 gaya bir di Untappd serta peringkat winery 5,0 dari 6 ulasan publik.',
					'detail_en' => '15 beer styles recorded on Untappd alongside a 5.0 winery rating from 6 public reviews.',
				),
			),
		),

		'contact'     => array(
			'eyebrow'           => array(
				'id' => 'Hubungi Kami',
				'en' => 'Contact Us',
			),
			'heading'           => array(
				'id' => 'Lokasi Pabrik & Saluran Informasi',
				'en' => 'Facility Location & Information Channels',
			),
			'subtitle'          => array(
				'id' => 'Alamat pabrik dan tautan LinkedIn di bawah ini adalah data terverifikasi. Email dan nomor WhatsApp ditampilkan sebagai placeholder sampai kontak resmi klien dikonfirmasi.',
				'en' => 'The facility address and LinkedIn link below are verified records. Email and WhatsApp are displayed as clear placeholders until official client contacts are confirmed.',
			),
			'address_label'     => array(
				'id' => 'Alamat Terverifikasi',
				'en' => 'Verified Address',
			),
			'linkedin_label'    => array(
				'id' => 'LinkedIn Resmi',
				'en' => 'Official LinkedIn',
			),
			'email_label'       => array(
				'id' => 'Email Perusahaan',
				'en' => 'Company Email',
			),
			'email_placeholder' => array(
				'id' => '[PLACEHOLDER — Email resmi diisi setelah konfirmasi klien]',
				'en' => '[PLACEHOLDER — Official email to be filled after client confirmation]',
			),
			'wa_label'          => array(
				'id' => 'WhatsApp Bisnis',
				'en' => 'Business WhatsApp',
			),
			'wa_placeholder'    => array(
				'id' => '[PLACEHOLDER — Nomor WhatsApp resmi diisi setelah konfirmasi klien]',
				'en' => '[PLACEHOLDER — Official WhatsApp number to be filled after client confirmation]',
			),
			'form_note'         => array(
				'id' => 'Formulir demo — tujuan pengiriman masih menggunakan email placeholder sampai kontak penanggung jawab klien dikonfirmasi.',
				'en' => 'Demo form — message destination currently uses a placeholder inbox until the official client contact is confirmed.',
			),
		),
	);
}
