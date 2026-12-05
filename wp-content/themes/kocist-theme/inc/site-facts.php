<?php
/**
 * Onayli metin duzeltmeleri (Raşit onayi, 03.12.2026).
 *
 * Metinlerin cogu havuzda ve panelde (veritabani); bu dosya kayda dokunmaz,
 * yalnizca bu sitenin ciktisini duzeltir (EPAL duzeltmesiyle ayni yol,
 * inc/main-pages.php):
 *
 * 1. Kapasite: eski "2024 tarihli kapasite raporu / 16.200 m³" cumlesi
 *    TOBB kapasite raporuyla (No 77967, 30.10.2026) degisir: yillik kereste
 *    kapasitesi 14.400 m³. Grup sayfasinin sorusunda /belgelerimiz/ baglantili.
 * 2. Nakliye ucreti: "Nakliye ücreti/bedeli ... belirtilir", "Nakliye
 *    ücretlidir, ürün fiyatına dahil değildir" gibi cumleler ve teslimat
 *    satirlarindaki "( Ücretli )" eki silinir. "nakliye paleti", "nakliyesi
 *    kolay" gibi ifadelere dokunulmaz; cevredeki teslimat bilgisi kalir.
 * 3. "ISPM-15 sertifikalı/belgeli" -> "ISPM-15'e uygun ısıl işlemli, HT
 *    damgalı" (sertifika degil, ısıl islem ve damga). Yalnizca kucuk harfli
 *    yazim degisir: "ISPM 15 Belgeli ..." gibi baslik yazimlari (blog ve urun
 *    adlari) oldugu gibi kalir.
 * 4. "(Adalar hariç)" ifadesi ve "Adalar'a teslimat yapmıyoruz" cumlesi
 *    silinir; yerine yeni bir iddia yazilmaz.
 * 5. Telefon: Ambalaj ve Kereste sayfalarindaki metinlerde Dekorasyon
 *    hatlari (0549 648 19 19, 0212 648 19 19) bolumun kendi hattina doner
 *    (Google Isletme Profili numaralari, inc/departments.php).
 * 7. Fiyat dili teklif olur: "Fiyat teklifle" -> "Teklif alın", "fiyat
 *    teklifi" -> "teklif", "ekonomik fiyat" -> "uygun teklif", "YAZILI FİYAT
 *    TEKLİFİ" -> "YAZILI TEKLİF", "Toptan fiyat garantisi" (taahhut) ->
 *    "Toptan alımda adede göre iskonto", "Sepete git" -> "Teklif sepetine git".
 * 8. "Euro palet" -> "euro ölçü palet" (EPAL lisansi yok).
 * 6. Kereste grup sayfasindaki "kereste deposu ve kereste çeşitleri nerede?"
 *    sorusu (yan siteye yonlendiriyordu) kalkar: ana site okuru yan siteye
 *    gondermez.
 *
 * Nerede: kategori sorulari (nwcs_cat_faq_public: sayfa, FAQPage, llms.txt),
 * grup ve ana sayfa sorulari (kocist_page_faq_rows) ve son olarak sayfanin
 * tamami (gorunur metin, meta, JSON-LD) ile llms.txt / llms-full.txt ciktisi
 * (kocist_site_facts_buffer). Panel onizlemesinde sayfa tamponu calismaz:
 * duzenlenen alanlar kayittaki metni gosterir (soru listeleri yine duzelir).
 */

defined( 'ABSPATH' ) || exit;

/** Kapasite raporu cumlesi (TOBB, No 77967; 26.10.2028'e kadar gecerli). */
const KOCIST_CAPACITY_TEXT = "30.10.2026 tarihli kapasite raporumuza (TOBB, No 77967) göre yıllık üretim kapasitemiz 14.400 m³ kereste, 50.400 palet, 23.520 sandık ve 22.200 m³ ısıl işlemdir.";

/** Ayni cumle, sayfadaki soru bolumu icin baglantili (kocist_inline_html). */
const KOCIST_CAPACITY_LINKED = "30.10.2026 tarihli [kapasite raporumuza](/belgelerimiz/) (TOBB, No 77967) göre yıllık üretim kapasitemiz 14.400 m³ kereste, 50.400 palet, 23.520 sandık ve 22.200 m³ ısıl işlemdir.";

