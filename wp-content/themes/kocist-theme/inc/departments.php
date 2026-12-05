<?php
/**
 * Koçist bolumleri: uc ayri Google Isletme Profili (Ambalaj, Kamelya ve
 * Dekorasyon, Kereste) icin ayri yerel isletme kayitlari (LocalBusiness).
 *
 * Ana firma dugumu (#organization) sitenin tamamini temsil eder; her bolum
 * kendi adi, adresi (2125, 2126, 2125/1), telefonu, konumu ve harita
 * baglantisiyla ayri bir dugumdur. Google Haritalar profili ile site arasindaki
 * ad-adres-telefon eslesmesi bu kayitlarla kurulur.
 *
 * Nerede basilir:
 * - Ana sayfa ve Iletisim: uc bolumun tamami.
 * - Grup ve alt kategori sayfasi (/kategoriler/ambalaj/, /kategoriler/
 *   kereste/ahsap-kalas/ vb.): yalniz o bolum; sayfanin "about" alani
 *   bolume baglanir.
 * - Bolumun urun sayfasi (/urun/...): yalniz o bolum; teklifle satilan
 *   urunun (Service) saglayicisi bolumdur.
 * - Her sayfada ana firma dugumu (yalnizca Organization) "department" ile
 *   bolumlere baglanir (ad, web adresi, adres ve telefonlu kisa kayit, ayni @id).
 *
 * Bolum sayfalarinda (grup, alt kategori ve bolumun urunleri) ust serit ve
 * sayfa altindaki telefonlar ile WhatsApp bolumun kendi hattidir
 * (kocist_contact_phones, kocist_department_wa_url).
 *
 * Bilgiler Google Isletme Profili'ndeki degerlerle birebir ayni tutulur.
 * Profilde ad, adres, telefon ya da saat degisirse burasi da guncellenir.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bolum verileri. Anahtar, grup sayfasinin adresindeki addir.
 */
function kocist_departments(): array {
	// Saatler tek kaynaktan (functions.php KOCIST_OPENING_HOURS; Google profilleriyle ayni).
	$hours = KOCIST_OPENING_HOURS;

	$address = static fn( string $no ): array => array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'Kestanelik Mah. Eski Edirne Asfaltı Cad. No:' . $no,
		'addressLocality' => 'Çatalca',
		'addressRegion'   => 'İstanbul',
		'postalCode'      => '34540',
		'addressCountry'  => 'TR',
	);

	return array(
		'ambalaj'    => array(
			'name'    => 'KOÇİST Ahşap Ambalaj Ürünleri ve Sandık İmalatı Atölyesi',
			'desc'    => "Çatalca'da ahşap palet, euro ölçü palet, ısıl işlemli ve HT damgalı (TR-1080-HT) palet, ihracat sandığı ve ahşap kafes üretimi.",
			// Google Isletme Profili'ndeki web sitesi alani ile ayni.
			'url'     => '/kategoriler/ambalaj/',
			'phone'   => '+90 532 374 98 32',
			// 0212 648 10 90 kullanilmiyor (Raşit, 03.12.2026): ek hat yok.
			'phone2'  => '',
			'address' => $address( '2125' ),
			'lat'     => 41.23092,
			'lng'     => 28.5007532,
			'cid'     => '4680170301266184913',
			'same_as' => array( 'https://www.instagram.com/kocistambalaj/' ),
			'hours'   => $hours,
		),
		'dekorasyon' => array(
			'name'    => 'KOÇİST Kamelya ve Ahşap Dekorasyon',
			'desc'    => 'Çatalca atölyesinde ahşap kamelya, çardak, pergola, piknik masası ve bahçe mobilyası imalatı ve montajı.',
			// Kamelya profilinin web sitesi /kamelyalar/'a cekilirse burasi da degisir.
			'url'     => '/kategoriler/dekorasyon/',
			'phone'   => '+90 549 648 19 19',
			'phone2'  => '+90 212 648 19 19',
			'address' => $address( '2126' ),
			'lat'     => 41.2312164,
			'lng'     => 28.5016346,
			'cid'     => '14543972436204818189',
			'same_as' => array( 'https://www.instagram.com/kocistdekorasyon/', 'https://tr.pinterest.com/kocistorman/', 'https://www.youtube.com/@KocistOrman' ),
			'hours'   => $hours,
		),
		'kereste'    => array(
			'name'    => 'KOÇİST Kereste, Orman Ürünleri ve İnşaat Malzemeleri',
			'desc'    => "Çatalca'da inşaatlık ve çatılık kereste, kavak kereste, kalas, çıta, lambri ve levha satışı; ölçüye kesim.",
			'url'     => '/kategoriler/kereste/',
			'phone'   => '+90 538 609 48 62',
			'phone2'  => '',
			'address' => $address( '2125/1' ),
			'lat'     => 41.2309908,
			'lng'     => 28.5009723,
			'cid'     => '3806919997949963228',
			'same_as' => array( 'https://www.instagram.com/kocistkereste/' ),
			'hours'   => $hours,
		),
	);
}

