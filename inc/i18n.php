<?php
/**
 * Bilingual UI Strings & Rendering Helpers (Indonesian / English)
 *
 * Renders dual-language inline elements controlled by html[data-lang="id|en"]
 * so switching languages toggles 100% of UI strings and section content
 * instantaneously without third-party plugin lock-in.
 *
 * @package SumberAirDewaDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the complete UI string dictionary in both ID and EN.
 *
 * @return array<string, array{id: string, en: string}>
 */
function sad_get_ui_strings() {
	return array(
		'skip_to_content'     => array(
			'id' => 'Lewati ke konten utama',
			'en' => 'Skip to main content',
		),
		'nav_menu_open'       => array(
			'id' => 'Buka menu navigasi',
			'en' => 'Open navigation menu',
		),
		'nav_menu_close'      => array(
			'id' => 'Tutup menu navigasi',
			'en' => 'Close navigation menu',
		),
		'lang_toggle_label'   => array(
			'id' => 'Ganti bahasa ke Inggris',
			'en' => 'Switch language to Indonesian',
		),
		'theme_to_dark'       => array(
			'id' => 'Gelap',
			'en' => 'Dark',
		),
		'theme_to_light'      => array(
			'id' => 'Terang',
			'en' => 'Light',
		),
		'theme_toggle_aria'   => array(
			'id' => 'Ubah tema terang atau gelap',
			'en' => 'Toggle light or dark theme',
		),
		'badge_demo'          => array(
			'id' => 'CONTOH / DEMO',
			'en' => 'DEMO / SAMPLE',
		),
		'badge_no_price'      => array(
			'id' => 'Tanpa Harga · Bukan Toko Online',
			'en' => 'No Price · Not an Online Shop',
		),
		'badge_placeholder'   => array(
			'id' => 'PLACEHOLDER',
			'en' => 'PLACEHOLDER',
		),
		'badge_21_plus'       => array(
			'id' => 'KHUSUS 21+',
			'en' => '21+ ONLY',
		),
		'badge_all_ages'      => array(
			'id' => 'SEGALA USIA',
			'en' => 'ALL AGES',
		),
		'view_product_detail' => array(
			'id' => 'Lihat Detail Demo',
			'en' => 'View Demo Details',
		),
		'read_more'           => array(
			'id' => 'Baca Selengkapnya',
			'en' => 'Read More',
		),
		'back_to_products'    => array(
			'id' => 'Kembali ke Daftar Produk',
			'en' => 'Back to Product Catalogue',
		),
		'back_to_home'        => array(
			'id' => 'Kembali ke Beranda',
			'en' => 'Back to Home',
		),
		'related_products'    => array(
			'id' => 'Produk Demo Lainnya di Lini Ini',
			'en' => 'Other Demo Products in This Line',
		),
		'age_gate_eyebrow'    => array(
			'id' => 'Verifikasi Usia 21+ (Kepatuhan MMEA)',
			'en' => '21+ Age Verification (Alcohol Compliance)',
		),
		'age_gate_title'      => array(
			'id' => 'Konten Merek SUADE Khusus Pengunjung Berusia 21 Tahun ke Atas',
			'en' => 'SUADE Brand Content Is Restricted to Visitors Aged 21 and Older',
		),
		'age_gate_body'       => array(
			'id' => 'Lini SUADE mencakup minuman beralkohol (wine, bir, spirits). Harap konfirmasi usia Anda untuk melihat entri katalog demo SUADE. Pengunjung di bawah 21 tahun akan diarahkan kembali ke lini Air Mineral Kemasan (AMDK).',
			'en' => 'The SUADE line includes alcoholic beverages (wine, beer, spirits). Please confirm your age to view the SUADE demo catalogue. Visitors under 21 will be returned to our Bottled Mineral Water (AMDK) line.',
		),
		'age_gate_confirm'    => array(
			'id' => 'Ya, saya berusia 21 tahun ke atas',
			'en' => 'Yes, I am 21 or older',
		),
		'age_gate_decline'    => array(
			'id' => 'Saya di bawah 21 tahun (Kembali ke AMDK)',
			'en' => 'I am under 21 (Return to AMDK)',
		),
		'age_gate_denied_msg' => array(
			'id' => 'Konten SUADE tetap disembunyikan untuk pengunjung di bawah 21 tahun. Anda dialihkan ke lini Air Minum Dalam Kemasan (AMDK) yang cocok untuk segala usia.',
			'en' => 'SUADE content remains hidden for visitors under 21. You have been directed back to our Bottled Mineral Water (AMDK) line suitable for all ages.',
		),
		'age_gate_unlocked'   => array(
			'id' => 'Usia 21+ terkonfirmasi. Katalog demo SUADE telah dibuka. Konsumsi secara bertanggung jawab.',
			'en' => 'Age 21+ confirmed. The SUADE demo catalogue is now unlocked. Please enjoy responsibly.',
		),
		'age_gate_lock_again' => array(
			'id' => 'Kunci kembali konten 21+',
			'en' => 'Lock 21+ content again',
		),
		'gallery_zoom_label'  => array(
			'id' => 'Perbesar gambar galeri',
			'en' => 'Enlarge gallery image',
		),
		'gallery_photo_singular' => array(
			'id' => 'foto',
			'en' => 'photo',
		),
		'gallery_photo_plural'   => array(
			'id' => 'foto',
			'en' => 'photos',
		),
		'gallery_batch_view'     => array(
			'id' => 'Lihat',
			'en' => 'View',
		),
		'carousel_label'      => array(
			'id' => 'Karusel galeri gambar demo',
			'en' => 'Demo gallery image carousel',
		),
		'carousel_prev'       => array(
			'id' => 'Slide galeri sebelumnya',
			'en' => 'Previous gallery slide',
		),
		'carousel_next'       => array(
			'id' => 'Slide galeri berikutnya',
			'en' => 'Next gallery slide',
		),
		'carousel_dots_label' => array(
			'id' => 'Pilih slide galeri',
			'en' => 'Choose gallery slide',
		),
		'carousel_pause'      => array(
			'id' => 'Jeda putaran galeri',
			'en' => 'Pause gallery rotation',
		),
		'carousel_resume'     => array(
			'id' => 'Lanjutkan putaran galeri',
			'en' => 'Resume gallery rotation',
		),
		'back_to_top'         => array(
			'id' => 'Kembali ke atas',
			'en' => 'Back to top',
		),
		'cta_contact_us'      => array(
			'id' => 'Hubungi Kami',
			'en' => 'Contact Us',
		),
		'products_cta_prompt' => array(
			'id' => 'Tertarik mengetahui lebih lanjut tentang lini AMDK atau SUADE? Hubungi tim kami.',
			'en' => 'Interested in learning more about our AMDK or SUADE lines? Reach out to our team.',
		),
		'footer_cta_prompt'   => array(
			'id' => 'Ingin berdiskusi mengenai PT Sumber Air Dewa atau menjalin kemitraan?',
			'en' => 'Would you like to discuss PT Sumber Air Dewa or explore a partnership?',
		),
		'trust_est_badge'     => array(
			'id' => 'Berdiri ' . SAD_ESTABLISHED_YEAR . ' · Tabanan, Bali',
			'en' => 'Est. ' . SAD_ESTABLISHED_YEAR . ' · Tabanan, Bali',
		),
		'trust_nppbkc_badge'  => array(
			'id' => 'Izin Cukai NPPBKC · ' . SAD_NPPBKC_DATE_ID,
			'en' => 'NPPBKC Excise Licence · ' . SAD_NPPBKC_DATE_EN,
		),
		'trust_europe_badge'  => array(
			'id' => 'Bahan Baku Impor Eropa',
			'en' => 'European Raw-Material Imports',
		),
		'lightbox_close'      => array(
			'id' => 'Tutup pratinjau',
			'en' => 'Close preview',
		),
		'lightbox_prev'       => array(
			'id' => 'Gambar sebelumnya',
			'en' => 'Previous image',
		),
		'lightbox_next'       => array(
			'id' => 'Gambar berikutnya',
			'en' => 'Next image',
		),
		'map_title'           => array(
			'id' => 'Peta lokasi PT Sumber Air Dewa, Tabanan, Bali',
			'en' => 'Location map of PT Sumber Air Dewa, Tabanan, Bali',
		),
		'map_open_external'   => array(
			'id' => 'Buka Koordinat di OpenStreetMap',
			'en' => 'Open Coordinates in OpenStreetMap',
		),
		'form_title'          => array(
			'id' => 'Kirim Pesan (Formulir Demo)',
			'en' => 'Send a Message (Demo Form)',
		),
		'form_name'           => array(
			'id' => 'Nama Lengkap',
			'en' => 'Full Name',
		),
		'form_name_ph'        => array(
			'id' => 'Masukkan nama Anda',
			'en' => 'Enter your full name',
		),
		'form_email'          => array(
			'id' => 'Alamat Email',
			'en' => 'Email Address',
		),
		'form_email_ph'       => array(
			'id' => 'nama@contoh.com',
			'en' => 'name@example.com',
		),
		'form_topic'          => array(
			'id' => 'Topik Pertanyaan',
			'en' => 'Inquiry Topic',
		),
		'form_topic_amdk'     => array(
			'id' => 'Informasi AMDK (Air Mineral Kemasan)',
			'en' => 'AMDK (Bottled Mineral Water) Inquiry',
		),
		'form_topic_suade'    => array(
			'id' => 'Kemitraan & Informasi SUADE (21+)',
			'en' => 'SUADE Partnership & Inquiry (21+)',
		),
		'form_topic_general'  => array(
			'id' => 'Pertanyaan Umum Perusahaan',
			'en' => 'General Company Inquiry',
		),
		'form_message'        => array(
			'id' => 'Pesan',
			'en' => 'Message',
		),
		'form_message_ph'     => array(
			'id' => 'Tuliskan pertanyaan atau kebutuhan Anda di sini...',
			'en' => 'Write your question or inquiry here...',
		),
		'form_submit'         => array(
			'id' => 'Kirim Pesan Demo',
			'en' => 'Send Demo Message',
		),
		'form_sending'        => array(
			'id' => 'Mengirim pesan...',
			'en' => 'Sending message...',
		),
		'form_err_required'   => array(
			'id' => 'Harap lengkapi nama, alamat email yang valid, dan pesan Anda.',
			'en' => 'Please enter your name, a valid email address, and your message.',
		),
		'form_err_send'       => array(
			'id' => 'Maaf, pengiriman pesan gagal saat ini. Isi formulir Anda tetap tersimpan di layar — silakan coba lagi nanti.',
			'en' => 'Sorry, message delivery failed right now. Your form input has been kept on screen — please try again shortly.',
		),
		'form_ok_send'        => array(
			'id' => 'Terima kasih! Pesan demo Anda berhasil dikirim ke alamat tujuan placeholder.',
			'en' => 'Thank you! Your demo message was sent successfully to the placeholder inbox.',
		),
		'product_meta_notes'  => array(
			'id' => 'Catatan Produk Demo',
			'en' => 'Demo Product Notes',
		),
		'product_meta_serve'  => array(
			'id' => 'Catatan Penyajian & Status',
			'en' => 'Serving & Demo Status',
		),
		'product_notice_box'  => array(
			'id' => 'Status DEMO: Tidak ada harga dan tidak ada transaksi toko online di situs pratinjau ini. Spesifikasi dan foto produk asli akan menggantikan entri contoh setelah disetujui PT Sumber Air Dewa.',
			'en' => 'DEMO Status: No prices and no online ordering exist on this preview site. Official specifications and product photography will replace sample entries once approved by PT Sumber Air Dewa.',
		),
		'footer_tagline'      => array(
			'id' => 'Demo Landing Page WordPress · PT Sumber Air Dewa, Tabanan, Bali.',
			'en' => 'WordPress Demo Landing Page · PT Sumber Air Dewa, Tabanan, Bali.',
		),
		'footer_responsible'  => array(
			'id' => 'Konten minuman beralkohol SUADE hanya ditujukan bagi pengunjung berusia 21 tahun ke atas. Konsumsi secara bertanggung jawab.',
			'en' => 'SUADE alcoholic beverage content is intended strictly for visitors aged 21 and older. Please enjoy responsibly.',
		),
		'footer_demo_status'  => array(
			'id' => 'Situs pratinjau demo (bukan situs produksi resmi klien). Seluruh produk, galeri, dan promo adalah CONTOH tanpa harga.',
			'en' => 'Demo preview site (not the official client production site). All products, gallery items, and promos are SAMPLES with no prices.',
		),
		'not_found_title'     => array(
			'id' => 'Halaman Tidak Ditemukan',
			'en' => 'Page Not Found',
		),
		'not_found_body'      => array(
			'id' => 'Tautan yang Anda buka tidak tersedia di situs demo ini. Kembali ke halaman utama untuk melihat seluruh seksi.',
			'en' => 'The link you followed is not available on this demo site. Return to the main page to view all sections.',
		),
	);
}