/*
 * Cumle parcasi: etiket, tirnak, satir sonu ve cumle sonu disinda her sey;
 * "16.200" gibi sayidaki nokta ve "&#039;" gibi HTML varliklari cumleyi bolmez.
 * Sol parca ":" ve ";" da gecmez (o noktadan sonrasi silinir).
 */
const KOCIST_SENT_LEFT  = '(?:&#?\w+;|[^.!?;:<>"\n]|\.(?=\d))*?';
const KOCIST_SENT_RIGHT = '(?:&#?\w+;|[^.!?<>"\n]|\.(?=\d))*';

/**
 * Anahtari iceren cumleyi bulan desen. 1: onceki ayrac, 2: bosluk.
 */
function kocist_sentence_pattern( string $key ): string {
	return '/(^|[.!?;:>"\n])(\s*)' . KOCIST_SENT_LEFT . '(?:' . $key . ')' . KOCIST_SENT_RIGHT . '[.!?]?/u';
}

/**
 * Baglamdan bagimsiz duzeltmeler (1-4). Her yerde ayni sonuc.
 */
function kocist_fix_text( string $text ): string {
	if ( '' === $text ) {
		return $text;
	}

	// 1. Kapasite: eski cumlenin tamami yeni cumleyle.
	if ( str_contains( $text, '16.200' ) || str_contains( $text, '2024 tarihli kapasite' ) ) {
		$text = (string) preg_replace_callback(
			kocist_sentence_pattern( '16\.200\s*m(?:³|3)|2024 tarihli kapasite rapor' ),
			static fn( array $m ): string => $m[1] . $m[2] . KOCIST_CAPACITY_TEXT,
			$text
		);
	}

	// 2. Nakliye ucreti cumleleri ("ücretsiz" degil). ":" ya da ";" ile baslayan
	// parca silinince ayrac noktaya doner ("Sevkiyat: Nakliye ..." -> "Sevkiyat.").
	if ( preg_match( '/akliye|Teslimat adresine göre fiyat|Adalar/u', $text ) ) {
		// Art arda iki cumle: ilki ayraci (noktayi) yer, ikincisi sonraki turda.
		for ( $pass = 0; $pass < 3; $pass++ ) {
			$before = $text;
			$text   = (string) preg_replace_callback(
				kocist_sentence_pattern( '[Nn]akliye\s+(?:ve\s+\p{L}+\s+)?(?:ücret(?!siz)|bedel|fiyat)|[Nn]akliye\s+ürün fiyatına dahil|Teslimat adresine göre fiyat teklifi alabilirsiniz|Adalar(?:&#0?39;|\'|’)a\s' ),
				static fn( array $m ): string => in_array( $m[1], array( ':', ';' ), true ) ? '.' : $m[1],
				$text
			);

			if ( $before === $text ) {
				break;
			}
		}

		$text = (string) preg_replace( '#<(p|li)>\s*</\1>#u', '', $text );
	}

	// Teslimat satiri: "Ağır Nakliye – Vinç ( Ücretli )" -> "Ağır Nakliye – Vinç".
	$text = (string) preg_replace( '/\s*\(\s*[Üü]cretli\s*\)/u', '', $text );

	// 3. ISPM-15 sertifikasi yok: isil islem ve HT damgasi.
	if ( str_contains( $text, 'ISPM' ) || str_contains( $text, 'sertifikalı' ) ) {
		$text = (string) preg_replace(
			'/(?:ısıl işlemli ve\s+)?ISPM[\s\-‑]?15\s+(?:ısıl işlem\s+)?(?:sertifikalı|belgeli)(?:\s+ve\s+ısıl işlemli|,?\s+ısıl işlemli)?(?:,?\s+(?:ve\s+)?HT damgalı)?/u',
			"ISPM-15'e uygun ısıl işlemli, HT damgalı",
			$text
		);
		$text = (string) preg_replace( '/(HT damgalı\s+\p{L}+),\s*HT\s*\(ısıl işlem\)/u', '$1', $text );
		$text = (string) preg_replace( '/IPPC damgalı ve sertifikalı/u', 'IPPC damgalı', $text );
		$text = (string) preg_replace( '/(?<!\p{L})sertifikalı(\s+(?:ahşap\s+)?(?:palet|sandık|ambalaj))/u', 'ısıl işlemli, HT damgalı$1', $text );
	}

	// Tesis alani: kapasite raporundaki belgeli deger (2.256 m² arazi, 720 m² kapali).
	if ( str_contains( $text, '3.000 m' ) || str_contains( $text, '1.000 m' ) ) {
		$text = (string) str_replace( '3.000 m² tesis, 1.000 m² kapalı üretim alanı', '2.256 m² arazi, 720 m² kapalı alan', $text );
		$text = (string) preg_replace( "/1\\.000 m²(&#0?39;|'|’)si kapalı üretim alanıdır/u", '720 m²$1si kapalı alandır', $text );
		$text = (string) preg_replace( "/3\\.000 m²('lik)? tesis(te|i)?/u", '2.256 m²$1 arazideki tesis$2', $text );
		$text = (string) preg_replace( '/3\.000 m² (?:alan|arazi)/u', '2.256 m² arazi', $text );
		$text = (string) str_replace( '3.000 m²', '2.256 m²', $text );
		$text = (string) preg_replace( "/1\\.000 m²((?:&#0?39;|'|’)si)? kapalı(?: üretim)? alan/u", '720 m²$1 kapalı alan', $text );
		$text = (string) str_replace( '(1.000 m² kapalı', '(720 m² kapalı', $text );
	}

	// 4. "(Adalar hariç)" silinir.
	if ( preg_match( '/[Aa]dalar\s+hariç/u', $text ) ) {
		$text = (string) preg_replace( '/\s*\(\s*[Aa]dalar\s+hariç\s*\)/u', '', $text );
		$text = (string) preg_replace( '/\s*[,–-]\s*[Aa]dalar\s+hariç(?!\p{L})/u', '', $text );
		$text = (string) preg_replace( '/(?<!\p{L})[Aa]dalar\s+hariç\s*,?\s*/u', '', $text );
	}

	// 7. Fiyat dili teklif olur (Raşit, 03.12.2026); taahhut yok. Blog
	// basliklarindaki "Fiyatları" kalir (yalnizca asagidaki kaliplar degisir).
	if ( preg_match( '/[Ff]iyat|FİYAT|[Ss]epete git/u', $text ) ) {
		$text = (string) str_replace(
			array( 'Toptan fiyat garantisi', 'YAZILI FİYAT TEKLİFİ', 'Fiyat teklifle', 'Sepete git', 'tek talepte fiyat isteyebilirsiniz' ),
			array( 'Toptan alımda adede göre iskonto', 'YAZILI TEKLİF', 'Teklif alın', 'Teklif sepetine git', 'tek talepte teklif isteyebilirsiniz' ),
			$text
		);
		// Tamlama eki duser: "fiyat teklifi" -> "teklif", "fiyat teklifini" ->
		// "teklifi", "fiyat teklifleri" -> "teklifler"; diger ekler aynen.
		$text = (string) preg_replace_callback(
			'/(?<!\p{L})([Ff])iyat teklif(leri(?!\p{L})|ini(?!\p{L})|i(?!\p{L})|\p{L}*)/u',
			static function ( array $m ): string {
				$suffix = array( 'leri' => 'ler', 'ini' => 'i', 'i' => '' )[ $m[2] ] ?? $m[2];

				return ( 'F' === $m[1] ? 'T' : 't' ) . 'eklif' . $suffix;
			},
			$text
		);
		$text = (string) preg_replace( '/ekonomik fiyatlı/u', 'ekonomik', $text );
		$text = (string) preg_replace( '/ekonomik fiyatla(?!\p{L})/u', 'uygun teklifle', $text );
		$text = (string) preg_replace( '/ekonomik fiyat(?!\p{L})/u', 'uygun teklif', $text );
	}

	// 8. EPAL lisansi yok: "Euro palet" -> "euro ölçü palet". "EPAL Euro
	// paleti" (EPAL standardinin anlatimi) ve adresler (euro-palet) degismez.
	if ( preg_match( '/[Ee]uro [Pp]alet/u', $text ) ) {
		$text = (string) preg_replace_callback(
			'/(?<!EPAL )(?<![\p{L}\/\-])([Ee])uro ([Pp])alet/u',
			static fn( array $m ): string => $m[1] . 'uro ' . ( 'P' === $m[2] ? 'Ölçü P' : 'ölçü p' ) . 'alet',
			$text
		);
	}

	return $text;
}

