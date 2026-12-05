<?php
/**
 * Pelet sobasi ve pelet urunleri (Raşit onayi, 05.12.2026).
 *
 * Havuzdaki "pelet-sobasi-ve-pelet" kategorisi bir urun grubuna bagli degil;
 * urunlerin ust sayfasi WordPress'teki pelet sayfasidir
 * (/pelet-sobasi-pelet-yakiti/). Bu dosya:
 *
 * 1. Konum yolu (sayfada ve BreadcrumbList): Ana Sayfa > Pelet Sobası ve
 *    Pelet Yakıtı > urun ("Kategoriler" yerine).
 * 2. Fiyati olmayan urunde neden metni: kereste sablonundaki "ölçüye"
 *    cumlesi yerine pelete uygun teklif cumlesi.
 */

const KOCIST_PELET_CATEGORY = 'pelet-sobasi-ve-pelet';
const KOCIST_PELET_HUB_PATH = '/pelet-sobasi-pelet-yakiti/';

/**
 * Urun pelet kategorisinde mi.
 */
function kocist_is_pelet_product( array $product ): bool {
	return isset( ( (array) ( $product['categories'] ?? array() ) )[ KOCIST_PELET_CATEGORY ] );
}

/**
 * Havuz kimligiyle pelet urunu mu (sayfadaki konum yolu yalnizca kimligi bilir).
 */
function kocist_is_pelet_product_id( int $product_id ): bool {
	if ( $product_id <= 0 || ! function_exists( 'kocist_catalog_products' ) ) {
		return false;
	}

	foreach ( kocist_catalog_products() as $product ) {
		if ( (int) ( $product['id'] ?? 0 ) === $product_id ) {
			return kocist_is_pelet_product( $product );
		}
	}

	return false;
}

/**
 * Pelet sayfasinin konum yolu adimi.
 *
 * @return array{name:string, url:string}
 */
function kocist_pelet_hub_step(): array {
	return array(
		'name' => 'Pelet Sobası ve Pelet Yakıtı',
		'url'  => home_url( KOCIST_PELET_HUB_PATH ),
	);
}

/**
 * Pelet urununde fiyat yerine gorunen neden metni.
 */
function kocist_pelet_price_reason(): string {
	return 'Teklif için kaç adet istediğinizi ve teslimat adresini yazın; size yazılı teklif gönderelim. Telefon: 0538 609 48 62.';
}

/**
 * Pelet grubu Kereste bolumune baglanir (inc/departments.php). Diger gruplar aynen.
 */
function kocist_pelet_group_department( string $group ): string {
	return KOCIST_PELET_CATEGORY === $group ? 'kereste' : $group;
}

/**
 * Pelet rehber sayfasi (/pelet-sobasi-pelet-yakiti/) yapay zeka aramalari icin
 * llms.txt "Rehberler" listesine ve llms-full.txt tam metnine girer; sayfa
 * semasinda Article dugumu alir.
 */
add_filter( 'nwcs_seo_page_is_article', 'kocist_pelet_hub_is_article', 10, 2 );
function kocist_pelet_hub_is_article( $is_article, $page ) {
	if ( $page instanceof WP_Post && 'pelet-sobasi-pelet-yakiti' === $page->post_name ) {
		return true;
	}

	return $is_article;
}

/**
 * Pelet grup sayfasinda alt metnin altinda rehber bağlantısı: model ölçüleri,
 * set içeriği, teslimat ve sorular rehber sayfasında.
 */
function kocist_pelet_group_guide_link( string $group, string $sub = '' ): void {
	if ( KOCIST_PELET_CATEGORY !== $group || '' !== $sub ) {
		return;
	}

	printf(
		'<p class="k-pagehead__sub"><a href="%s" style="color:inherit;text-decoration:underline">%s</a></p>',
		esc_url( home_url( KOCIST_PELET_HUB_PATH ) ),
		esc_html( 'Model ölçüleri, set içeriği, teslimat ve sık sorulan sorular: Çatalca pelet sobası ve pelet yakıtı rehberi' )
	);
}