/* ------------------------------------------------------------------ */
/* Sayfanin bolumu ve bolumun hatlari                                   */
/* ------------------------------------------------------------------ */

/**
 * Bu sayfanin bolumu: /kategoriler/<bolum>/... ya da bolumun urun sayfasi
 * (/urun/...). Bolume ait degilse (ana sayfa, kurumsal, hirdavat...) bos.
 */
function kocist_current_department(): string {
	static $key = null;

	if ( null !== $key ) {
		return $key;
	}

	// Sorgu cozulmeden bolum bilinemez; sonuc da saklanmaz.
	if ( ! did_action( 'wp' ) ) {
		return '';
	}

	$group = '';

	if ( get_query_var( 'kocist_catalog' ) ) {
		$group = sanitize_title( (string) get_query_var( 'kocist_group' ) );
	} elseif ( '' !== (string) get_query_var( 'nwcs_product' ) && function_exists( 'nwcs_site_product_by_slug' ) ) {
		// Havuz urununde grup alani yok; grubu urunun kategori agacindaki yeri verir
		// (kocist_catalog_products ile ayni kaynak).
		$product = nwcs_site_product_by_slug( sanitize_title( (string) get_query_var( 'nwcs_product' ) ) );

		if ( is_array( $product ) && function_exists( 'nwcs_product_place' ) ) {
			$place = nwcs_product_place( $product, get_current_blog_id() );
			$group = (string) ( $place['parent'] ?? '' );
		}
	}

	// Pelet grubu Kereste bolumunun urunu (Google'da Kereste profilinde satiliyor,
	// telefon 0538 609 48 62): ust serit, WhatsApp ve sema Kereste bolumu.
	if ( function_exists( 'kocist_pelet_group_department' ) ) {
		$group = kocist_pelet_group_department( $group );
	}

	$key = isset( kocist_departments()[ $group ] ) ? $group : '';

	return $key;
}

/**
 * +90 532 374 98 32 -> 0532 374 98 32
 */
function kocist_phone_local( string $intl ): string {
	return (string) preg_replace( '/^\+90\s*/', '0', trim( $intl ) );
}

/**
 * Ust serit ve sayfa altindaki telefonlar.
 *
 * Bolum sayfasinda bolumun kendi hatlari: Google Isletme Profili'ndeki
 * birincil ve ek numara, ayni sirayla. Haritadan urun sayfasina gelen kisi
 * profilde gordugu numarayi gorur. Diger sayfalarda paneldeki genel hatlar.
 *
 * @param string $component Panel bileseni: 'topbar' ya da 'footer'.
 * @return array<int, array{label:string, url:string, field:string}> field: onizlemede
 *         tiklaninca acilan panel alani; bolum hattinda bos (numara bu dosyada).
 */