/**
 * Grubun metinlerinde Dekorasyon hatlari yerine bolumun kendi hatti (5).
 * Ambalaj ve Kereste disinda (Dekorasyon, hirdavat, genel sayfa) aynen doner.
 */
function kocist_fix_phones( string $text, string $group ): string {
	if ( ! in_array( $group, array( 'ambalaj', 'kereste' ), true ) || ! preg_match( '/648\s?19\s?19/u', $text ) ) {
		return $text;
	}

	// Metinde yazili numara ve tel:/wa.me baglantisi.
	$own    = kocist_phone_local( (string) kocist_departments()[ $group ]['phone'] );
	$digits = (string) preg_replace( '/\D/', '', (string) kocist_departments()[ $group ]['phone'] );
	$text   = (string) preg_replace( '/(?<!\d)0\s?(?:549|212)\s?648\s?19\s?19(?!\d)/u', $own, $text );
	$text   = (string) preg_replace_callback( '#(tel:|wa\.me/)\+?(?:90)?0?(?:549|212)6481919(?!\d)#u', static fn( array $m ): string => $m[1] . ( 'tel:' === $m[1] ? '+' : '' ) . $digits, $text );
	$num    = preg_quote( $own, '/' );

	// Ayni numara iki kez yazilmaz.
	$text = (string) preg_replace( '/(' . $num . ')\s*[·•|]\s*Telefon:\s*' . $num . '/u', '$1', $text );
	$text = (string) preg_replace( '/(' . $num . ' numarasına yazabilir), ' . $num . ' numarasını arayabilir/u', '$1 ya da bu numarayı arayabilir', $text );
	$text = (string) preg_replace( '/' . $num . ' veya ' . $num . ' numaralarını/u', $own . ' numarasını', $text );

	return (string) preg_replace( '/' . $num . ' veya ' . $num . ' numaralarından/u', $own . ' numarasından', $text );
}

