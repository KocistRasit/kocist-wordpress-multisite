<?php
/**
 * Tek ana sayfa ve kategori sayfasi ekleri (Raşit onayi, 02.12.2026).
 *
 * 1. Euro olcu palet ve ISPM-15 isil islemli palet tek ana sayfada:
 *    /kategoriler/ambalaj/euro-palet/. Ayni aramada yarisan uc adres buraya
 *    301 ile gider (kocist_merge_rules): ISPM-15 kategorisi ve iki urun
 *    sayfasi. Adresler menude, kartlarda, aramada, beslemede ve site
 *    haritasinda dogrudan ana sayfayi gosterir; yonlendirme zinciri yok.
 *    ISPM-15 kategorisinin urunu ana sayfada listelenir, sorulari ana sayfanin
 *    sorularina eklenir (ayni soru iki kez yazilmaz).
 * 2. Kategori sayfasi ekleri (kocist_page_extras): ana sayfanin basligi,
 *    giris metni, arama basligi/aciklamasi, urun listesinin ustune ve altina
 *    metin bolumleri ve ek sorular. Ahsap pergola sayfasina onayli teras
 *    pergolasi bolumu burada.
 * 3. "EPAL" yazilmaz (KOÇİST'in EPAL lisansi yok): tek ana sayfanin sorulari,
 *    basligi, giris metni, arama basligi/aciklamasi ve JSON-LD'si "euro ölçü
 *    palet" der (kocist_no_epal_on). Baska sayfalardaki EPAL metni (civi
 *    urunleri, blog) veritabani icerigidir; dokunulmaz.
 *
 * Kategori adlari, giris metinleri ve sorular havuzda (ag yonetimi, veritabani);
 * bu dosya yalnizca bu sitenin ciktisini duzenler, havuzdaki kayda dokunmaz.
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ */
/* Tek ana sayfa: kurallar                                              */
/* ------------------------------------------------------------------ */

/**
 * Ana sayfaya katilan adresler. 'sub': yonlenen kategori (grup/kategori),
 * 'paths': 301 ile ana sayfaya giden adresler (site kokune gore).
 *
 * @return array<int, array{group:string, sub:string, into:string, paths:string[]}>
 */
function kocist_merge_rules(): array {
	return array(
		array(
			'group' => 'ambalaj',
			'sub'   => 'ispm-15-isil-islemli-palet',
			'into'  => 'euro-palet',
			'paths' => array(
				'/kategoriler/ambalaj/ispm-15-isil-islemli-palet/',
				'/urun/euro-palet/',
				'/urun/ispm-15-isil-islemli-ahsap-palet/',
			),
		),
	);
}

/**
 * Site kokune gore yol: kucuk harf, basta ve sonda egik cizgi (alt dizindeki
 * yerel kopyada /kocist/ oneki atilir). Tam adres ya da yol alir.
 */
function kocist_site_path( string $address ): string {
	$path = rawurldecode( (string) wp_parse_url( $address, PHP_URL_PATH ) );
	$home = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );

	if ( '' !== $home && ( $path === $home || str_starts_with( $path, $home . '/' ) ) ) {
		$path = substr( $path, strlen( $home ) );
	}

	$path = '/' . trim( $path, '/' );

	return mb_strtolower( '/' === $path ? '/' : $path . '/' );
}

/**
 * Ana sayfa (kategori) bu sitede bu grubun altinda yerlesik mi? Havuzun
 * kategori kaydindan bakilir, kategori agacindan degil: agac urun listesini,
 * urun listesi urun adresini (kocist_merged_product_url) okur; agaca bakmak
 * dongu olurdu.
 */
function kocist_merge_rule_active( array $rule ): bool {
	if ( ! function_exists( 'nwcs_pool_categories' ) || ! function_exists( 'nwcs_catalog_site_key' ) ) {
		return false;
	}

	$site_key = nwcs_catalog_site_key( get_current_blog_id() );

	return '' !== $site_key && $rule['group'] === (string) ( nwcs_pool_categories()[ $rule['into'] ]['placement'][ $site_key ] ?? '' );
}

/**
 * Yonlenen yol => ana sayfanin yolu. Ana sayfa (kategori) bu sitede yoksa
 * bos: olmayan sayfaya yonlendirme yapilmaz, eski sayfalar acik kalir.
 * Kategori adresi kocist_catalog_groups'taki bicimde (/kategoriler/<grup>/<kategori>/).
 *
 * @return array<string, string>
 */
function kocist_merged_paths(): array {
	// Site basina saklanir (switch_to_blog ile baska siteye gecilse de dogru liste).
	static $cache = array();

	$blog_id = get_current_blog_id();

	if ( isset( $cache[ $blog_id ] ) ) {
		return $cache[ $blog_id ];
	}

	// Havuz kategorileri 'init'ten sonra okunur; daha erken cagrida bos doner, saklanmaz.
	if ( ! did_action( 'init' ) ) {
		return array();
	}

	$paths = array();

	foreach ( kocist_merge_rules() as $rule ) {
		if ( ! kocist_merge_rule_active( $rule ) ) {
			continue;
		}

		foreach ( $rule['paths'] as $path ) {
			$paths[ kocist_site_path( $path ) ] = '/kategoriler/' . $rule['group'] . '/' . $rule['into'] . '/';
		}
	}

	$cache[ $blog_id ] = $paths;

	return $paths;
}

/**
 * Kurallardan bu sitede etkin olanlar (ana sayfa kategorisi yerlesik).
 *
 * @return array<int, array>
 */
function kocist_active_merge_rules(): array {
	return kocist_merged_paths() ? array_values( array_filter( kocist_merge_rules(), 'kocist_merge_rule_active' ) ) : array();
}

/**
 * Alan adi karsilastirmasi: "www." oneki yok sayilir.
 */