function kocist_contact_phones( string $component ): array {
	$lines = array();
	$key   = kocist_current_department();

	if ( '' !== $key ) {
		$dept = kocist_departments()[ $key ];

		foreach ( array( (string) $dept['phone'], (string) ( $dept['phone2'] ?? '' ) ) as $intl ) {
			if ( '' !== $intl ) {
				$lines[] = array(
					'label' => kocist_phone_local( $intl ),
					'url'   => 'tel:' . preg_replace( '/[^\d+]/', '', $intl ),
					'field' => '',
				);
			}
		}

		return $lines;
	}

	foreach ( array( 'phone', 'mobile' ) as $name ) {
		$label = trim( (string) nwcs_field( 'global', $component, $name . '_label' ) );

		if ( '' !== $label ) {
			$lines[] = array(
				'label' => $label,
				'url'   => kocist_link( nwcs_field( 'global', $component, $name . '_url' ) ),
				'field' => $name . '_label',
			);
		}
	}

	return $lines;
}

/**
 * Bolum sayfasinda WhatsApp baglantisi bolumun birincil hattina gider
 * (uc profilde de WhatsApp birincil numaradir). Diger baglantilar aynen doner.
 */
function kocist_department_wa_url( string $url ): string {
	$key = kocist_current_department();

	if ( '' === $key || ! function_exists( 'kocist_is_whatsapp_url' ) || ! kocist_is_whatsapp_url( $url ) ) {
		return $url;
	}

	return 'https://wa.me/' . preg_replace( '/\D/', '', (string) kocist_departments()[ $key ]['phone'] );
}

/**
 * Bolumun site ici adresi (Google Isletme Profili'ndeki web sitesi alani);
 * 'url' yazilmamissa grup sayfasi.
 */
function kocist_department_url( string $key, array $dept ): string {
	return home_url( (string) ( $dept['url'] ?? '/kategoriler/' . $key . '/' ) );
}

/**
 * Bir bolumun schema.org dugumu.
 */
function kocist_department_node( string $key, array $dept, string $org_id, string $image ): array {
	$home = home_url( '/' );
	$map  = 'https://www.google.com/maps?cid=' . $dept['cid'];

	$node = array(
		'@type'                     => 'LocalBusiness',
		'@id'                       => $home . '#isletme-' . $key,
		'name'                      => $dept['name'],
		'description'               => $dept['desc'],
		'url'                       => kocist_department_url( $key, $dept ),
		'telephone'                 => $dept['phone'],
		'address'                   => $dept['address'],
		'geo'                       => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => $dept['lat'],
			'longitude' => $dept['lng'],
		),
		'hasMap'                    => $map,
		'sameAs'                    => array_values( array_merge( array( $map ), $dept['same_as'] ) ),
		'openingHoursSpecification' => array_map(
			static fn( array $row ): array => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $row[0],
				'opens'     => $row[1],
				'closes'    => $row[2],
			),
			$dept['hours']
		),
		// Teslimat bolgesi: Istanbul'un tamami ve Trakya (functions.php kocist_area_served).
		'areaServed'                => kocist_area_served(),
		'parentOrganization'        => array( '@id' => $org_id ),
	);

	if ( '' !== $dept['phone2'] ) {
		$node['contactPoint'] = array(
			array(
				'@type'             => 'ContactPoint',
				'telephone'         => $dept['phone2'],
				'contactType'       => 'customer service',
				'availableLanguage' => 'Turkish',
			),
		);
	}

	if ( '' !== $image ) {
		$node['image'] = $image;
	}

	return $node;
}