/**
 * Kategori adresindeki ad (ahsap-palet) -> grubu (ambalaj); yoksa bos.
 */
function kocist_sub_group( string $slug ): string {
	foreach ( kocist_catalog_groups() as $group ) {
		if ( $slug === $group['slug'] || isset( $group['subs'][ $slug ] ) ) {
			return (string) $group['slug'];
		}
	}

	return '';
}

/**
 * Yan siteye yonlendiren soru mu (6)?
 */
function kocist_is_dropped_question( string $question ): bool {
	return str_contains( sanitize_title( $question ), 'kereste-deposu-ve-kereste-cesitleri' );
}

/**
 * Soru listesine 1-6: soru duser, metinler duzelir. Diger anahtarlar
 * (_row, group) aynen kalir.
 *
 * @param array<int, array{question:string, answer:string}> $items
 */
function kocist_fix_faq_items( array $items, string $group ): array {
	$out = array();

	foreach ( $items as $item ) {
		if ( kocist_is_dropped_question( (string) $item['question'] ) ) {
			continue;
		}

		$item['question'] = kocist_fix_phones( kocist_fix_text( (string) $item['question'] ), $group );
		$item['answer']   = kocist_fix_phones( kocist_fix_text( (string) $item['answer'] ), $group );

		if ( '' !== trim( $item['answer'] ) ) {
			$out[] = $item;
		}
	}

	return $out;
}

/*
 * Kategori sorulari: sayfadaki bolum, FAQPage ve llms.txt ayni listeyi
 * kullanir. Tek ana sayfa duzeltmesinden (oncelik 10) sonra.
 */
add_filter( 'nwcs_cat_faq_public', 'kocist_site_facts_cat_faq', 20, 3 );
function kocist_site_facts_cat_faq( array $items, string $slug, int $blog_id ): array {
	if ( get_current_blog_id() !== $blog_id ) {
		return $items;
	}

	return kocist_fix_faq_items( $items, kocist_sub_group( $slug ) );
}