/**
 * Returns a bilingual string pair by dictionary key.
 *
 * @param string $key Dictionary key.
 * @return array{id: string, en: string}
 */
function sad_ui_pair( $key ) {
	$strings = sad_get_ui_strings();
	if ( isset( $strings[ $key ] ) ) {
		return $strings[ $key ];
	}
	return array(
		'id' => $key,
		'en' => $key,
	);
}

/**
 * Detects whether the active TranslatePress / WordPress request is English.
 *
 * @return bool
 */
function sad_is_english_request() {
	global $TRP_LANGUAGE;
	if ( ! empty( $TRP_LANGUAGE ) && 0 === strpos( strtolower( (string) $TRP_LANGUAGE ), 'en' ) ) {
		return true;
	}
	$locale = function_exists( 'get_locale' ) ? (string) get_locale() : '';
	return 0 === strpos( strtolower( $locale ), 'en' );
}

/**
 * Returns a single UI string in the active request language (ID default, EN on /en/).
 *
 * @param string    $key     Dictionary key.
 * @param bool|null $is_en   Optional explicit language override.
 * @return string
 */
function sad_ui_text( $key, $is_en = null ) {
	$pair = sad_ui_pair( $key );
	$en   = ( null === $is_en ) ? sad_is_english_request() : (bool) $is_en;
	return $en ? $pair['en'] : $pair['id'];
}