add_filter( 'nwcs_seo_graph', 'kocist_seo_departments', 20, 2 );
function kocist_seo_departments( array $graph, array $context = array() ): array {
	$home   = home_url( '/' );
	$org_id = $home . '#organization';
	$depts  = kocist_departments();
	$path   = trim( (string) wp_parse_url( (string) ( $context['url'] ?? '' ), PHP_URL_PATH ), '/' );
	$image  = '';
	$org_i  = null;

	foreach ( $graph as $index => $node ) {
		if ( ( $node['@id'] ?? '' ) === $org_id ) {
			$org_i = $index;
			$image = is_string( $node['image'] ?? null ) ? $node['image'] : '';
			break;
		}
	}

	if ( null === $org_i ) {
		return $graph;
	}

	/*
	 * Ana firma yalnizca kurulustur (Organization): Google Haritalar kayitlari
	 * bolumlerdir. Ayni 2125/1 adresinde ikinci bir yerel isletme, konum,
	 * calisma saati ve Kamelya hatti (contactPoint) ana firmada durmaz.
	 * Telefon (genel hat 0212 648 19 19) ve sirket adresi kalir. Eklentideki
	 * ortak kural (seo.php $is_local) diger sitelerde aynen calisir.
	 */
	$graph[ $org_i ]['@type'] = 'Organization';
	unset(
		$graph[ $org_i ]['openingHours'],
		$graph[ $org_i ]['openingHoursSpecification'],
		$graph[ $org_i ]['geo'],
		$graph[ $org_i ]['contactPoint']
	);

	// Sirket 2010 tarihli; aile isi 1975'ten bu yana. Yapay zeka cevaplari
	// "2010'da kuruldu" demesin diye aciklamada yazar.
	$family = "1975'ten bu yana süren bir aile işi.";
	$desc   = trim( (string) ( $graph[ $org_i ]['description'] ?? '' ) );

	if ( ! str_contains( $desc, '1975' ) ) {
		// Sondaki noktalama korunur ("vb." kisaltmasi, "!" ya da "…").
		$graph[ $org_i ]['description'] = '' !== $desc
			? $desc . ( preg_match( '/[.!?…]$/u', $desc ) ? ' ' : '. ' ) . $family
			: "Çatalca Kestanelik'te ahşap palet, sandık ve kafes üretimi, kereste satışı ile kamelya ve çardak imalatı; " . $family;
	}

	// Ana firma her sayfada bolumlerine baglanir. Tam dugumun basilmadigi
	// sayfada da kayit eksiksiz olsun (yerel isletmede adres zorunlu): ad,
	// web adresi, adres ve telefon; degerler tam dugumle ayni, ayni @id.
	$graph[ $org_i ]['department'] = array_map(
		static fn( string $key ): array => array(
			'@type'     => 'LocalBusiness',
			'@id'       => $home . '#isletme-' . $key,
			'name'      => $depts[ $key ]['name'],
			'url'       => kocist_department_url( $key, $depts[ $key ] ),
			'telephone' => $depts[ $key ]['phone'],
			'address'   => $depts[ $key ]['address'],
		),
		array_keys( $depts )
	);

	// Hangi bolumler tam dugum olarak basilir.
	$print = array();

	if ( '' === $path || 'iletisim' === $path ) {
		$print = array_keys( $depts );
	} elseif ( preg_match( '#^kategoriler/(ambalaj|dekorasyon|kereste)(/[^/]+)?$#', $path, $m ) ) {
		$print = array( $m[1] );
	} elseif ( str_starts_with( $path, 'urun/' ) && '' !== kocist_current_department() ) {
		// Bolumun urun sayfasi: haritadan gelen kisi ve sema ayni bolumu gorur.
		$print = array( kocist_current_department() );
	}

	foreach ( $print as $key ) {
		$graph[] = kocist_department_node( $key, $depts[ $key ], $org_id, $image );
	}

	// Grup ve kategori sayfasi kendi bolumunu anlatir (urun sayfasinda 'about' degismez).
	if ( 1 === count( $print ) && str_starts_with( $path, 'kategoriler/' ) ) {
		foreach ( $graph as $index => $node ) {
			if ( ( $node['@id'] ?? '' ) === (string) ( $context['url'] ?? '' ) . '#webpage' ) {
				$graph[ $index ]['about'] = array( '@id' => $home . '#isletme-' . $print[0] );
			}
		}
	}

	// Teklifle satilan urunun (Service) saglayicisi kendi bolumu.
	if ( 1 === count( $print ) && str_starts_with( $path, 'urun/' ) ) {
		foreach ( $graph as $index => $node ) {
			if ( 'Service' === ( $node['@type'] ?? '' ) ) {
				$graph[ $index ]['provider'] = array( '@id' => $home . '#isletme-' . $print[0] );
			}
		}
	}

	return $graph;
}
