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
 * Kategori basina ekler (anahtar kategori slug'i):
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
		'euro-palet'    => array(
			'heading'         => 'Euro Ölçü Palet ve ISPM-15 Isıl İşlemli Palet',
			'lead'            => "Euro ölçü palet 800x1200 mm ölçüsünde, dört yönden forklift ve transpalet girişli standart ahşap palettir. KOÇİST bu paletleri Çatalca'daki tesisinde sıfır keresteden üretir. İhracat yüklerinde palet kendi fırınımızda ısıl işlemden geçer ve ISPM-15 damgasıyla (TR-1080-HT) ihracata hazır teslim edilir. Euro ölçünün yanında her boyut ve kapasitede özel ölçü ısıl işlemli palet de üretiyoruz. İstanbul'un tamamına ve Trakya'ya kendi araçlarımızla teslim ediyoruz.",
			'seo_title'       => 'Euro Ölçü Palet ve ISPM-15 Isıl İşlemli Palet | KOÇİST',
			'seo_description' => "Euro ölçü palet 800x1200 mm ve ISPM-15 ısıl işlemli palet: Çatalca'da sıfır üretim, kendi fırınımızda TR-1080-HT damga. İstanbul ve Trakya'ya teslimat.",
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
						'Özel ölçü'                    => 'Her boyut ve kapasitede ısıl işlemli palet',
						'Kullanım'                     => 'Depolama, raf sistemi, tır ve konteyner yüklemesi, ihracat',
						'Teslimat'                     => "İstanbul'un tamamı ve Trakya",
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
 * Kategorinin eki (yoksa bos dizi).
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