/**
 * Formats a plural-aware gallery photo count ("1 foto" / "2 foto", "1 photo" / "2 photos").
 *
 * @param int       $count Number of photos in the batch.
 * @param bool|null $is_en Optional explicit language override.
 * @return string
 */
function sad_format_gallery_count( $count, $is_en = null ) {
	$n   = max( 0, (int) $count );
	$key = ( 1 === $n ) ? 'gallery_photo_singular' : 'gallery_photo_plural';
	return sprintf( '%d %s', $n, sad_ui_text( $key, $is_en ) );
}

/**
 * Builds the plural-aware bilingual accessible button name for a gallery batch card.
 *
 * @param int       $count       Number of photos in the batch.
 * @param string    $theme_label Theme title in the matching language.
 * @param bool|null $is_en       Optional explicit language override.
 * @return string
 */
function sad_format_gallery_batch_label( $count, $theme_label, $is_en = null ) {
	return sprintf(
		'%s %s: %s',
		sad_ui_text( 'gallery_batch_view', $is_en ),
		sad_format_gallery_count( $count, $is_en ),
		$theme_label
	);
}

/**
 * Outputs escaped Indonesian text so TranslatePress translates it natively on /en/.
 *
 * @param string $id_text Indonesian copy.
 * @param string $en_text Unused on frontend (English translations live in TranslatePress DB).
 * @param string $tag     Unused legacy parameter kept for signature compatibility.
 * @return string Escaped Indonesian text.
 */