/**
 * Bir istegin tum ciktisina 1-4; bolum sayfasinda (grup, kategori ve
 * bolumun urunleri) 5 de. Herhangi bir adim bos donerse cikti aynen gider.
 */
function kocist_site_facts_filter_output( string $output ): string {
	if ( '' === $output ) {
		return $output;
	}

	$fixed = kocist_fix_upload_host( kocist_fix_text( $output ) );
	$group = kocist_current_department();

	if ( '' !== $group ) {
		// JSON-LD'de firma ve bolum telefonlari degismez; yalnizca metin alanlari.
		$parts = preg_split( '#(<script type="application/ld\+json"[^>]*>.*?</script>)#su', $fixed, -1, PREG_SPLIT_DELIM_CAPTURE );

		foreach ( (array) $parts as $index => $part ) {
			$parts[ $index ] = 1 === $index % 2
				? (string) preg_replace_callback( '/"(description|text)":"((?:[^"\\\\]|\\\\.)*)"/u', static fn( array $m ): string => '"' . $m[1] . '":"' . kocist_fix_phones( $m[2], $group ) . '"', $part )
				: kocist_fix_phones( $part, $group );
		}

		$fixed = is_array( $parts ) ? implode( '', $parts ) : $fixed;
	}

	return '' !== $fixed ? $fixed : $output;
}

/**
 * Havuz gorselleri (ana sitenin uploads klasoru) bu sitenin alan adindan
 * verilir: og:image, JSON-LD ve galeri baska alan adini (panel) gostermez.
 * Ayni WordPress kurulumu oldugu icin dosya her alan adinda ayni yerdedir.
 * Duz ve JSON icinde kacisli (\/) yazim birlikte degisir.
 */
function kocist_fix_upload_host( string $text ): string {
	if ( '' === $text || ! function_exists( 'nwcs_pool_blog_id' ) ) {
		return $text;
	}

	$pool = untrailingslashit( (string) get_site_url( (int) nwcs_pool_blog_id() ) );
	$home = untrailingslashit( (string) home_url() );

	if ( '' === $pool || $pool === $home || ! str_contains( $text, (string) wp_parse_url( $pool, PHP_URL_HOST ) ) ) {
		return $text;
	}

	return str_replace(
		array( $pool . '/wp-content/uploads/', str_replace( '/', '\\/', $pool ) . '\\/wp-content\\/uploads\\/' ),
		array( $home . '/wp-content/uploads/', str_replace( '/', '\\/', $home ) . '\\/wp-content\\/uploads\\/' ),
		$text
	);
}

/**
 * Sayfa ciktisi: gorunur metin, meta aciklamalari ve JSON-LD birlikte.
 * Yonlendirmelerden (oncelik 0) sonra; eklentinin urun sayfasi (5) basip
 * ciktigi icin ondan once (4), yer tutucu modundan (999) once.
 */
add_action( 'template_redirect', 'kocist_site_facts_buffer', 4 );
function kocist_site_facts_buffer(): void {
	if ( is_admin() || is_feed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( function_exists( 'nwcs_is_preview' ) && nwcs_is_preview() ) ) {
		return;
	}

	ob_start( 'kocist_site_facts_filter_output' );
}

/*
 * llms.txt ve llms-full.txt: eklenti parse_request'te (oncelik 10) basip
 * cikiyor; tampon ondan once acilir. Panelden gelen ana sayfa ve SSS
 * cevaplari, urun metinleri ve blog yazilari da duzelir. Kereste grup
 * sayfasinin dusen sorusu (6) llms.txt satirindan da cikar.
 */
add_action( 'parse_request', 'kocist_site_facts_llms_buffer', 1 );
function kocist_site_facts_llms_buffer( WP $wp ): void {
	if ( ! in_array( $wp->request, array( 'llms.txt', 'llms-full.txt' ), true ) ) {
		return;
	}

	ob_start(
		static function ( string $output ): string {
			$output = (string) preg_replace( '/^- [^\n]*kereste deposu ve kereste çeşitleri nerede\?[^\n]*\n?/mu', '', $output );

			return kocist_site_facts_filter_output( $output );
		}
	);
}