function kocist_same_host( string $host ): bool {
	$strip = static fn( string $value ): string => preg_replace( '/^www\./i', '', strtolower( $value ) );

	return $strip( $host ) === $strip( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
}

/**
 * Adres yonlenen adreslerden biriyse ana sayfanin yolu; degilse bos.
 * Yalnizca site ici adres (yol ya da bu sitenin tam adresi).
 */
function kocist_merged_target( string $address ): string {
	$address = trim( $address );

	if ( '' === $address || str_starts_with( $address, '#' ) || str_starts_with( $address, '//' ) ) {
		return '';
	}

	$host = (string) wp_parse_url( $address, PHP_URL_HOST );

	if ( '' !== $host && ! kocist_same_host( $host ) ) {
		return '';
	}

	if ( '' === $host && ! str_starts_with( $address, '/' ) ) {
		return '';
	}

	$paths = kocist_merged_paths();
	$path  = kocist_site_path( $address );

	if ( isset( $paths[ $path ] ) ) {
		return $paths[ $path ];
	}

	// Yonlenen kategorinin sayfalari (/kategoriler/.../page/2/): ana sayfanin ilk sayfasi.
	if ( preg_match( '~^(/kategoriler/[^/]+/[^/]+/)page/\d+/$~', $path, $match ) && isset( $paths[ $match[1] ] ) ) {
		return $paths[ $match[1] ];
	}

	return '';
}

/*
 * Kalici yonlendirme. Eklentinin urun sayfasi (template_redirect 5) ve
 * kategori sayfasi (6) cizilmeden once; sorgu dizgesi korunur. Panel
 * onizlemesi yonlenmez.
 */
add_action( 'template_redirect', 'kocist_merged_redirect', 0 );
function kocist_merged_redirect(): void {
	if ( function_exists( 'nwcs_is_preview' ) && nwcs_is_preview() ) {
		return;
	}

	$uri    = (string) ( $_SERVER['REQUEST_URI'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- yalnizca karsilastirma; hedef sabit.
	$target = kocist_merged_target( (string) wp_parse_url( $uri, PHP_URL_PATH ) );

	if ( '' === $target ) {
		return;
	}

	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );

	wp_safe_redirect( home_url( $target ) . ( '' !== $query ? '?' . $query : '' ), 301, 'Kocist' );
	exit;
}

/**
 * Kategori agacindan yonlenen kategori cikar (menu, yan liste, site haritasi,
 * llms.txt); menude yonlenen bir adrese giden ek baglanti da cikar. Ana
 * sayfaya sayfa basligi ('heading') eklenir. kocist_catalog_groups icinden.
 */
function kocist_merged_groups( array $groups ): array {
	foreach ( kocist_active_merge_rules() as $rule ) {
		if ( ! isset( $groups[ $rule['group'] ]['subs'][ $rule['into'] ] ) ) {
			continue;
		}

		$old = array_map( 'kocist_site_path', $rule['paths'] );

		foreach ( $groups[ $rule['group'] ]['subs'] as $slug => $sub ) {
			$links = array( (string) $sub['url'], (string) $sub['link'], (string) $sub['menu_url'] );

			if ( $slug === $rule['sub'] || array_intersect( array_map( 'kocist_site_path', $links ), $old ) ) {
				unset( $groups[ $rule['group'] ]['subs'][ $slug ] );
			}
		}
	}

	foreach ( $groups as $group_slug => $group ) {
		foreach ( $group['subs'] as $slug => $sub ) {
			$heading = (string) ( kocist_page_extras()[ $slug ]['heading'] ?? '' );

			if ( '' !== $heading ) {
				$groups[ $group_slug ]['subs'][ $slug ]['heading'] = $heading;
			}
		}
	}

	return $groups;
}

/**
 * Yonlenen kategoriye yerlesik urunun kategorisi: ana sayfa. Urun ana
 * sayfada listelenir. Kural yoksa kategori aynen doner.
 */
function kocist_merged_sub( string $group, string $sub ): string {
	// Kural etkin degilse (ana sayfa kategorisi sitede yok) urun yerinde kalir.
	foreach ( kocist_active_merge_rules() as $rule ) {
		if ( $rule['group'] === $group && $rule['sub'] === $sub ) {
			return $rule['into'];
		}
	}

	return $sub;
}

/**
 * Sayfasi ana sayfaya yonlenen urun mu? (Urunun /urun/<slug>/ adresine gore.)
 */
function kocist_is_merged_product( array $product ): bool {
	$slug = (string) ( $product['slug'] ?? '' );

	return '' !== $slug && '' !== kocist_merged_target( '/urun/' . $slug . '/' );
}

/**
 * Adres goruntulenen sayfanin kendisi mi? (Yol karsilastirmasi.)
 */
function kocist_is_current_url( string $url ): bool {
	$request = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- yalnizca karsilastirma.

	return '' !== $url && '' !== $request && kocist_site_path( $url ) === kocist_site_path( $request );
}

/*
 * Yonlenen urunun adresi ana sayfa: kart, ilgili urunler, arama, teklif
 * sepeti, urun beslemesi ve llms.txt dogrudan ana sayfaya baglanir.
 * Suzgec NWCS 0.34.14'ten beri var.
 */
add_filter( 'nwcs_product_url', 'kocist_merged_product_url', 10, 3 );
function kocist_merged_product_url( string $url, string $slug, int $blog_id ): string {
	if ( get_current_blog_id() !== $blog_id ) {
		return $url;
	}

	$target = kocist_merged_target( '/urun/' . $slug . '/' );

	return '' !== $target ? home_url( $target ) : $url;
}

/**
 * Panelde yazilmis site ici baglanti (menu, alt bilgi, satir ici baglanti)
 * yonlenen bir adresi gosteriyorsa ana sayfa; sorgu ve capa (#sss) korunur. Degilse
 * adres aynen doner. kocist_link icinden.
 */
function kocist_merged_link( string $url ): string {
	$target = kocist_merged_target( $url );

	if ( '' === $target ) {
		return $url;
	}

	$query    = (string) wp_parse_url( $url, PHP_URL_QUERY );
	$fragment = (string) wp_parse_url( $url, PHP_URL_FRAGMENT );
	$address  = str_starts_with( trim( $url ), '/' ) ? $target : home_url( $target );

	return $address . ( '' !== $query ? '?' . $query : '' ) . ( '' !== $fragment ? '#' . $fragment : '' );
}

/*
 * Yazi ve sayfa icerigindeki (blog, /teslimat/) site ici baglanti yonlenen
 * bir adresi gosteriyorsa dogrudan ana sayfa yazilir: 301 zinciri olmaz.
 * Kayit degismez. Oncelik 100: kocist_post_content (99) paneldeki govdeyi
 * yazdiktan sonra. Yalnizca eslesen href degisir; diger baglantilar (dis
 * adres, #capa, mailto:, tel:, whatsapp:) bayt bayt aynen kalir.
 */
add_filter( 'the_content', 'kocist_merged_content_links', 100 );
function kocist_merged_content_links( $html ) {
	// Etkin kural yoksa (ana sayfa kategorisi sitede yok) hic dokunulmaz.
	if ( ! is_string( $html ) || false === strpos( $html, 'href=' ) || ! kocist_merged_paths() ) {
		return $html;
	}

	$out = preg_replace_callback(
		'#(?<![\w:-])href=(["\'])([^"\']+)\1#',
		static function ( array $m ): string {
			$url = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );
			$new = kocist_merged_link( $url );

			return $new === $url ? $m[0] : 'href=' . $m[1] . esc_url( $new ) . $m[1];
		},
		$html
	);

	// PCRE hatasinda (null) icerik bosalmasin: aynen doner.
	return null === $out ? $html : $out;
}

/* ------------------------------------------------------------------ */
/* Sorular                                                              */
/* ------------------------------------------------------------------ */

/*
 * Kategori sorulari: yonlenen kategorinin listesi bos (sayfasi yok), sorulari
 * ana sayfaya eklenir; ana sayfadaki bir soruyu tekrar edenler atlanir.
 * Sayfadaki bolum, FAQPage ve llms.txt ayni listeyi kullanir. Suzgec NWCS
 * 0.34.14'ten beri var.
 */
add_filter( 'nwcs_cat_faq_public', 'kocist_merged_faq', 10, 3 );
function kocist_merged_faq( array $items, string $slug, int $blog_id ): array {
	if ( get_current_blog_id() !== $blog_id ) {
		return $items;
	}

	foreach ( kocist_active_merge_rules() as $rule ) {
		if ( $slug === $rule['sub'] ) {
			return array();
		}

		if ( $slug === $rule['into'] && function_exists( 'nwcs_cat_faq_rows' ) && function_exists( 'nwcs_catalog_site_key' ) ) {
			$skip = array_flip( array_map( 'sanitize_title', (array) ( kocist_page_extras()[ $slug ]['skip_merged_faq'] ?? array() ) ) );

			foreach ( nwcs_cat_faq_rows( $rule['sub'], nwcs_catalog_site_key( $blog_id ) ) as $row ) {
				if ( '' !== $row['q'] && '' !== $row['a'] && ! isset( $skip[ sanitize_title( $row['q'] ) ] ) ) {
					$items[] = array( 'question' => $row['q'], 'answer' => $row['a'] );
				}
			}
		}
	}

	// Sayfanin ek sorulari; havuzda ayni soru yazildiysa ikinci kez eklenmez.
	// Cevap duz metin: urun sayfasindaki soru kutusu ve llms.txt de bu listeyi
	// okur. Baglanti yalnizca kategori sayfasinda (kocist_faq_with_links).
	$asked = array_flip( array_map( static fn( array $item ): string => sanitize_title( $item['question'] ), $items ) );

	foreach ( (array) ( kocist_page_extras()[ $slug ]['faq'] ?? array() ) as $row ) {
		if ( ! isset( $asked[ sanitize_title( $row['question'] ) ] ) ) {
			$items[] = array( 'question' => $row['question'], 'answer' => kocist_strip_inline_links( $row['answer'] ) );
		}
	}

	// EPAL duzeltmesi yalnizca tek ana sayfanin (ve ona katilan kategorinin) sorularinda.
	if ( ! kocist_is_main_sub( $slug ) ) {
		return $items;
	}

	return array_map(
		static fn( array $item ): array => array(
			'question' => kocist_no_epal( (string) $item['question'] ),
			'answer'   => kocist_no_epal( (string) $item['answer'] ),
		),
		$items
	);
}

/**
 * Kategori sayfasindaki soru bolumu icin: kodda eklenen sorularin cevabi
 * baglantili ([yazi](/adres/)) bicimiyle doner; digerleri aynen.
 *
 * @param array<int, array{question:string, answer:string}> $rows
 */
function kocist_faq_with_links( string $slug, array $rows ): array {
	$linked = array();

	foreach ( (array) ( kocist_page_extras()[ $slug ]['faq'] ?? array() ) as $row ) {
		$linked[ sanitize_title( $row['question'] ) ] = $row['answer'];
	}

	foreach ( $rows as $index => $row ) {
		$key = sanitize_title( (string) $row['question'] );

		if ( isset( $linked[ $key ] ) && kocist_strip_inline_links( $linked[ $key ] ) === (string) $row['answer'] ) {
			$rows[ $index ]['answer'] = $linked[ $key ];
		}
	}

	return $rows;
}

/* ------------------------------------------------------------------ */
/* EPAL yazilmaz                                                        */
/* ------------------------------------------------------------------ */

/**
 * Tek ana sayfa mi (etkin bir kuralin 'into' kategorisi)? EPAL duzeltmesi
 * yalnizca bu sayfada calisir; civi urunleri ve kategorileri gibi baska
 * sayfalardaki EPAL metni veritabani icerigidir, oldugu gibi kalir.
 */
function kocist_is_main_sub( string $sub ): bool {
	if ( '' === $sub ) {
		return false;
	}

	foreach ( kocist_active_merge_rules() as $rule ) {
		if ( $rule['into'] === $sub ) {
			return true;
		}
	}

	return false;
}

/**
 * Ana sayfadaysa kocist_no_epal, degilse metin aynen.
 */
function kocist_no_epal_on( string $sub, string $text ): string {
	return kocist_is_main_sub( $sub ) ? kocist_no_epal( $text ) : $text;
}

/**
 * KOÇİST'in EPAL lisansi yok: "Euro palet (EUR/EPAL)" -> "Euro ölçü palet",
 * "EPAL palet" -> "euro ölçü palet". Yalnizca tek ana sayfanin metninde
 * kullanilir (kocist_no_epal_on); buyuk harfli EPAL kisaltmasi degisir.
 */
function kocist_no_epal( string $text ): string {
	if ( ! str_contains( $text, 'EPAL' ) ) {
		return $text;
	}

	$text = (string) preg_replace( '/\b(Euro|euro|EURO)\s+palet\s*\(\s*(?:EUR\s*\/\s*)?EPAL(?:\s*\/\s*EUR)?\s*\)/u', '$1 ölçü palet', $text );
	$text = (string) preg_replace( '/\s*\(\s*(?:EUR\s*\/\s*)?EPAL(?:\s*\/\s*EUR)?\s*\)/u', '', $text );
	$text = (string) preg_replace( '/\b(?:EUR\s*\/\s*)?EPAL\s+(palet)/u', 'euro ölçü $1', $text );
	$text = (string) preg_replace( '/\bEUR\s*\/\s*EPAL\b/u', 'euro ölçü palet', $text );
	// Ekli bicim ("EPAL'in"): "euro ölçü paletin".
	$text = (string) preg_replace( "/\\bEPAL['’](\\p{L}+)/u", 'euro ölçü paletin', $text );

	return (string) preg_replace( '/\bEPAL\b/u', 'euro ölçü palet', $text );
}

/*
 * Tek ana sayfanin JSON-LD'si (ad, aciklama, sorular): havuz metninde EPAL
 * gecse de semaya yazilmaz. Adres alanlari ve adres gibi gorunen degerler
 * (url, @id, gorsel...) degismez. Baska kategori ve urun sayfalarina dokunulmaz.
 */
add_filter( 'nwcs_seo_graph', 'kocist_seo_graph_no_epal', 99 );
function kocist_seo_graph_no_epal( array $graph ): array {
	if ( ! kocist_is_catalog_request() ) {
		return $graph;
	}

	$current = kocist_catalog_current();

	if ( ! kocist_is_main_sub( (string) ( $current['sub']['slug'] ?? '' ) ) ) {
		return $graph;
	}

	return kocist_no_epal_tree( $graph );
}

/**
 * Dizideki metinlere kocist_no_epal; adres anahtarlari ve adres degerleri atlanir.
 */
function kocist_no_epal_tree( array $node ): array {
	$skip = array( 'url', '@id', 'image', 'logo', 'sameAs', 'contentUrl', 'thumbnailUrl', 'embedUrl', 'item', '@type', '@context' );

	foreach ( $node as $key => $value ) {
		if ( is_string( $key ) && in_array( $key, $skip, true ) ) {
			continue;
		}

		if ( is_array( $value ) ) {
			$node[ $key ] = kocist_no_epal_tree( $value );
		} elseif ( is_string( $value ) && ! preg_match( '~^(?:[a-z][a-z0-9+.-]*:|/|www\.)~i', $value ) ) {
			$node[ $key ] = kocist_no_epal( $value );
		}
	}

	return $node;
}

/* ------------------------------------------------------------------ */
/* Kategori sayfasi ekleri                                              */
/* ------------------------------------------------------------------ */

/**
 * Kategori basina ekler (anahtar kategori slug'i; grup sayfasi icin
 * 'grp-<grup>', orn. 'grp-kereste': heading, lead, seo_title, seo_description,
 * before, after ve faq kullanilir; grup sorulari panelde, 'faq' onlarin sonuna
 * eklenir: kocist_page_faq_rows):
 *   heading          sayfa basligi (H1); menude ve yan listede kategori adi kalir
 *   lead             giris metni (havuzdaki alt metnin yerine)
 *   seo_title        arama basligi (site adi eklenmez)
 *   seo_description  arama aciklamasi
 *   before / after   urun listesinin ustune / altina bolumler (kocist_extra_blocks)
 *   faq              havuzdaki sorularin sonuna eklenen sorular
 *   skip_merged_faq  ana sayfaya katilan kategorinin, burada zaten cevabi olan sorulari
 *
 * Metin kurallari: fiyat, KDV ve online satis yok ("Teklif alın"); yalnizca
 * dogrulanmis ifadeler. Ambalaj hatti 0532 374 98 32, Kamelya hatti 0549 648 19 19.
 *
 * @return array<string, array>
 */
function kocist_page_extras(): array {
	return array(
		// Ambalaj: Dalga B, 2. parti. 'heading' ve 'seo_title' yok (palet H1'inde
		// "Fiyatları" kararı bekliyor; sandık başlığı 2. dalgada).
		'ahsap-palet'   => array(
			'lead'            => "Ahşap palet imalatı Çatalca Kestanelik'teki kendi tesisimizde yapılır: 80x120 ve 100x120 cm standart paletin yanında makine paleti, tek girişli ve çember kanallı palet ile yüke göre özel ölçü palet üretiyoruz. Yurt dışına gidecek paletin ısıl işlemi de bizde, fırın tesisin içinde. Tek adetlik siparişi de alıyoruz; adet arttıkça iskonto uygulanır.",
			'seo_description' => "Çatalca'da ahşap palet imalatı: 80x120 ve 100x120 cm, makine paleti, tek girişli ve özel ölçü. Kendi fırınımızda ısıl işlem, TR-1080-HT. Teklif: 0532 374 98 32",
			'after'           => array(
				array( 'h2', 'Palet tipleri ve ölçüleri' ),
				array(
					'table',
					array( 'Palet tipi', 'Hangi yük için', 'Ölçü' ),
					array(
						array( '[Kavak ahşap palet](/urun/kavak-ahsap-palet-uretimi/)', 'Depolama, yurt içi sevkiyat, ihracat; hafif', '800x1200 mm, 1000x1200 mm ya da özel ölçü; 2 ya da 4 yönlü giriş' ),
						array( '[Euro ölçü palet](/kategoriler/ambalaj/euro-palet/)', 'Raf, forklift, tır ve konteyner', '800x1200 mm, yükseklik yaklaşık 144 mm; 9 takoz, 3 kızak' ),
						array( '[Makine paleti](/urun/makine-paleti/)', 'Ağır yük, makine', 'Makineye göre özel ölçü' ),
						array( '[Tonaj makine paleti](/urun/ahsap-palet-tonaj-makine-paleti/)', 'Makine, motor, pres, kalıp', 'Makineye göre özel ölçü' ),
						array( '[Tek girişli ahşap palet](/urun/tek-girisli-ahsap-palet/)', 'Ağır yük; kirişli, rijit yapı', 'Standart ve özel ölçü' ),
						array( '[Çember kanallı ahşap palet](/urun/cember-kanalli-ahsap-palet/)', 'Yükü çemberle palete sabitlemek', 'Yüke göre' ),
						array( '[Rulo ve silindirik malzeme paleti](/urun/rulo-silindirik-malzeme-tasima-paleti/)', 'Rulo, boru, makara; eğimli üst yüzey (V kızaklı)', 'Yüke göre' ),
						array( '[Pano palet takozu](/urun/pano-palet-takozu/)', 'Elektrik panosunun forklift ve transpaletle taşınması', 'Pano ölçüsüne göre' ),
					),
					'Ahşap palet tipleri',
				),
				array( 'p', 'Listede olmayan ölçü ve yükler için paleti yüke göre tasarlarız.' ),
				array( 'h2', 'Kapasite ve belgeler' ),
				array(
					'dl',
					array(
						'Yıllık palet kapasitesi'      => '50.400 adet: TOBB onaylı kapasite raporu, No 77967, 30.10.2026 ([belgeyi görün](/belgelerimiz/#kapasite-raporu))',
						'Yıllık ısıl işlem kapasitesi' => '22.200 m³',
						'Isıl işlem'                   => 'Kendi fırınımızda, tesisin içinde',
						'Isıl işlem çıktısı'           => 'İrsaliye ve faturayla birlikte verilir',
						'Tesis'                        => 'Çatalca Kestanelik: 2.256 m² arazi, 720 m² kapalı alan',
						'Teslimat'                     => "İstanbul'un tamamı ve Trakya, kendi araçlarımızla; stoktaki ürünlerde aynı gün",
					),
				),
				array( 'h3', 'Palette ISPM-15 damgası' ),
				array( 'p', 'Yurt dışına giden ahşap ambalaj, ISPM-15’e göre onaylı bir işlemden geçirilir ve bunu gösteren damgayı taşır; bizim uyguladığımız işlem ısıl işlemdir (HT). Damgada IPPC simgesinin yanında ülke kodu TR, işlemi yapan işletmenin numarası ve işlem kodu yer alır; paletlerimizde bu satır TR-1080-HT olarak okunur.' ),
				array( 'p', '800x1200 mm standart palet için [euro ölçü palet](/kategoriler/ambalaj/euro-palet/) sayfamıza, damganın nasıl okunduğu için [ISPM-15 nedir, damga nasıl okunur?](/ispm-15-nedir-damga-nasil-okunur/) rehberimize bakın.' ),
				array( 'cta', 'Ambalaj hattı', '0532 374 98 32', 'Palet tipini, ölçüsünü, adedini ve teslim adresini yazın; ihracat için ısıl işlem gerekiyorsa belirtin.' ),
			),
		),
		'ahsap-sandik'  => array(
			'lead'  => "Ahşap sandık; makineyi, yedek parçayı ve sanayi ürününü sevkiyatta darbeye, neme ve devrilmeye karşı koruyan ahşap ambalajdır. Çatalca'daki tesisimizde kapalı ve kafes tip ihracat sandığı, mil, cam ve mermer sandığı, fuar sandığı ve OSB sandık yapıyor, her sandığı içine girecek yüke göre ölçülendiriyoruz. Yurt dışına giden sandıkta kızak, takoz ve masif tahtalar HT damgalı olur; ısıl işlem çıktısını irsaliye ve faturayla birlikte veriyoruz.",
			'after' => array(
				array( 'h2', 'Sandık türleri ve yapıları' ),
				array(
					'table',
					array( 'Sandık türü', 'Kullanım', 'Yapı' ),
					array(
						array( '[İhracat sandığı](/urun/ihracat-sandigi/)', 'Yurt dışına giden makine, yedek parça ve sanayi ürünü', 'Kapalı ya da kafes tip; kızaklı ya da palet tabanlı; isteğe bağlı bariyer film' ),
						array( '[Ahşap sandık](/urun/ahsap-sandik-imalati/)', 'Yurt içi sevkiyat, depolama ve ihracat', 'Yükün ölçüsüne ve ağırlığına göre' ),
						array( '[Ahşap mil sandığı](/urun/ahsap-mil-sandigi/)', 'Mil ve uzun parçalar', 'İç destekli; mil çapına göre oyulmuş ahşap yataklı' ),
						array( '[Cam sandığı](/urun/ahsap-cam-sandigi/)', 'Cam taşıma ve ihracat', 'İç destekli; kapalı ya da kafes' ),
						array( '[Ahşap mermer kasası](/urun/ahsap-mermer-kasasi/)', 'Mermer ve doğal taş', 'İç destekli, paletli taban' ),
						array( '[Fuar sandığı](/urun/fuar-sandigi/)', 'Fuar ve sergi malzemesi', 'Özel ölçü' ),
						array( '[OSB sandık](/urun/osb-sandik/)', 'Sanayi ve ihracat ürünleri', 'OSB gövde (hafif, düzgün yüzeyli levha)' ),
					),
					'Ahşap sandık türleri',
				),
				array(
					'dl',
					array(
						'Gövde malzemesi' => 'OSB, kontrplak, çam ya da kavak; yüke ve sevkiyata göre',
						'Takoz'           => 'Meşe, dışbudak, çam ya da kavak; isteğe göre',
					),
				),
				array( 'h2', 'Sandıkta ISPM-15 hangi parçaları kapsar?' ),
				array( 'p', 'ISPM-15 yalnız masif ahşaba uygulanır: sandığın kızağı, takozu ve masif tahtaları kapsamdadır; OSB, kontrplak ya da presli ahşap levhadan yapılan gövde ise kapsam dışında kalır. İhracat sandığında bu parçalar fırınımızdan geçer ve TR-1080-HT damgası taşır. Damganın nasıl okunduğunu [ISPM-15 nedir, damga nasıl okunur?](/ispm-15-nedir-damga-nasil-okunur/) rehberimizde anlattık.' ),
				array( 'h3', 'Isıl işlem ve üretim kapasitesi' ),
				array( 'p', "TOBB'un 30.10.2026 tarihinde 77967 numarayla onayladığı [kapasite raporumuza](/belgelerimiz/#kapasite-raporu) göre yıllık sandık kapasitemiz 23.520 adet, ısıl işlem kapasitemiz 22.200 m³'tür." ),
				array( 'h3', 'İhracat sandığı seçerken' ),
				array(
					'ul',
					array(
						'Hassas makine ve uzun deniz yolu için kapalı sandık; büyük ve daha az hassas parça için daha hafif [kafes sandık](/kategoriler/ambalaj/ahsap-kafes/).',
						'Ağır yükte taban ve kızak güçlendirilir; yük iç sabitleme çıtaları ve takozlarla sabitlenir.',
						'Nem riskinde bariyer film eklenebilir.',
						'Yurt dışı sevkiyatta masif parçalar ısıl işlemli ve HT damgalı olmalıdır.',
					),
				),
				array( 'cta', 'Ambalaj hattı', '0532 374 98 32', 'Yükün boyunu, enini, yüksekliğini ve ağırlığını, kaç sandık istediğinizi ve teslim adresini yazın; ihracata gidecekse belirtin.' ),
			),
		),
		'ahsap-kafes'   => array(
			'lead'  => "Ahşap kafes, yükü tamamen kapatmadan koruyan açık yapılı ahşap ambalajdır. Çatalca'daki tesisimizde iki tip üretiyoruz: makine, motor, pompa ve yedek parça için çıtalı kafes sandık; profil, boru ve panel gibi uzun ya da hacimli ürünler için açık çerçeveli sarma kafes. Ölçüyü yüke göre belirliyoruz; ihracat siparişinde kafes ısıl işlemli ve TR-1080-HT damgalı teslim edilir.",
			'after' => array(
				array( 'h2', 'Kafes sandık mı, sarma kafes mi?' ),
				array(
					'table',
					array( 'Tip', 'Ne için', 'Yapı' ),
					array(
						array( '[Ahşap kafes sandık](/urun/ahsap-kafes/)', 'Makine, motor, pompa, yedek parça, metal aksam', 'Çıtalı açık kasa, kızaklı taban, köşelerde çapraz destek; forklift ve vinçle taşınır' ),
						array( '[Ahşap sarma kafes](/urun/ahsap-sarma-kafes/)', 'Profil, boru, panel, uzun ve hacimli ürün, fuar malzemesi', 'Açık çerçeve; streç, shrink ya da bantla sarılır; forklift uyumlu paletli taban' ),
					),
					'Ahşap kafes tipleri',
				),
				array(
					'dl',
					array(
						'Malzeme' => 'OSB, kontrplak, çam ya da kavak; isteğe göre',
						'Ölçü'    => 'Yüke göre özel ölçü',
					),
				),
				array( 'p', 'Elektronik aksamlı bir makine taşıyorsanız ya da yük uzun bir deniz yolculuğuna çıkacaksa kafes yerine kapalı [ahşap sandık](/kategoriler/ambalaj/ahsap-sandik/) seçin.' ),
				array( 'p', 'Kafesler sandıklarla aynı hatta üretilir; tesisin yıllık sandık ve ısıl işlem kapasitesi [TOBB kapasite raporumuzda](/belgelerimiz/#kapasite-raporu) yazılıdır.' ),
				array( 'cta', 'Ambalaj hattı', '0532 374 98 32', 'Yükün ölçüsünü ve ağırlığını, kafes adedini ve sevkiyatın yurt içi mi ihracat mı olduğunu yazın.' ),
			),
		),
		'euro-palet'    => array(
			'heading'         => 'Euro Ölçü Palet ve ISPM-15 Isıl İşlemli Palet',
			'lead'            => "Euro ölçü palet, 800x1200 mm tabanlı, 9 takozlu ve 3 kızaklı, dört yönden forklift ve transpaletle alınabilen standart ahşap palettir. Bu paleti Çatalca'daki tesisimizde üretiyoruz; ihracata gidecek palet fırınımızdan HT damgalı çıkar. 800x1200 mm'ye uymayan yükler için paleti yükün ölçüsüne göre yaparız.",
			'seo_title'       => 'Euro Ölçü Palet ve ISPM-15 Isıl İşlemli Palet | KOÇİST',
			'seo_description' => "Euro ölçü palet 800x1200 mm ve ISPM-15 ısıl işlemli palet: Çatalca'da üretim, kendi fırınımızda TR-1080-HT damga. İstanbul ve Trakya'ya teslimat.",
			'after'           => array(
				array( 'h2', 'Euro ölçü palet ve ISPM-15 ısıl işlemli palet' ),
				array( 'h3', 'Ölçü ve yapı' ),
				array(
					'dl',
					array(
						'Ölçü'                         => '800 x 1200 mm, yükseklik yaklaşık 144 mm',
						'Yapı'                         => '9 takoz, 3 kızak',
						'Forklift ve transpalet girişi' => '4 yönlü',
						'Isıl işlem'                   => 'ISPM-15, HT damgalı (TR-1080-HT)',
						'Isıl işlem çıktısı'           => 'İrsaliye ve faturayla birlikte verilir',
						'Özel ölçü'                    => 'Her boyut ve kapasitede ısıl işlemli palet',
						'Kullanım'                     => 'Depolama, raf sistemi, tır ve konteyner yüklemesi, ihracat',
						'Teslimat'                     => "İstanbul'un tamamı ve Trakya",
						'Kapasite'                     => 'Tüm palet tipleri için yıllık 50.400 adet ([TOBB kapasite raporu](/belgelerimiz/#kapasite-raporu))',
					),
				),
				array( 'h3', 'Neden euro ölçü palet?' ),
				array(
					'ul',
					array(
						'Standart ölçü sayesinde tır, konteyner ve depoda yer verimli kullanılır.',
						'Dört yönden giriş, yükleme ve boşaltmayı hızlandırır.',
						'Takozlu sağlam yapı ağır ve tekrar eden kullanıma dayanır.',
						'İhracat yükü için aynı palet ISPM-15 ısıl işlemli ve HT damgalı üretilir.',
					),
				),
				array( 'h3', 'Kimler için?' ),
				array( 'p', 'Fabrikalar, depolar, ihracatçılar ve lojistik firmaları için üretiyoruz. İhracat yükü için teklif isterken bunu belirtmeniz yeterli: paleti fırınımızda ısıl işleme sokup damgalı teslim ederiz. 800x1200 mm dışında bir ölçü gerekiyorsa [özel ölçü ahşap palet](/kategoriler/ambalaj/ahsap-palet/) sayfamıza bakın.' ),
				array( 'h3', 'Teslimat' ),
				array( 'p', "Euro ölçü paleti Avrupa yakasındaki bir depoya da, Anadolu yakasındaki bir fabrikaya da kendi aracımızla getiriyoruz; Trakya'da Edirne, Kırklareli ve Tekirdağ'a da teslim ediyoruz. Aynı gün teslimat imkânı için adet ve teslim adresinizi iletin." ),
				array( 'cta', 'Ambalaj hattı', '0532 374 98 32', 'Adet, ölçü ve teslim adresini gönderin; size özel teklif hazırlayalım.' ),
				array( 'h3', 'İlgili sayfalar' ),
				array(
					'ul',
					array(
						'[Özel ölçü ahşap palet](/kategoriler/ambalaj/ahsap-palet/)',
						'[Ahşap sandık ve ihracat kasası](/kategoriler/ambalaj/ahsap-sandik/)',
						'[Ahşap kafes](/kategoriler/ambalaj/ahsap-kafes/)',
						'[ISPM-15 ve HT belgelerimiz](/belgelerimiz/)',
						'[ISPM-15 nedir, damga nasıl okunur?](/ispm-15-nedir-damga-nasil-okunur/)',
					),
				),
			),
			// ISPM-15 kategorisinin, euro palet sorularinda zaten cevabi olan sorulari.
			'skip_merged_faq' => array(
				'ISPM-15 palet fiyatı nasıl belirlenir?',
				'Özel ölçüde ISPM-15 palet üretiyor musunuz?',
				'Karekod uygulaması ne zaman başlıyor?',
			),
		),
		// Kereste grup sayfasi (/kategoriler/kereste/). Dalga B, 1. parti.
		'grp-kereste'   => array(
			'heading'         => 'Çatalca Kereste Satışı',
			'lead'            => "KOÇİST, Çatalca Kestanelik'teki kendi tesisinde kereste satar: inşaatlık ve çatılık kereste, kavak kereste, ahşap kalas, çıta, lambri ve takozun yanında OSB, kontrplak ve plywood levha da bulunur. Keresteyi istediğiniz en, boy ve kalınlıkta keseriz. İstanbul'un tamamına ve Trakya'ya kendi araçlarımızla teslim ediyoruz; 1975'ten bu yana ahşap işindeyiz.",
			'seo_title'       => "Çatalca Kereste Satışı: İstanbul ve Trakya'ya Teslim | KOÇİST",
			'seo_description' => "Çatalca'da kereste satışı: inşaatlık ve çatılık kereste, kavak kereste, ahşap kalas, çıta, lambri ve levha. Ölçüye kesim, İstanbul ve Trakya'ya teslim.",
			'before'          => array(
				array( 'h2', 'Kereste ürün gruplarımız' ),
				array(
					'table',
					array( 'Ürün grubu', 'Örnek ürünler', 'Nerede kullanılır' ),
					array(
						array( '[İnşaatlık ve çatılık kereste](/kategoriler/kereste/insaatlik-catilik-kereste/)', "5x10 ve 10x10 inşaat ve çatı kerestesi, 15'lik kalıplık tahta, inşaatlık kalas, doğramalık ve mobilyalık kereste, ithal kereste", 'Çatı, beton kalıbı, iskele, şantiye işleri, doğrama' ),
						array( '[Kavak kereste](/kategoriler/kereste/kavak-kereste/)', "Kubbelik, 10'luk ve 15'lik tahta, 10x5 kavak kereste, 10x10 ve 15x15 kavak kalas, ölçüye özel kavak kalas", 'Kalıp ve iskele, ahşap ambalaj, palet, sandık, mobilya iskeleti' ),
						array( '[Ahşap kalas](/kategoriler/kereste/ahsap-kalas/)', 'Kuru, rendeli çam/ladin kalas', 'İnşaat, çatı, kalıp ve iskele; palet ve ağır ambalaj' ),
						array( '[Ahşap çıta](/kategoriler/kereste/ahsap-cita/)', '2x4 cm çam/ladin çıta', 'Çıtalama, kaplama altı çerçeve, ambalaj ve sandık takviyesi' ),
						array( '[Lambri ve döşeme](/kategoriler/kereste/ahsap-rabita/)', '1. sınıf, 2. sınıf, ekstra ve oval lambri, yalı baskı, süpürgelik, L köşe, rabıta, alın tahtası, ahşap deck', 'İç mekân duvar ve tavan kaplaması, zemin, bitiş parçaları' ),
						array( 'Levha: [OSB](/kategoriler/kereste/osb-plaka-levha/), [kontrplak](/kategoriler/kereste/kontrplak-levha/), [plywood](/kategoriler/kereste/plywood-levha/)', 'OSB levha, kontrplak, VTH, Setply, Perm Birch ve Cocha plywood', 'Kalıp, ambalaj ve sandık, mobilya, zemin ve duvar kaplaması' ),
						array( '[Ahşap takoz](/kategoriler/kereste/ahsap-takoz/)', '5x5 takoz, kanallı, üçgen ve palet takozu, semer, mil ve merdane takozu', 'Palet ve ambalaj yapımı, yük ve mil sabitleme' ),
						array( '[Maden direği](/kategoriler/kereste/maden-diregi-kereste/)', 'Maden direği', 'Maden ocağı tahkimatı' ),
					),
					'Kereste ürün grupları',
				),
			),
			'after'           => array(
				array( 'h2', "Neden KOÇİST'ten kereste?" ),
				array(
					'ul',
					array(
						'Yıllık 14.400 m³ kereste kapasitesi: TOBB onaylı kapasite raporu, No 77967, 30.10.2026 ([belgeyi görün](/belgelerimiz/#kapasite-raporu)).',
						"Tesis: Çatalca Kestanelik'teki kendi tesisimiz; 2.256 m² arazi, 720 m² kapalı alan.",
						"İstanbul'un tamamına ve Trakya'ya kendi araçlarımızla teslim; stoktaki ürünlerde aynı gün teslimat.",
						'En az 1 adet sipariş; adede göre iskonto.',
					),
				),
				array( 'cta', 'Kereste hattı', '0538 609 48 62', 'Kestanelik Mah. Eski Edirne Asfaltı Cad. No:2125/1, 34540 Çatalca / İstanbul. Ölçü ve adedi yazın, teklif gönderelim.' ),
				array( 'h2', 'Kereste rehberleri' ),
				array(
					'ul',
					array(
						'[Kereste Çeşitleri ve Kullanım Alanları: Hangisi Hangi İşe?](/kereste-cesitleri-ve-kullanim-alanlari/)',
						'[Kereste m³ Hesabı Nasıl Yapılır? Formül ve Örnekler](/kereste-m3-hesabi/)',
						'[Kereste fiyatını ne belirler?](/kereste-fiyatlari-2026/)',
						'[Kontrplak ve OSB Plaka Seçim Kılavuzu](/kontrplak-ve-osb-plaka-secim-kilavuzu/)',
						'[Tomruk: Ölçüler, Sınıflar ve Kalite Rehberi](/tomruk-fiyatlari-olculer-siniflar-ve-kalite/)',
					),
				),
			),
			// Grup sorularinin (panel, grp-kereste 'faq') sonuna eklenir: kocist_page_faq_rows.
			// Panele emprenye sorusu yazilirsa bu soru kaldirilmali (yalniz ayni soru metni ayiklanir).
			'faq'             => array(
				array(
					'question' => 'Emprenyeli kereste satıyor musunuz?',
					'answer'   => "Evet, emprenyeli kereste de satıyoruz. İhtiyacınız olan ölçüyü ve adedi bildirmek için kereste hattımızı (0538 609 48 62) arayın ya da WhatsApp'tan yazın; teklifinizi hazırlayalım.",
				),
			),
		),
		'kavak-kereste' => array(
			'seo_title' => 'Kavak Kereste ve Kavak Kalas – Çatalca | KOÇİST',
			'lead'      => "Kavak kereste düz damarlı ve ağırlığı düşük bir kerestedir; kalıp ve iskele, palet ve sandık gibi ahşap ambalaj işlerinde ve mobilya iskeletinde kullanılır. Çatalca'daki tesisimizde kubbelik, 10'luk ve 15'lik tahta, 10x5 kavak kereste ile 10x10 ve 15x15 kavak kalas satıyoruz. Listede olmayan ölçüyü özel olarak kesiyoruz.",
			'after'     => array(
				array( 'h2', 'Kavak kereste ebatları' ),
				array(
					'ul',
					array(
						'[Kavak kereste kubbelik](/urun/kavak-kereste-kubbelik/)',
						"[Kavak kereste 10'luk tahta](/urun/kavak-kereste-10luk-tahta/)",
						"[Kavak kerestesi 15'lik tahta](/urun/kavak-kerestesi-15lik-tahta/)",
						'[Kavak kereste 10x5](/urun/kavak-kereste-10x5/)',
						'[Kavak kereste 10x10 kalas](/urun/kavak-kereste-10x10-kalas/)',
						'[Kavak kereste kalas 15x15](/urun/kavak-kereste-kalas-15x15/)',
						'[Ölçüye özel kavak kalas](/urun/kavak-kalas-ozel-imalat/)',
					),
				),
				array( 'p', 'Yıllık 14.400 m³ kereste kapasitemiz [TOBB kapasite raporumuzda](/belgelerimiz/#kapasite-raporu) yazılıdır. Stoktaki ürünleri aynı gün teslim ediyoruz.' ),
				array( 'p', 'Kaç adet gerektiğini [Kereste m³ Hesabı](/kereste-m3-hesabi/) rehberimizle hesaplayabilirsiniz. Çam ve ladin kalas için [Ahşap Kalas](/kategoriler/kereste/ahsap-kalas/) sayfamıza bakın.' ),
				array( 'cta', 'Kereste hattı', '0538 609 48 62', 'Ölçüyü ve kaç adet istediğinizi yazın; size teklif gönderelim.' ),
			),
		),
		'ahsap-kalas'   => array(
			'seo_title' => 'Ahşap Kalas: Çam ve Ladin Kalas – Çatalca | KOÇİST',
			'lead'      => "Ahşap kalas, inşaat, çatı, kalıp ve iskele işlerinde taşıyıcı olarak kullanılan kalın ve uzun kesimli kerestedir. KOÇİST'te kuru ve rendeli çam/ladin kalasın yanında inşaatlık kalas ile 10x10 ve 15x15 kavak kalas da var. Ölçüye kesim yapıyor, kendi araçlarımızla İstanbul'a ve Trakya'ya getiriyoruz.",
			'after'     => array(
				array( 'h2', 'Diğer kalas ürünlerimiz' ),
				array(
					'ul',
					array(
						'[İnşaatlık Kalas (çam/ladin)](/urun/insaatlik-kalas/)',
						'[10x10 İnşaat ve Çatı Kerestesi](/urun/10x10-insaat-ve-cati-kerestesi/)',
						'[Kavak Kereste 10x10 Kalas](/urun/kavak-kereste-10x10-kalas/)',
						'[Kavak Kereste Kalas 15x15](/urun/kavak-kereste-kalas-15x15/)',
						'[Ölçüye Özel Kavak Kalas](/urun/kavak-kalas-ozel-imalat/)',
					),
				),
				array( 'p', 'Kalas sayısını [Kereste m³ Hesabı](/kereste-m3-hesabi/) ile çıkarabilirsiniz. Tüm ölçüler için [İnşaatlık ve Çatılık Kereste](/kategoriler/kereste/insaatlik-catilik-kereste/) ve [Kavak Kereste](/kategoriler/kereste/kavak-kereste/) sayfalarına bakın.' ),
				array( 'cta', 'Kereste hattı', '0538 609 48 62', 'Kalas ölçüsünü ve adedini yazın; teklifinizi hazırlayalım.' ),
			),
		),
		// Kamelya ve cardak: 'heading' ve 'seo_title' yok ("Fiyatları" karari bekliyor).
		'kamelyalar'    => array(
			'lead'   => "Kamelya, bahçede tek başına duran, üstü kapalı ahşap oturma yapısıdır; güneşten ve yağmurdan korur. KOÇİST kamelyalarını Çatalca Kestanelik'teki kendi atölyesinde, fırınlı malzemeden üretir. 2x2 m'den 6x4,5 m'ye kadar klasik, prestij ve master seri modeller var; listede olmayan ölçü de yapılır.",
			'before' => array(
				array(
					'ul',
					array(
						"Showroomda stok: standart modelleri Kestanelik'teki showroomumuzda görüp seçebilirsiniz; stoktaki ürünlerde aynı gün teslimat mümkündür.",
						"Teslim ve montaj: İstanbul'un tamamına ve Trakya'ya, köyler dahil, kendi araçlarımızla getirip kendi ekibimizle kuruyoruz.",
						'Ödeme: kredi kartına 4 taksit ya da havale/EFT.',
					),
				),
				array( 'cta', 'Kamelya hattı', '0549 648 19 19', 'Showroom: Kestanelik Mah. Eski Edirne Asfaltı Cad. No:2126, 34540 Çatalca / İstanbul' ),
			),
			'after'  => array(
				array( 'h2', 'Kamelya ölçüleri ve serileri' ),
				array( 'p', 'Tablodaki ölçüler ürün sayfalarımızdaki zemin ölçüsü ve çatı izdüşümüdür. Çatı ölçüsü “–” olan modeller için kamelya hattımızı arayın.' ),
				array(
					'table',
					array( 'Model', 'Seri', 'Zemin (cm)', 'Çatı (cm)' ),
					array(
						array( '[Klasik Seri Ahşap Kamelya – Küçük Boy](/urun/klasik-ahsap-kamelya-kucuk-boy/)', 'Klasik', '200 x 200', '–' ),
						array( '[Klasik Seri Ahşap Kamelya – Orta Boy](/urun/klasik-ahsap-kamelya-orta-boy/)', 'Klasik', '250 x 250', '300 x 300' ),
						array( '[Klasik Seri Ahşap Kamelya – Büyük Boy](/urun/klasik-ahsap-kamelya-buyuk-boy/)', 'Klasik', '300 x 300', '350 x 350' ),
						array( '[Kuşluklu Ahşap Kamelya – Büyük Boy](/urun/kusluklu-kamelya-buyuk-boy/)', 'Prestij', '300 x 300', '350 x 350' ),
						array( '[Kuşluklu Ahşap Kamelya – Mega Boy](/urun/kusluklu-kamelya-mega-boy/)', 'Prestij', '350 x 350', '400 x 400' ),
						array( '[Zemin Platformlu Ahşap Kamelya – Büyük Boy](/urun/zeminli-kamelya-buyuk-boy/)', 'Prestij', '300 x 300', '350 x 350' ),
						array( '[Zemin Platformlu Ahşap Kamelya (KAM-300BAZ)](/urun/zeminli-kamelya/)', 'Prestij', '300 x 300', '–' ),
						array( '[Salıncaklı, Zemin Platformlu Ahşap Kamelya](/urun/salincakli-zeminli-kamelya/)', 'Prestij', '300 x 200', '350 x 250' ),
						array( '[Altıgen Formlu Modern Ahşap Kamelya](/urun/altigen-modern-kamelya/)', 'Prestij', 'yaklaşık 300 çap (oturum alanı, zeminsiz)', '–' ),
						array( '[Yarı Kapalı, Zemin Platformlu Ahşap Kamelya](/urun/yari-kapali-zeminli-kamelya/)', 'Prestij', '600 x 450', '650 x 500' ),
						array( '[Kuşluklu, Zemin Platformlu Ahşap Kamelya – Orta Boy](/urun/kusluklu-zeminli-kamelya-orta-boy/)', 'Master', '250 x 250', '300 x 300' ),
						array( '[Kuşluklu, Zemin Platformlu Ahşap Kamelya – Büyük Boy](/urun/kusluklu-zeminli-kamelya-buyuk-boy/)', 'Master', '300 x 300', '350 x 350' ),
						array( '[Yükseltilmiş Zemin Platformlu, Kuşluklu Ahşap Kamelya](/urun/yukseltilmis-zemin-kusluklu-kamelya/)', 'Master', '300 x 300', '350 x 350' ),
						array( '[Kuşluklu, Zemin Platformlu Ahşap Kamelya – Mega Boy](/urun/kusluklu-zeminli-kamelya-mega-boy/)', 'Master', '350 x 300', '400 x 350' ),
						array( '[Zemin Platformlu, Kuşluklu Ahşap Kamelya (KAM-350BAZK)](/urun/kusluklu-zeminli-kamelya-350/)', 'Master', '350 x 300', '400 x 350' ),
						array( '[Çift Katlı, Seyir Köşklü Ahşap Kamelya](/urun/cift-katli-seyir-kosklu-kamelya/)', 'Master', '400 x 300', 'Üst kat çatısız' ),
						array( '[Ahşap Bahçe Kamelyası 2x2 m](/urun/ahsap-bahce-kamelyasi-2x2-m-cam-rengi-200x200-cm/)', 'Renk seçenekli', '200 x 200', '–' ),
						array( '[Ahşap Bahçe Kamelyası 2,5x2,5 m](/urun/ahsap-bahce-kamelyasi-250x250-cm-beyaz/)', 'Renk seçenekli', '250 x 250', '300 x 300' ),
						array( '[Ahşap Bahçe Kamelyası 3x3 m](/urun/ahsap-bahce-kamelyasi-3x3-m-cam-rengi-300x300-cm/)', 'Renk seçenekli', '300 x 300', '350 x 350' ),
					),
					'Kamelya ölçüleri ve serileri',
				),
				array( 'p', 'Listede olmayan bir ölçü gerekiyorsa özel ölçü kamelya üretiyoruz: ölçünüzü ve bahçenizin fotoğrafını gönderin.' ),
				array( 'h3', 'Kamelya mı, çardak mı?' ),
				array( 'p', 'Kamelyada yağmur geçirmeyen, kaplamalı bir çatı vardır; bahçede yağmurda da oturulabilen bir köşe olur. Çardakta ise amaç çoğunlukla gölgedir, yapı daha hafif ve çevresi açıktır. Hangisinin bahçenize uyduğunu [Kamelya ile Çardak Arasındaki Fark](/kamelya-cardak-farki/) rehberimizde anlattık; kamelya modellerimizi [En İyi Ahşap Kamelya Hangisi?](/en-iyi-ahsap-kamelya-hangisi/) yazımızda karşılaştırdık. Açık bir gölgelik arıyorsanız [ahşap çardak](/kategoriler/dekorasyon/cardaklar/) ve [pergola](/kategoriler/dekorasyon/ahsap-pergola/) sayfalarımıza bakın.' ),
			),
			'faq'    => array(
				array(
					'question' => 'Özel ölçü kamelya yaptırırken neyi bilmem gerekir?',
					'answer'   => 'Kamelyanın kurulacağı alanın ölçüsünü, zeminin beton, taş ya da toprak olduğunu ve kuşluklu ya da zemin platformlu model isteyip istemediğinizi iletin. Çatalca atölyemizde ölçünüze göre üretip kendi ekibimizle kuruyoruz. Kamelya ile çardak arasında kararsızsanız [Kamelya ile Çardak Arasındaki Fark](/kamelya-cardak-farki/) rehberimize bakabilirsiniz.',
				),
			),
		),
		'cardaklar'     => array(
			'before' => array(
				array( 'p', "Kuşluklu çardak, ana çatısının tepesine oturtulmuş ikinci ve daha küçük bir çatısı (kuşluğu) olan çardaktır. Kuşluk çardağa estetik bir görünüm verir; kışın çardağın çevresi kapatıldığında içerinin hava almasını da sağlar. Kuşluklu ve kuşluksuz çardaklarımızı Çatalca'daki kendi atölyemizde, fırınlı malzemeden üretiyoruz." ),
				array( 'cta', 'Kamelya hattı', '0549 648 19 19', 'Showroom: Kestanelik Mah. Eski Edirne Asfaltı Cad. No:2126, 34540 Çatalca / İstanbul' ),
			),
			'after'  => array(
				array( 'h2', 'Çardak ölçüleri' ),
				array(
					'table',
					array( 'Model', 'Zemin (cm)', 'Çatı (cm)' ),
					array(
						array( '[Kompakt Ahşap Çardak](/urun/kompakt-ahsap-cardak/)', '200 x 200', '250 x 250' ),
						array( '[Orta Boy Ahşap Çardak](/urun/orta-boy-ahsap-cardak/)', '250 x 250', '300 x 300' ),
						array( '[Büyük Boy Ahşap Çardak](/urun/buyuk-boy-ahsap-cardak/)', '300 x 300', '350 x 350' ),
						array( '[Zemin Platformlu Ahşap Çardak](/urun/zemin-platformlu-ahsap-cardak/)', '350 x 300 (iç ölçü)', '400 x 350' ),
						array( '[Kuşluklu, Çift Girişli Ahşap Çardak](/urun/kusluklu-cift-girisli-ahsap-cardak/)', '400 x 400', '450 x 450' ),
						array( '[Ahşap Çardak 2x2 m](/urun/ahsap-cardak-2x2-m-cam-rengi-200x200-cm-bahce-cardagi/)', '200 x 200', '–' ),
					),
					'Çardak ölçüleri',
				),
				array( 'h3', 'Çardak ile kamelyanın farkı' ),
				array( 'p', 'Çardağı çoğu kişi bahçede gölgelik olarak kurar: dikmeleri ve çatısı vardır ama yanları açıktır, hava rahat dolaşır. Yağmurda da oturmak istiyorsanız kaplamalı çatısı olan bir kamelya daha uygun olur. Farkları [Kamelya ile Çardak Arasındaki Fark](/kamelya-cardak-farki/) rehberimizde tablo halinde anlattık; kapalı çatılı modeller için [ahşap kamelya](/kategoriler/dekorasyon/kamelyalar/) sayfamıza bakın.' ),
				array( 'p', 'Ölçü, çatı tipi ve ruhsat konusunu [Ahşap Çardak Seçim Rehberi](/ahsap-cardak-modelleri-ve-fiyatlari/) yazımızda ayrıntılı ele aldık.' ),
			),
			'faq'    => array(
				array(
					'question' => 'Çardak teklifi için hangi bilgileri göndermeliyim?',
					'answer'   => 'Çardağın kurulacağı yerin enini ve boyunu, zeminin beton mu toprak mı olduğunu ve altına ne koyacağınızı (masa, oturma takımı) yazın. Ölçüyü bu bilgiye göre birlikte seçiyoruz. Bir de fotoğraf eklerseniz kurulum yerini önceden görmüş oluruz.',
				),
			),
		),
		'ahsap-pergola' => array(
			'seo_title'       => 'Ahşap Pergola: Teras ve Bahçe Pergolası | KOÇİST',
			'seo_description' => 'Teras ve bahçe için ölçüye göre ahşap pergola ve giriş kapısı pergolası. Çatalca atölyemizde üretim, kendi ekibimizle montaj. Teklif alın.',
			'before'          => array(
				array( 'p', "Pergola, dikmeler ve üstteki kirişlerden oluşan açık bir ahşap yapıdır. Terasa gölge vermek, bahçe girişini belirginleştirmek ya da sarmaşık ve çiçeklere bir iskelet kurmak için yapılır. KOÇİST'te pergolayı alanınızın ölçüsüne göre, Çatalca'daki atölyemizde üretiyoruz. Bu sayfada iki tür pergola göreceksiniz: bahçe girişleri için giriş kapısı pergolaları ve evin terasına yapılan teras pergolaları." ),
			),
			'after'           => array(
				array( 'h2', 'Teras ve bahçe pergolası' ),
				array( 'p', 'Evin önündeki terası yazın gölgede, yağmurda kuru kullanmak istiyorsanız üstü kapalı bir teras pergolası yapılabilir. Teras pergolası bahçeye tek başına konan bir kamelya ya da çardaktan farklı olarak, evin kullanım alanını dışarıya doğru uzatır.' ),
				array( 'p', 'Teras pergolasında ölçü, terasın kendisinden gelir. Bu yüzden hazır model yerine yerinde ölçü alıp ona göre üretim yapıyoruz. Zemin, korkuluk ve üst örtü gibi parçalar ihtiyaca göre birlikte planlanır.' ),
				array( 'h3', 'Örnek iş: 7 x 2,5 m üstü kapalı teras pergolası' ),
				array( 'p', 'Hizmet bölgelerimize, istenilen ölçülerde özel imalat yapıyoruz; bu teras pergolası da müşterimizin ölçüsüne göre üretildi.' ),
				array( 'p', 'Bu işte bir evin terasına 7 metre uzunluğunda, 2,5 metre derinliğinde ahşap bir pergola yaptık. Yapının:' ),
				array(
					'ul',
					array(
						'üstü kapalı bir çatısı var; teras güneşte gölgede, yağmurda kuru kalıyor,',
						'altında ahşap deck zemin var,',
						'kenarlarında çapraz (X) desenli ahşap korkuluklar var.',
					),
				),
				array( 'p', 'Uzun ve dar bir alan olduğu için pergola terasın boyunca uzanıyor; böylece terasın tamamı tek bir yapının altında toplanıyor.' ),
				// Ornek isin fotografi: kare secimi Raşit'te (yansima/yuz gorunmeyen kare).
				// Secilince buraya gorsel blogu eklenir; simdilik gorsel basilmaz.
				array( 'p', "Kendi terasınız için benzer bir iş düşünüyorsanız ölçünüzü ve birkaç fotoğrafınızı WhatsApp'tan gönderin; yerinde ölçü ve teklif için sizinle görüşelim." ),
				array( 'h3', "Neden KOÇİST?" ),
				array(
					'ul',
					array(
						"1975'ten bu yana, dört nesil, 50 yılı aşkın ahşap tecrübesi.",
						'Üretim kendi Çatalca atölyemizde.',
						'Montajı kendi ekibimiz yapıyor.',
						"İstanbul'un tamamına ve Trakya'ya teslimat; tüm köylere kendi araçlarımızla.",
						'Kendi üretimimiz olduğu için ekonomik fiyat.',
						'Pergola dikmesi gibi bağlantı malzemeleri için: [Pergola Ayakları](/kategoriler/hirdavat/pergola-ayaklari/).',
					),
				),
				array( 'cta', 'Kamelya hattı', '0549 648 19 19', 'Showroom: Kestanelik Mah. Eski Edirne Asfaltı Cad. No:2126, 34540 Çatalca / İstanbul' ),
				array( 'h3', 'İlgili sayfalar' ),
				array(
					'ul',
					array(
						'[Ahşap Kamelya Modelleri](/kategoriler/dekorasyon/kamelyalar/)',
						'[Ahşap Çardak Modelleri](/kategoriler/dekorasyon/cardaklar/)',
						'[Kamelya ile Çardak Arasındaki Fark](/kamelya-cardak-farki/)',
						'[Pergola Ayakları](/kategoriler/hirdavat/pergola-ayaklari/)',
					),
				),
			),
			'faq'             => array(
				array(
					'question' => 'Pergola ile kamelya arasındaki fark nedir?',
					'answer'   => 'Kamelya bahçede tek başına duran, üstü kaplamalı bir oturma yapısıdır. Pergola ise dikme ve kirişlerden oluşan açık bir yapıdır; çoğu zaman bir terasa ya da girişe yapılır. Ayrıntılı karşılaştırma için [Kamelya ile Çardak Arasındaki Fark](/kamelya-cardak-farki/) rehberimize bakabilirsiniz.',
				),
				array(
					'question' => 'Pergolanın üstü kapatılabilir mi?',
					'answer'   => 'Evet. Teras pergolalarında üstü kapalı yapılabilir; böylece teras yağmurda da kullanılır. Örnek işimizdeki 7 x 2,5 m pergolanın üstü kapalıdır.',
				),
				array(
					'question' => 'Pergolayla birlikte deck zemin ve korkuluk yapıyor musunuz?',
					'answer'   => 'Evet. Örnek işimizde pergolanın altına ahşap deck zemin ve kenarlarına çapraz desenli ahşap korkuluk yaptık. Teras için hangi parçalara ihtiyaç olduğunu ölçü alırken birlikte belirliyoruz.',
				),
			),
		),
	);
}

/**
 * Kategorinin eki (yoksa null). Grup sayfasinin eki 'grp-<grup>' anahtariyla
 * okunur (category-page.php, kocist_catalog_seo_custom); grup eki yoksa null
 * doner ve grup sayfasi eskisi gibi cizilir.
 */
function kocist_page_extra( string $sub, string $key ) {
	return '' !== $sub ? ( kocist_page_extras()[ $sub ][ $key ] ?? null ) : null;
}

/**
 * Urun listesinin ustune ('before') ya da altina ('after') kategorinin metin
 * bolumlerini basar. Blok bicimi:
 *   array( 'h2' | 'h3' | 'p', metin )      metinde [yazi](/adres/) baglanti olabilir
 *   array( 'ul', array( madde, ... ) )
 *   array( 'dl', array( etiket => deger ) )
 *   array( 'cta', hat adi, telefon, not )  "Teklif alın" satiri (tel: ve WhatsApp)
 *   array( 'table', başlıklar, satırlar, 'tablo adı' )
 *                                          coklu sutunlu tablo (.k-ptable, product.css):
 *                                          ilk hucre satir basligi (th scope="row"),
 *                                          hucrelerde [yazi](/adres/) baglanti olabilir
 *
 * $sub: kategori slug'i ya da grup sayfasi icin 'grp-<grup>'.
 */
function kocist_extra_blocks( string $sub, string $where ): void {
	$blocks = (array) kocist_page_extra( $sub, $where );

	if ( ! $blocks ) {
		return;
	}

	$text = static fn( string $value ): string => kocist_inline_html( kocist_no_epal_on( $sub, $value ) );
	?>
	<div class="k-extra k-extra--<?php echo esc_attr( $where ); ?>">
		<?php foreach ( $blocks as $block ) : ?>
			<?php
			switch ( $block[0] ) {
				case 'h2':
				case 'h3':
					printf( '<%1$s class="k-extra__%1$s">%2$s</%1$s>', esc_attr( $block[0] ), $text( (string) $block[1] ) ); // phpcs:ignore WordPress.Security.EscapingOutput -- kocist_inline_html kacirir.
					break;

				case 'p':
					echo '<p>' . $text( (string) $block[1] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapingOutput
					break;

				case 'ul':
					echo '<ul>';
					foreach ( (array) $block[1] as $item ) {
						echo '<li>' . $text( (string) $item ) . '</li>'; // phpcs:ignore WordPress.Security.EscapingOutput
					}
					echo '</ul>';
					break;

				case 'dl':
					echo '<dl class="k-extra__specs">';
					foreach ( (array) $block[1] as $label => $value ) {
						echo '<div><dt>' . esc_html( (string) $label ) . '</dt><dd>' . $text( (string) $value ) . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapingOutput
					}
					echo '</dl>';
					break;

				case 'table':
					$heads = array_values( (array) $block[1] );
					echo '<div class="k-ptable"><div class="k-ptable__scroll" role="region" tabindex="0" aria-label="' . esc_attr( (string) ( $block[3] ?? 'Tablo' ) ) . '"><table class="k-ptable__table" style="--k-cols:' . (int) max( 1, count( $heads ) ) . '"><thead><tr>';
					foreach ( $heads as $head ) {
						echo '<th scope="col">' . esc_html( (string) $head ) . '</th>';
					}
					echo '</tr></thead><tbody>';
					foreach ( (array) $block[2] as $row ) {
						echo '<tr>';
						foreach ( array_values( (array) $row ) as $index => $cell ) {
							echo 0 === $index ? '<th scope="row">' . $text( (string) $cell ) . '</th>' : '<td>' . $text( (string) $cell ) . '</td>'; // phpcs:ignore WordPress.Security.EscapingOutput -- kocist_inline_html kacirir.
						}
						echo '</tr>';
					}
					echo '</tbody></table></div></div>';
					break;

				case 'cta':
					$digits = preg_replace( '/\D+/', '', (string) $block[2] );
					$intl   = '90' . ltrim( (string) $digits, '0' );
					?>
					<p class="k-extra__cta">
						<strong>Teklif alın:</strong>
						<?php echo esc_html( (string) $block[1] ); ?>
						<a href="<?php echo esc_url( 'tel:+' . $intl ); ?>"><?php echo esc_html( (string) $block[2] ); ?></a>
						· <a href="<?php echo esc_url( 'https://wa.me/' . $intl ); ?>">WhatsApp'tan yazın</a>
						<?php if ( ! empty( $block[3] ) ) : ?>
							<span class="k-extra__note"><?php echo esc_html( (string) $block[3] ); ?></span>
						<?php endif; ?>
					</p>
					<?php
					break;
			}
			?>
		<?php endforeach; ?>
	</div>
	<?php
}