function sad_bi_html( $id_text, $en_text = '', $tag = 'span' ) {
	$id_clean = '' !== trim( (string) $id_text ) ? (string) $id_text : (string) $en_text;
	return esc_html( $id_clean );
}

/**
 * Echoes a single escaped Indonesian UI string for TranslatePress to translate.
 *
 * @param string $key Dictionary key.
 * @return void
 */
function sad_e( $key ) {
	$pair = sad_ui_pair( $key );
	echo esc_html( $pair['id'] );
}

/**
 * Echoes the Indonesian text from a ['id' => ..., 'en' => ...] array for TranslatePress.
 *
 * @param array{id: string, en: string} $pair Text array.
 * @return void
 */
function sad_e_pair( $pair ) {
	$id_text = isset( $pair['id'] ) ? (string) $pair['id'] : '';
	echo esc_html( $id_text );
}

/**
 * Builds a standard translatable HTML attribute (placeholder, aria-label, title, alt)
 * using the active TranslatePress request language.
 *
 * @param string $attr    Target HTML attribute name.
 * @param string $id_text Indonesian text.
 * @param string $en_text English text used on /en/ requests.
 * @return string Safe HTML attribute string.
 */
function sad_bi_attr( $attr, $id_text, $en_text = '' ) {
	$allowed = array( 'placeholder', 'aria-label', 'title', 'alt' );
	if ( ! in_array( $attr, $allowed, true ) ) {
		return '';
	}
	$value = ( sad_is_english_request() && '' !== trim( (string) $en_text ) ) ? (string) $en_text : (string) $id_text;
	return sprintf(
		'%1$s="%2$s"',
		esc_attr( $attr ),
		esc_attr( $value )
	);
}

/**
 * Formats the TranslatePress [language-switcher] shortcode into a clean inline
 * ID / EN pill switcher matching the theme header in Light and Dark modes.
 *
 * @param string               $html   Default TranslatePress switcher markup.
 * @param array<int, mixed>    $list   Language items generated by TranslatePress.
 * @param array<string, mixed> $config Switcher config.
 * @param array<string, mixed> $layout Switcher layout.
 * @return string
 */
function sad_filter_trp_shortcode_switcher( $html, $list, $config = array(), $layout = array() ) {
	if ( empty( $list ) || ! is_array( $list ) ) {
		return $html;
	}

	global $TRP_LANGUAGE;
	$active_code = ! empty( $TRP_LANGUAGE ) ? (string) $TRP_LANGUAGE : 'id_ID';

	// Keep stable ID | EN order regardless of active language.
	$ordered = array();
	foreach ( $list as $item ) {
		$code = isset( $item['code'] ) ? (string) $item['code'] : '';
		if ( '' === $code ) {
			continue;
		}
		$short = strtoupper( substr( $code, 0, 2 ) );
		$key   = ( 0 === strpos( strtolower( $code ), 'id' ) ) ? '0_id' : '1_' . $code;

		$ordered[ $key ] = array(
			'code'    => $code,
			'short'   => $short,
			'url'     => isset( $item['url'] ) ? (string) $item['url'] : home_url( '/' ),
			'current' => ( $code === $active_code ),
		);
	}

	if ( empty( $ordered ) ) {
		return $html;
	}

	ksort( $ordered );

	$out = '<nav class="sad-trp-switcher" aria-label="Language switcher" data-no-translation>';
	foreach ( $ordered as $lang_item ) {
		if ( $lang_item['current'] ) {
			$out .= sprintf(
				'<span class="sad-trp-switcher__item is-current" aria-current="true">%s</span>',
				esc_html( $lang_item['short'] )
			);
		} else {
			$out .= sprintf(
				'<a class="sad-trp-switcher__item" href="%s" hreflang="%s">%s</a>',
				esc_url( $lang_item['url'] ),
				esc_attr( strtolower( $lang_item['short'] ) ),
				esc_html( $lang_item['short'] )
			);
		}
	}
	$out .= '</nav>';

	return $out;
}
add_filter( 'trp_shortcode_ls_html_v2', 'sad_filter_trp_shortcode_switcher', 10, 4 );

/**
 * Translates document <title> on singular product/promo pages when viewing /en/.
 *
 * @param array<string, string> $parts Document title parts.
 * @return array<string, string>
 */
function sad_filter_en_document_title( $parts ) {
	if ( ! sad_is_english_request() || ! is_singular( array( SAD_CPT_PRODUCT, SAD_CPT_PROMO ) ) ) {
		return $parts;
	}
	$en_title = (string) get_post_meta( get_queried_object_id(), '_sad_title_en', true );
	if ( '' !== trim( $en_title ) ) {
		$parts['title'] = $en_title;
	}
	return $parts;
}
add_filter( 'document_title_parts', 'sad_filter_en_document_title' );
