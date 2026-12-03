<?php
/**
 * kereste-base: kuzen kereste sitelerinin (ithalkeresteci, kavakkeresteci)
 * ortak ana temasi.
 *
 * Sablonlar, bolumler ve teklif formu burada; cocuk temalar
 * yalnizca renk (style.css) ve icerik manifestini (content-manifest.php)
 * tasir. Gorunen metinler Network Content Studio veri katmanindan okunur;
 * eklenti kapaliysa sayfa fatal vermesin diye yedek fonksiyonlar var.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'nwcs_field' ) ) {
	// Eklenti kapaliyken sayfa bos kalmasin: manifestteki varsayilan metin.
	function nwcs_field( $page, $component, $field, $fallback = null ) {
		if ( null !== $fallback ) {
			return $fallback;
		}
		$default = kr_manifest()['pages'][ $page ]['components'][ $component ]['fields'][ $field ]['default'] ?? '';
		return null === $default ? '' : $default;
	}
	function nwcs_rows( $page, $component, $field ) {
		$rows = nwcs_field( $page, $component, $field );
		return is_array( $rows ) ? array_values( $rows ) : array();
	}
	function nwcs_image( $page, $component, $field, $size = 'large' ) {
		return array( 'id' => 0, 'url' => '', 'alt' => '' );
	}
	function nwcs_image_by_id( $id, $size = 'large' ) {
		return array( 'id' => 0, 'url' => '', 'alt' => '' );
	}
	function nwcs_the_icon( $key, $class = '', $size = 24 ) {}
	function nwcs_edit_attr( $page, $component, $field = '', $row = null, $sub = '' ) {}
	function nwcs_section_order( $page = 'home' ) {
		$sections = kr_manifest()['pages'][ $page ]['sortable_sections'] ?? null;
		return is_array( $sections ) ? $sections : array( 'products', 'cousin', 'faq', 'quote' );
	}
}

add_action( 'after_setup_theme', 'kr_setup' );
function kr_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'search-form' ) );
}

add_action( 'wp_enqueue_scripts', 'kr_assets' );
function kr_assets(): void {
	// Surum = tema surumu + dosya degisim zamani: dosya her derlendiginde adres
	// degisir, tarayici ve onbellek eski CSS/JS'i gostermez.
	$base  = wp_get_theme( get_template() )->get( 'Version' );
	$ver   = static fn( string $file ): string => $base . '.' . (int) @filemtime( get_template_directory() . '/' . $file );

	// Tek CSS dosyasi ana temadan: yerel Archivo + Tailwind, bu sirayla
	// (scripts/build-css.mjs uretir); iki keresteci sitesi de ayni dosyayi
	// kullanir. Yerelde kaynaklardan biri site.css'ten yeniyse (derleme
	// unutulduysa) kaynaklar eskisi gibi ayri yuklenir; canlida dosya tarihleri
	// yuklemeye gore degistigi icin kiyas yapilmaz.
	$built = (int) @filemtime( get_template_directory() . '/assets/site.css' );
	$fresh = $built > 0;

	if ( $fresh && 'local' === wp_get_environment_type() ) {
		foreach ( array( 'assets/fonts/archivo.css', 'assets/tailwind.css' ) as $source ) {
			if ( (int) @filemtime( get_template_directory() . '/' . $source ) > $built ) {
				$fresh = false;
			}
		}
	}

	if ( $fresh ) {
		wp_enqueue_style( 'kr-tailwind', get_template_directory_uri() . '/assets/site.css', array(), $ver( 'assets/site.css' ) );
	} else {
		wp_enqueue_style( 'kr-fonts', get_template_directory_uri() . '/assets/fonts/archivo.css', array(), $ver( 'assets/fonts/archivo.css' ) );
		wp_enqueue_style( 'kr-tailwind', get_template_directory_uri() . '/assets/tailwind.css', array( 'kr-fonts' ), $ver( 'assets/tailwind.css' ) );
	}

	// Yakinlastirma motoru yalnizca urun sayfalarinda (buyutulen galeri orada).
	$site_deps = array();

	if ( kr_current_product_key() ) {
		wp_enqueue_script( 'kr-zoom', get_template_directory_uri() . '/assets/zoom.js', array(), $ver( 'assets/zoom.js' ), true );
		$site_deps[] = 'kr-zoom';

		// Buyutulen gorselin altindaki yazi sayfanin ustunde okunsun: perde koyu.
		wp_add_inline_style( 'kr-tailwind', '.kr-lightbox::backdrop{background:color-mix(in srgb,var(--color-ink) 92%,transparent)}' );

		// (Tailwind derlemesi tema disinda; bu kurallar burada.)
		// Urun sayfasi: solda bilgi, sagda buyuk galeri (firmanin istegi, eski
		// woodkocist.com.tr urun sayfasi gibi). Olculer WOOD KOCIST ile ayni: sutunlar
		// 472/728, arada 5rem; ana gorsel 1280x1714 dikey cercevede (firmanin
		// istegi), yatay fotografin kenarlari kirpilir, tam hali buyutmede.
		wp_add_inline_style(
			'kr-tailwind',
			'@media (max-width:68.74rem){.kr-pt-gallery,.kr-pt-info{width:100%;max-width:45rem;margin-inline:auto}}@media (max-width:39.99rem){.kr-pt-gallery{width:auto;max-width:none;margin-inline:-1.25rem}}@media (min-width:68.75rem){.kr-product-top{grid-template-columns:minmax(0,472fr) minmax(0,728fr);column-gap:5rem;align-items:start}.kr-pt-gallery{grid-column:2;grid-row:1}.kr-pt-info{grid-column:1;grid-row:1;position:sticky;top:8rem}}'
			. '.kr-product-shot{aspect-ratio:auto;overflow:hidden}.kr-product-shot>img,.kr-product-shot>[role=img]{position:static;display:block;height:auto;object-fit:contain}'
			. '.kr-product-shot>img{width:100%;aspect-ratio:1280/1714;object-fit:cover}'
			// Gorsel yuklenmemisse yer tutucu da ayni dikey cercevede (eklentinin 4:3 satir ici oranini ezer).
			. '.kr-product-shot>.nwcs-ph{width:100%;aspect-ratio:1280/1714!important}'
			// Tablette dikey cerceve ekrani tek basina doldurmasin.
			. '@media (min-width:40rem) and (max-width:68.74rem){.kr-product-shot>img,.kr-product-shot>.nwcs-ph{width:auto;max-width:100%;height:min(calc(100svh - 220px),60rem);margin-inline:auto}}'
			// Fareyle uzerine gelince imlecin oldugu yer buyur (assets/site.js).
			. '.kr-product-shot>img{transform-origin:var(--zx,50%) var(--zy,50%);transition:transform .25s ease}.kr-product-shot.is-lens>img{transform:scale(2.2);transition-duration:.12s}'
			. '@media (prefers-reduced-motion:reduce){.kr-product-shot>img{transition:none}}'
			// Yer tutucuda buyutme etiketi, imleci ve bos kucuk resim sirasi yok.
			. '.kr-product-shot:not(:has(img)){cursor:default}.kr-product-shot:not(:has(img))>.absolute{display:none}.kr-pt-gallery ul:not(:has(img)){display:none}'
		);
	}

	// Cocuk temanin style.css'i yalnizca parti boyasini (renk degiskenleri)
	// tanimlar (~1 KB); ayri istek yerine satir ici, eskisi gibi en sonda.
	// Yorumlar (tema basligi dahil) atilir.
	$child_css = (string) @file_get_contents( get_stylesheet_directory() . '/style.css' );
	$child_css = trim( (string) preg_replace( '#/\*.*?\*/#s', '', $child_css ) );

	if ( '' !== $child_css ) {
		wp_add_inline_style( 'kr-tailwind', $child_css );
	}

	wp_enqueue_script( 'kr-site', get_template_directory_uri() . '/assets/site.js', $site_deps, $ver( 'assets/site.js' ), true );
}

// Yazi tipi ana temada yerelde (assets/fonts); iki keresteci sitesi de ayni
// dosyalari kullanir. Turkce metnin cogu latin alt kumesinde; CSS'i
// beklemeden indirilsin diye on yukleme.
add_action( 'wp_head', 'kr_preload_font', 1 );
function kr_preload_font(): void {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin.woff2' )
	);
}

/* ====================================================================== *
 * Genel yardimcilar
 * ====================================================================== */

/**
 * WhatsApp baglantisi. Panelde "boşsa düğme gizlenir" yaziyor: alan
 * bilerek bosaltilip kaydedildiyse bos doner (dugmeler gizlenir). Hic
 * kaydedilmediyse manifest varsayilani. nwcs_field() bos degeri
 * varsayilanla doldurdugu icin burada ham deger okunur.
 */
function kr_whatsapp_url(): string {
	$raw = function_exists( 'nwcs_raw' ) ? nwcs_raw( 'global', 'header', 'whatsapp_url' ) : null;

	return trim( (string) ( null === $raw ? nwcs_field( 'global', 'header', 'whatsapp_url' ) : $raw ) );
}

/**
 * Ana firma (kocist.com.tr) baglantisi: "parent_link" / "parent" bileseni
 * (cumle basi, baglanti metni, cumle sonu, adres). Panelde bilerek
 * bosaltilan alan bos kalir (ham deger); hic kaydedilmemisse varsayilan.
 * Yalnizca https adresi. Normal (izlenen) baglanti, rel="noopener".
 *
 * @param string $skip_if Sayfanin kendi metni; ayni alan adina zaten
 *                        baglanti iceriyorsa ikinci baglanti basilmaz.
 * @return array{before:string,label:string,after:string,url:string}|array{}
 */
function kr_parent_link( string $page, string $component, string $skip_if = '' ): array {
	$value = static function ( string $field ) use ( $page, $component ): string {
		$raw = function_exists( 'nwcs_raw' ) ? nwcs_raw( $page, $component, $field ) : null;

		return trim( (string) ( null === $raw ? nwcs_field( $page, $component, $field ) : $raw ) );
	};

	$link = array(
		'before' => $value( 'before' ),
		'label'  => $value( 'label' ),
		'after'  => $value( 'after' ),
		'url'    => $value( 'url' ),
	);

	if ( '' === $link['label'] || ! preg_match( '~^https://[^\s/]+~i', $link['url'] ) ) {
		return array();
	}

	if ( kr_links_to_host( $skip_if, (string) wp_parse_url( $link['url'], PHP_URL_HOST ) ) ) {
		return array();
	}

	return $link;
}

/**
 * Metin verilen alan adina (www'li ya da www'siz) bir adres iceriyor mu?
 * Alan adi sinirla eslesir: kocist.com.tr ararken woodkocist.com.tr ya da
 * kocist.com.tr.ornek.com eslesmez.
 */
function kr_links_to_host( string $text, string $host ): bool {
	$host = (string) preg_replace( '/^www\./', '', strtolower( trim( $host ) ) );

	if ( '' === $text || '' === $host ) {
		return false;
	}

	return (bool) preg_match( '~(?<![\w.-])https?://(www\.)?' . preg_quote( $host, '~' ) . '(?=[/"\'?#\s)\]<]|$)~i', $text );
}

/**
 * Hakkimizda paragrafi: sayfada gosterilen ve baglanti denetiminde
 * kullanilan deger ayni yoldan okunur.
 */
function kr_about_paragraph( string $key ): string {
	return trim( (string) nwcs_field( 'about', 'story', $key ) );
}

/**
 * Cumle parcasiyla baglanti arasindaki bosluk (panel alanlari kirpilir):
 * basin sonuna bir bosluk; sonun basina noktalama yoksa bir bosluk.
 */
function kr_parent_link_join( string $text, bool $before ): string {
	if ( '' === $text ) {
		return '';
	}

	if ( $before ) {
		return $text . ' ';
	}

	return preg_match( '/^[.,;:!?)’\']/u', $text ) ? $text : ' ' . $text;
}

/**
 * kr_parent_link() satirini basar (bos ise hicbir sey).
 */
function kr_the_parent_link( string $page, string $component, string $class, string $skip_if = '' ): void {
	$link = kr_parent_link( $page, $component, $skip_if );

	if ( ! $link ) {
		return;
	}
	?>
	<p class="<?php echo esc_attr( $class ); ?>" <?php nwcs_edit_attr( $page, $component ); ?>>
		<?php echo esc_html( kr_parent_link_join( $link['before'], true ) ); ?><a href="<?php echo esc_url( $link['url'] ); ?>" rel="noopener"><?php echo esc_html( $link['label'] ); ?></a><?php echo esc_html( kr_parent_link_join( $link['after'], false ) ); ?>
	</p>
	<?php
}

/*
 * Ana firma baglantisi icin tek yol: ana temanin kancalari (kr_footer_note,
 * kr_about_story_after). Cocuk tema kendi satirini bu kancalara ekleyebilir
 * (kavakkeresteci: inc/grup.php, metin kodda); panel alanlarindaki satir
 * (ithalkeresteci) da ayni kancalardan basilir. Panel alani bossa (kavak'ta
 * varsayilan bos) bu dinleyiciler hicbir sey basmaz; cift satir olmaz.
 */
add_action( 'kr_footer_note', 'kr_footer_parent_link' );
function kr_footer_parent_link(): void {
	kr_the_parent_link( 'global', 'parent', 'mt-2 text-sm text-paper/50 [&_a]:text-paper/70 [&_a]:underline [&_a]:underline-offset-2 hover:[&_a]:text-paper' );
}

add_action( 'kr_about_story_after', 'kr_about_parent_link' );
function kr_about_parent_link(): void {
	// Paragraflar zaten kocist.com.tr'ye bagliyorsa basilmaz (sayfada tek baglanti).
	$story = implode( "\n", array_map( 'kr_about_paragraph', array( 'p1', 'p2', 'p3' ) ) );
	kr_the_parent_link( 'about', 'parent_link', '', $story );
}

/**
 * Koke gore yazilmis yolu site adresine baglar; bos baglanti '#'.
 */
function kr_link( $url ): string {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '#';
	}

	if ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) {
		return home_url( $url );
	}

	return kr_whatsapp_message( $url );
}

/**
 * WhatsApp baglantisina hazir mesaj ekler (wa.me/<numara>?text=...).
 *
 * Numara panelde yazildigi gibi kalir; yalnizca mesaj eklenir. Panelde
 * yazilan baglantida zaten mesaj (text=) varsa dokunulmaz. Urun sayfasinda
 * mesaj urunun adini ve adresini tasir (ustteki ve urun sayfasindaki
 * WhatsApp dugmeleri); diger sayfalarda genel selam.
 */
function kr_whatsapp_message( string $url ): string {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );

	if ( ! in_array( $host, array( 'wa.me', 'api.whatsapp.com', 'whatsapp.com', 'www.whatsapp.com' ), true ) ) {
		return $url;
	}

	parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );

	if ( '' !== trim( (string) ( $query['text'] ?? '' ) ) ) {
		return $url;
	}

	$key     = kr_current_product_key();
	$product = '' !== $key ? kr_products()[ $key ] : array();
	$text    = $product
		? sprintf( 'Merhaba, %s hakkında bilgi almak istiyorum. %s', $product['name'], kr_link( $product['path'] ) )
		: 'Merhaba, web sitenizden yazıyorum. Bilgi almak istiyorum.';

	return add_query_arg( 'text', rawurlencode( $text ), remove_query_arg( 'text', $url ) );
}

function kr_request_path(): string {
	$request = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';

	return untrailingslashit( (string) wp_parse_url( $request, PHP_URL_PATH ) );
}

function kr_link_path( string $url ): string {
	return untrailingslashit( (string) wp_parse_url( kr_link( $url ), PHP_URL_PATH ) );
}

function kr_is_current( string $url ): bool {
	return kr_link_path( $url ) === kr_request_path();
}

/**
 * Bulunulan sayfa bu baglantinin altinda mi (urun sayfasinda "Urunler").
 */
function kr_is_within( string $url ): bool {
	$target = kr_link_path( $url );

	if ( $target === untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ) ) {
		return false;
	}

	return str_starts_with( kr_request_path() . '/', $target . '/' );
}

/**
 * Gorsel etiketi; gorsel yoksa sessiz yer tutucu.
 */
function kr_image_tag( array $image, string $class = '', string $alt_fallback = '', bool $eager = false ): string {
	if ( ! empty( $image['url'] ) ) {
		return sprintf(
			'<img src="%1$s" alt="%2$s" class="%3$s" %4$s decoding="async" />',
			esc_url( $image['url'] ),
			esc_attr( $image['alt'] ?: $alt_fallback ),
			esc_attr( $class ),
			$eager ? 'fetchpriority="high"' : 'loading="lazy"'
		);
	}

	return sprintf(
		'<span class="%1$s flex items-center justify-center bg-stone text-sm text-muted" role="img" aria-label="%2$s">%2$s</span>',
		esc_attr( $class ),
		esc_html( $alt_fallback ?: 'Görsel eklenmedi' )
	);
}

/**
 * Logo: cam agaci isareti ve iki satir dar buyuk harf (ust satir sitenin
 * adi, alt satir "Keresteci"). Istanbul Keresteci ile ayni logo dili; uc
 * keresteci sitesi ust kisimda akraba gorunur. Logo gorseli yuklenirse o
 * kullanilir.
 *
 * $tone: 'dark' koyu zemin (ust bar, alt bilgi), 'light' acik zemin.
 */
function kr_logo( string $tone = 'dark', string $class = '' ): void {
	$image = nwcs_image( 'global', 'header', 'logo_image', 'medium' );
	$top   = (string) nwcs_field( 'global', 'header', 'logo_word' );
	$rest  = (string) nwcs_field( 'global', 'header', 'logo_rest' );
	?>
	<?php // Logo gorseline ya da isaretine tiklaninca logo gorseli alani; yazilara tiklaninca kendi alanlari. ?>
	<span class="kr-logo kr-logo--<?php echo esc_attr( $tone ); ?> <?php echo esc_attr( $class ); ?>" <?php nwcs_edit_attr( 'global', 'header', 'logo_image' ); ?>>
		<?php if ( $image['url'] ) : ?>
			<img class="kr-logo__image" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( trim( $top . ' ' . $rest ) ); ?>"<?php echo preg_match( '/\.svg(\?|$)/i', $image['url'] ) ? ' height="48"' : ''; ?> decoding="async" />
		<?php else : ?>
			<svg class="kr-logo__mark" viewBox="0 0 32 40" width="32" height="40" aria-hidden="true" focusable="false">
				<path d="M16 2 7 13h5l-8 10h6L3 33h26l-7-10h6l-8-10h5z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round" />
				<path d="M16 33v5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
			</svg>
			<span class="kr-logo__text">
				<span class="kr-logo__top" <?php nwcs_edit_attr( 'global', 'header', 'logo_word' ); ?>><?php echo esc_html( $top ); ?></span>
				<span class="kr-logo__bottom" <?php nwcs_edit_attr( 'global', 'header', 'logo_rest' ); ?>><?php echo esc_html( $rest ); ?></span>
			</span>
		<?php endif; ?>
	</span>
	<?php
}

function kr_multiline( string $value ): string {
	return nl2br( esc_html( $value ) );
}

/**
 * Bos satirla ayrilmis metni paragraflara boler.
 */
function kr_paragraphs( string $value, string $class = '' ): string {
	$html = '';

	foreach ( preg_split( '/\R\s*\R/u', trim( $value ) ) ?: array() as $block ) {
		$block = trim( $block );

		if ( '' !== $block ) {
			$html .= sprintf( '<p%s>%s</p>', $class ? ' class="' . esc_attr( $class ) . '"' : '', kr_multiline( $block ) );
		}
	}

	return $html;
}

function kr_section( string $key ): void {
	$file = get_theme_file_path( "template-parts/sections/{$key}.php" );

	if ( file_exists( $file ) ) {
		include $file;
	}
}

/**
 * Sitenin manifesti (cocuk temanin content-manifest.php dosyasi).
 */
function kr_manifest(): array {
	if ( function_exists( 'nwcs_manifest' ) ) {
		return nwcs_manifest();
	}

	static $manifest = null;

	if ( null === $manifest ) {
		$file     = get_stylesheet_directory() . '/content-manifest.php';
		$loaded   = file_exists( $file ) ? include $file : array();
		$manifest = is_array( $loaded ) ? $loaded : array();
	}

	return $manifest;
}

function kr_page_path( string $key, string $fallback = '/' ): string {
	return (string) ( kr_manifest()['pages'][ $key ]['path'] ?? $fallback );
}

/**
 * Bu temada blog yok; rehber yazilari WordPress sayfasi olarak acildi
 * (kavakkeresteci /rehber/ ve alti, 10.11.2026). Manifest disindaki uzun
 * duz sayfalar arama motoru icin Article semasi alir (eklenti:
 * nwcs_seo_page_is_article). Ana sayfa, yazi listesi, hukuki sayfalar ve
 * 150 kelimeden kisa sayfalar disinda.
 */
add_filter( 'nwcs_seo_page_is_article', 'kr_seo_page_is_article', 10, 2 );
function kr_seo_page_is_article( bool $is_article, WP_Post $page ): bool {
	if ( $is_article || 'page' !== $page->post_type || 'publish' !== $page->post_status ) {
		return $is_article;
	}

	if ( in_array( $page->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) ) {
		return false;
	}

	// Hukuki ve islem sayfalari makale degil.
	if ( preg_match( '/kvkk|gizlilik|cerez|kullanim-kosul|aydinlatma|mesafeli|iade|teslimat|odeme|tesekkur/', $page->post_name ) ) {
		return false;
	}

	// str_word_count Turkce harfleri bolerek sayar; bosluga gore sayilir.
	$text = trim( wp_strip_all_tags( strip_shortcodes( $page->post_content ) ) );

	return '' !== $text && count( preg_split( '/\s+/u', $text ) ) >= 150;
}

/* ====================================================================== *
 * Urunler: tek kaynak manifest ('template' => 'product' isaretli sayfalar)
 * ====================================================================== */

function kr_products(): array {
	static $products = null;

	if ( null !== $products ) {
		return $products;
	}

	$products = array();

	foreach ( kr_manifest()['pages'] ?? array() as $key => $page ) {
		if ( 'product' !== ( $page['template'] ?? '' ) ) {
			continue;
		}

		$products[ $key ] = array(
			'key'   => $key,
			'path'  => (string) $page['path'],
			'url'   => kr_link( $page['path'] ),
			'name'  => (string) nwcs_field( $key, 'card', 'name' ),
			'short' => (string) nwcs_field( $key, 'card', 'short' ),
			'mark'  => (string) nwcs_field( $key, 'card', 'mark' ),
			'image' => nwcs_image( $key, 'card', 'image', 'large' ),
		);
	}

	return $products;
}

function kr_current_product_key(): string {
	foreach ( kr_products() as $key => $product ) {
		if ( kr_link_path( $product['path'] ) === kr_request_path() ) {
			return $key;
		}
	}

	return '';
}

/**
 * Urun galerisi: kart gorseli basta, sonra galeri satirlari.
 */
function kr_product_gallery( string $key ): array {
	$ids = array( (int) nwcs_field( $key, 'card', 'image', 0 ) );

	foreach ( nwcs_rows( $key, 'detail', 'gallery' ) as $row ) {
		$ids[] = (int) ( $row['image'] ?? 0 );
	}

	$gallery = array();
	$name    = (string) nwcs_field( $key, 'card', 'name' );

	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		// Ana gorsel genis sutunda (~700px, retina ekranda iki kati): 1536px
		// boyu; yoksa WordPress tam boyu verir.
		$large = nwcs_image_by_id( $id, '1536x1536' );

		if ( '' !== $large['url'] ) {
			$gallery[] = array(
				'url'   => $large['url'],
				// Buyutmede yakinlastirma netligi icin tam boy.
				'full'  => nwcs_image_by_id( $id, 'full' )['url'] ?: $large['url'],
				'alt'   => $large['alt'] ?: $name,
				'thumb' => nwcs_image_by_id( $id, 'medium' )['url'] ?: $large['url'],
			);
		}
	}

	return $gallery;
}

/**
 * Gorunecek soru-cevap satirlari: yalnizca sorusu VE cevabi dolu olanlar
 * (sayfa ve FAQPage verisi ayni kurali kullanir). 'row' satirin paneldeki
 * sirasi; onizlemede tiklaninca dogru satir acilsin diye.
 *
 * @return array<int, array{question:string, answer:string, row:int}>
 */
function kr_faq_items( string $page, string $component, string $field ): array {
	$items = array();

	foreach ( nwcs_rows( $page, $component, $field ) as $index => $row ) {
		$question = trim( (string) ( $row['question'] ?? '' ) );
		$answer   = trim( (string) ( $row['answer'] ?? '' ) );

		if ( '' !== $question && '' !== $answer ) {
			$items[] = array(
				'question' => $question,
				'answer'   => $answer,
				'row'      => (int) $index,
			);
		}
	}

	return $items;
}

/*
 * Urun sayfasinin kendi sorulari (manifest: urun_*.faq.items). Eklenti
 * fiyatsiz urunu Service olarak isaretler ve urun sayfasina soru yazmaz;
 * sayfada soru varsa sayfa dugumu SSS sayfasindaki gibi WebPage + FAQPage
 * olur (ayni @graph, ayri JSON-LD blogu yok). Soru yoksa hicbir sey degismez.
 * Ayni yol: istanbulpaletcivi-theme pc_catalog_faq_graph.
 */
add_filter( 'nwcs_seo_graph', 'kr_product_faq_graph', 10, 2 );
function kr_product_faq_graph( array $graph, array $context ): array {
	$key = (string) ( $context['page_key'] ?? '' );

	if ( '' === $key || ! isset( kr_products()[ $key ] ) ) {
		return $graph;
	}

	$faq = kr_faq_items( $key, 'faq', 'items' );

	if ( ! $faq ) {
		return $graph;
	}

	foreach ( $graph as $i => $node ) {
		$types = (array) ( $node['@type'] ?? array() );

		if ( ! str_ends_with( (string) ( $node['@id'] ?? '' ), '#webpage' ) || in_array( 'FAQPage', $types, true ) ) {
			continue;
		}

		$graph[ $i ]['@type']      = array_values( array_unique( array_merge( $types, array( 'FAQPage' ) ) ) );
		$graph[ $i ]['mainEntity'] = array_map(
			static fn( array $qa ): array => array(
				'@type'          => 'Question',
				'name'           => trim( wp_strip_all_tags( $qa['question'] ) ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $qa['answer'] ) ) ),
				),
			),
			$faq
		);
		break;
	}

	return $graph;
}

/**
 * Teklif dugmesinin JavaScript'siz calisan yedegi: iletisim sayfasindaki
 * form, urunu adresten okuyup secili getirir.
 */
function kr_quote_fallback_url( string $product = '' ): string {
	$url = kr_link( kr_page_path( 'contact', '/iletisim/' ) );

	if ( '' !== $product ) {
		$url = add_query_arg( 'urun', rawurlencode( $product ), $url );
	}

	return $url . '#teklif';
}

/* ====================================================================== *
 * Teklif formu
 *
 * Her sayfada bir teklif penceresi var (template-parts/quote-dialog.php);
 * Iletisim sayfasinda ayni form sayfanin icinde. Gonderim gercekten
 * kaydedilir: yonetimde "Teklif Istekleri". Sahte basari ekrani yok.
 * ====================================================================== */

add_action( 'init', 'kr_register_quote_cpt' );
function kr_register_quote_cpt(): void {
	register_post_type(
		'kr_quote',
		array(
			'labels'          => array(
				'name'          => 'Teklif İstekleri',
				'singular_name' => 'Teklif İsteği',
				'menu_name'     => 'Teklif İstekleri',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor', 'custom-fields' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'has_archive'     => false,
			'rewrite'         => false,
			'query_var'       => false,
		)
	);
}

/**
 * Yonlendirmeden sonra form durumunu tasiyan anahtar: kucuk harfli
 * onaltilik; harf duyarli nesne onbelleginde de bulunur (DECISIONS.md).
 */
function kr_quote_redirect( string $redirect, array $state ): void {
	$token = bin2hex( random_bytes( 10 ) );

	set_transient( 'kr_quote_' . $token, $state, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'teklif', $token, $redirect ) . '#teklif' );
	exit;
}

// Bildirim e-postasi (Network Content Studio, includes/forms.php) her sitede
// ortak adrese gider; paneldeki SEO firma e-postasindan bagimsiz.
add_filter( 'nwcs_form_recipient', 'kr_form_recipient' );
function kr_form_recipient(): string {
	return 'info@kocist.com.tr';
}

add_action( 'admin_post_kr_quote', 'kr_handle_quote' );
add_action( 'admin_post_nopriv_kr_quote', 'kr_handle_quote' );
function kr_handle_quote(): void {
	$fallback = home_url( '/' );
	$referer  = wp_get_referer();
	$redirect = $referer ? wp_validate_redirect( $referer, $fallback ) : $fallback;
	$redirect = strtok( remove_query_arg( 'teklif', '' !== $redirect ? $redirect : $fallback ), '#' );

	// Bot tuzagi.
	if ( ! empty( $_POST['kr_website'] ) ) {
		wp_safe_redirect( $redirect );
		exit;
	}

	$values = array(
		'name'    => sanitize_text_field( wp_unslash( $_POST['kr_name'] ?? '' ) ),
		'company' => sanitize_text_field( wp_unslash( $_POST['kr_company'] ?? '' ) ),
		'phone'   => sanitize_text_field( wp_unslash( $_POST['kr_phone'] ?? '' ) ),
		// Ham deger: gecersiz adres sessizce silinmesin; asagida is_email ile reddedilir.
		'email'   => trim( sanitize_text_field( wp_unslash( $_POST['kr_email'] ?? '' ) ) ),
		'product' => sanitize_text_field( wp_unslash( $_POST['kr_product'] ?? '' ) ),
		'size'    => sanitize_textarea_field( wp_unslash( $_POST['kr_size'] ?? '' ) ),
		'message' => sanitize_textarea_field( wp_unslash( $_POST['kr_message'] ?? '' ) ),
	);

	$errors = array();

	if ( ! isset( $_POST['kr_quote_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['kr_quote_nonce'] ), 'kr_quote' ) ) {
		$errors['form'] = 'error_session';
	}

	if ( '' === $values['name'] ) {
		$errors['name'] = 'error_name';
	}

	if ( '' !== $values['email'] && ! is_email( $values['email'] ) ) {
		$errors['email'] = 'error_email';
	} elseif ( '' === $values['email'] && '' === $values['phone'] ) {
		$errors['phone'] = 'error_contact';
	}

	if ( '' === $values['size'] ) {
		$errors['size'] = 'error_size';
	}

	// Hiz siniri (eklenti, nwcs_form_rate_*): yalnizca gecerli talepte.
	if ( ! $errors && function_exists( 'nwcs_form_rate_limited' ) && nwcs_form_rate_limited() ) {
		$errors['form'] = 'error_rate';
	}

	if ( $errors ) {
		kr_quote_redirect( $redirect, array( 'errors' => $errors, 'values' => $values ) );
	}

	if ( ! in_array( $values['product'], wp_list_pluck( kr_products(), 'name' ), true ) ) {
		$values['product'] = 'Belirtilmedi';
	}

	if ( function_exists( 'nwcs_form_rate_hit' ) ) {
		nwcs_form_rate_hit();
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'kr_quote',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', $values['name'], $values['product'] ),
			'post_content' => sprintf(
				"Firma: %s\nTelefon: %s\nE-posta: %s\nÜrün: %s\n\nÖlçü ve adet:\n%s\n\nMesaj:\n%s",
				$values['company'] ?: '—',
				$values['phone'] ?: '—',
				$values['email'] ?: '—',
				$values['product'],
				$values['size'],
				$values['message'] ?: '—'
			),
			'meta_input'   => array(
				'_kr_name'    => $values['name'],
				'_kr_company' => $values['company'],
				'_kr_phone'   => $values['phone'],
				'_kr_email'   => $values['email'],
				'_kr_product' => $values['product'],
				'_kr_size'    => $values['size'],
				'_kr_message' => $values['message'],
			),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		kr_quote_redirect(
			$redirect,
			array(
				'errors' => array( 'form' => 'error_save' ),
				'values' => $values,
			)
		);
	}

	kr_quote_redirect( $redirect, array( 'success' => true ) );
}

/**
 * Hata iletisi: gonderimde hatanin panel alani (contact.form.error_*) saklanir,
 * metin gosterilirken panelden okunur. Eski kayitlarda duz metin olabilir.
 *
 * @return array{0:string,1:string} metin ve alan anahtari (duz metinde bos).
 */
function kr_quote_error( string $code ): array {
	if ( str_starts_with( $code, 'error_' ) ) {
		return array( (string) nwcs_field( 'contact', 'form', $code ), $code );
	}

	return array( $code, '' );
}

/**
 * Teklif formu alaninin onizleme isareti; alan anahtari bossa bir sey basmaz.
 */
function kr_form_attr( string $field ): void {
	if ( '' !== $field ) {
		nwcs_edit_attr( 'contact', 'form', $field );
	}
}

/**
 * WordPress yazisi/sayfasi metni: onizlemede yazinin duzenleme ekranini acar.
 */
function kr_post_attr( int $post_id, string $label = 'Sayfa metni' ): void {
	if ( $post_id && function_exists( 'nwcs_post_attr' ) ) {
		nwcs_post_attr( $post_id, $label );
	}
}

function kr_quote_state(): array {
	$empty = array( 'errors' => array(), 'values' => array(), 'success' => false, 'active' => false );
	$token = isset( $_GET['teklif'] ) ? sanitize_key( wp_unslash( $_GET['teklif'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! preg_match( '/^[a-f0-9]{20}$/', $token ) ) {
		return $empty;
	}

	$state = get_transient( 'kr_quote_' . $token );

	if ( ! is_array( $state ) ) {
		return $empty;
	}

	return array(
		'errors'  => $state['errors'] ?? array(),
		'values'  => $state['values'] ?? array(),
		'success' => ! empty( $state['success'] ),
		'active'  => true,
	);
}

/**
 * Logo icin SVG yukleme: panelde "Logo gorseli" alanina SVG secilebilsin
 * (sanayi-palet-theme ile ayni kural). SVG betik tasiyabildigi icin yalnizca
 * filtresiz HTML yetkisi olanlar (agda yalnizca super yonetici) yukleyebilir.
 */
add_filter( 'upload_mimes', 'kr_upload_mimes' );
function kr_upload_mimes( array $mimes ): array {
	if ( current_user_can( 'unfiltered_html' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}

	return $mimes;
}

/**
 * Favicon: SVG (modern tarayicilar), 32px PNG yedegi ve iOS icin 180px ikon.
 * Cocuk tema (ithalkeresteci, kavakkeresteci) kendi assets/ klasorundeki
 * ikonlari verir; get_theme_file_uri once cocuk temaya bakar.
 * Panelde (Ozellestir > Site Kimligi) site ikonu secilirse WordPress'inki
 * gecerli olur; tema kendi ikonunu basmaz.
 */
add_action( 'wp_head', 'kr_favicon', 2 );
add_action( 'login_head', 'kr_favicon' );
function kr_favicon(): void {
	if ( has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" type="image/png" sizes="32x32" href="%s" />' . "\n" .
		'<link rel="icon" type="image/svg+xml" href="%s" />' . "\n" .
		'<link rel="apple-touch-icon" href="%s" />' . "\n",
		esc_url( get_theme_file_uri( 'assets/favicon-32.png' ) ),
		esc_url( get_theme_file_uri( 'assets/favicon.svg' ) ),
		esc_url( get_theme_file_uri( 'assets/apple-touch-icon.png' ) )
	);
}

/*
 * Search Console: WordPress'in on yukleme kurallarindaki /wp-*.php,
 * /wp-content/* gibi kaliplari Google adres sanip 404 raporluyor; RSD
 * baglantisi (xmlrpc.php?rsd) sunucuda kapali oldugu icin 403 donuyor.
 */
add_filter( 'wp_speculation_rules_configuration', '__return_null' );
remove_action( 'wp_head', 'rsd_link' );

/* ====================================================================== *
 * Olcum: Google Analytics 4 ve cerez onayi
 *
 * Olcum kimligi panelden (SEO ve GEO -> Varsayilanlar -> GA4 olcum kimligi);
 * koda yazilmaz. Kimlik yoksa, canli (production) ortam degilse ya da
 * duzenleme yetkili kullanici oturum aciksa hicbir etiket ve cerez seridi
 * basilmaz. Google Consent Mode v2: varsayilan her sey 'denied'; gtag.js
 * ziyaretci seritte "Kabul et" demeden yuklenmez (onaysiz istek gitmez).
 * Secim tarayicida ('kr-cerez': kabul | red) tutulur. Olaylar: site.js
 * (click_phone, click_whatsapp, click_email, open_quote_form) ve teklif
 * formunun basari ekrani (generate_lead).
 * ====================================================================== */

function kr_analytics_id(): string {
	if ( ! function_exists( 'nwcs_seo_ga4_id' ) || 'production' !== wp_get_environment_type() ) {
		return '';
	}

	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return '';
	}

	return nwcs_seo_ga4_id();
}

add_action( 'wp_head', 'kr_analytics_head', 2 );
function kr_analytics_head(): void {
	$id = kr_analytics_id();

	if ( '' === $id ) {
		return;
	}
	?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){ window.dataLayer.push( arguments ); }
gtag( 'consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied' } );
window.krAnalyticsStart = function () {
	gtag( 'consent', 'update', { analytics_storage: 'granted' } );
	// Geri alinip yeniden kabul edilirse yalnizca onay guncellenir.
	if ( window.krAnalyticsStarted ) { return; }
	window.krAnalyticsStarted = true;
	gtag( 'js', new Date() );
	gtag( 'config', <?php echo wp_json_encode( $id ); ?> );
	var s = document.createElement( 'script' );
	s.async = true;
	s.src = 'https://www.googletagmanager.com/gtag/js?id=' + <?php echo wp_json_encode( rawurlencode( $id ) ); ?>;
	document.head.appendChild( s );
};
try { if ( 'kabul' === localStorage.getItem( 'kr-cerez' ) ) { window.krAnalyticsStart(); } } catch ( e ) {}
</script>
	<?php
}

/**
 * Cerez politikasi adresi: panelde (SEO firma bilgisi > Varsayilanlar)
 * girilen adres; bossa baglanti verilmez.
 */
function kr_cookie_policy_url(): string {
	return function_exists( 'nwcs_seo_cookie_policy_url' ) ? nwcs_seo_cookie_policy_url() : '';
}

/**
 * Cerez tercihi seridi: yalnizca olcum kodu basildiginda ve secim
 * yapilmamissa gorunur; alt bilgideki "Çerez tercihleri" dugmesi secimi
 * siler ve seridi yeniden acar. Panelde cerez politikasi adresi varsa
 * baglanti verilir.
 */
add_action( 'wp_footer', 'kr_cookie_bar', 5 );
function kr_cookie_bar(): void {
	if ( '' === kr_analytics_id() ) {
		return;
	}

	$policy = kr_cookie_policy_url();
	?>
<div data-kr-cerez-bar class="kr-cerez" role="region" aria-label="Çerez tercihi" hidden>
	<p class="kr-cerez__text">
		Ziyaret istatistikleri için Google Analytics çerezlerini yalnızca onayınızla kullanıyoruz.
		<?php if ( $policy ) : ?>
			<a href="<?php echo esc_url( $policy ); ?>">Çerez politikası</a>
		<?php endif; ?>
	</p>
	<div class="kr-cerez__actions">
		<button type="button" class="btn btn--sm btn--outline" data-kr-cerez="red">Reddet</button>
		<button type="button" class="btn btn--sm btn--mark" data-kr-cerez="kabul">Kabul et</button>
	</div>
</div>
<script>
( function () {
	var bar = document.querySelector( '[data-kr-cerez-bar]' );
	var choice = '';
	try { choice = localStorage.getItem( 'kr-cerez' ) || ''; } catch ( e ) {}
	if ( ! bar ) { return; }
	// Tercihi geri alma: secim silinir, onay geri cekilir, Google Analytics
	// cerezleri silinir ve serit yeniden acilir.
	document.addEventListener( 'click', function ( event ) {
		if ( ! event.target.closest( '[data-kr-cerez-ayar]' ) ) { return; }
		try { localStorage.removeItem( 'kr-cerez' ); } catch ( e ) {}
		if ( window.krAnalyticsStarted && window.gtag ) { window.gtag( 'consent', 'update', { analytics_storage: 'denied' } ); }
		var host = location.hostname.split( '.' );
		document.cookie.split( ';' ).forEach( function ( part ) {
			var name = part.split( '=' )[ 0 ].trim();
			if ( 0 !== name.indexOf( '_ga' ) ) { return; }
			for ( var i = 0; i < host.length - 1; i++ ) {
				document.cookie = name + '=; Max-Age=0; path=/; domain=.' + host.slice( i ).join( '.' );
			}
			document.cookie = name + '=; Max-Age=0; path=/';
		} );
		bar.hidden = false;
		var first = bar.querySelector( '[data-kr-cerez]' );
		if ( first ) { first.focus(); }
	} );
	if ( ! choice ) { bar.hidden = false; }
	bar.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest( '[data-kr-cerez]' );
		if ( ! btn ) { return; }
		var value = btn.getAttribute( 'data-kr-cerez' );
		try { localStorage.setItem( 'kr-cerez', value ); } catch ( e ) {}
		bar.hidden = true;
		if ( 'kabul' === value && window.krAnalyticsStart ) { window.krAnalyticsStart(); }
	} );
}() );
</script>
	<?php
}

/**
 * Seridin gorunumu (Tailwind derlemesi disinda; yalnizca serit basildiginda).
 */
add_action( 'wp_enqueue_scripts', 'kr_cookie_bar_style', 20 );
function kr_cookie_bar_style(): void {
	if ( '' === kr_analytics_id() ) {
		return;
	}

	wp_add_inline_style(
		'kr-tailwind',
		'.kr-cerez{position:fixed;inset-inline:1rem;bottom:1rem;z-index:70;display:flex;flex-wrap:wrap;align-items:center;gap:.75rem 1.25rem;max-width:44rem;margin-inline:auto;padding:1rem 1.25rem;background:var(--color-paper);color:var(--color-ink);border-top:4px solid var(--color-mark);box-shadow:0 10px 30px rgb(0 0 0/.18)}'
		. '.kr-cerez[hidden]{display:none}.kr-cerez__text{flex:1 1 18rem;margin:0;font-size:.9375rem;line-height:1.5}.kr-cerez__actions{display:flex;gap:.5rem}'
	);
}

/**
 * Teklif formu basari ekraninda bir kez 'generate_lead'. Ayni gonderim
 * (?teklif= anahtari) sayfa yenilenince tekrar sayilmaz. Kisisel veri
 * gonderilmez; yalnizca secilen urun adi.
 */
function kr_analytics_lead( array $state ): void {
	if ( '' === kr_analytics_id() || empty( $state['success'] ) ) {
		return;
	}

	$token = isset( $_GET['teklif'] ) ? sanitize_key( wp_unslash( $_GET['teklif'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
<script>
( function () {
	var key = 'kr-lead-' + <?php echo wp_json_encode( $token ); ?>;
	try { if ( sessionStorage.getItem( key ) ) { return; } sessionStorage.setItem( key, '1' ); } catch ( e ) {}
	if ( 'function' === typeof window.gtag ) {
		window.gtag( 'event', 'generate_lead', { form: 'teklif', product: <?php echo wp_json_encode( (string) ( $state['values']['product'] ?? '' ) ); ?> } );
	}
}() );
</script>
	<?php
}

/* ====================================================================== *
 * Metin bicimi: ara baslik, liste ve satir ici baglanti
 *
 * Panel kayitta HTML etiketlerini attigi icin hafif bir yazim kullanilir
 * (kocist-theme ve istanbul-keresteci-theme ile ayni baglanti bicimi):
 *   "## Baslik" / "### Baslik"  -> ara baslik (blok basinda)
 *   "- madde" satirlari         -> madde listesi
 *   [yazi](/adres/)             -> site ici baglanti ("//" kabul edilmez)
 *   [yazi](https://site/adres/) -> tam adres (grup sitelerine baglanti)
 * Geri kalan her sey kacirilir; cikti ayrica wp_kses'ten gecer.
 * ====================================================================== */

const KR_INLINE_LINK = '~\[([^\]\n]+)\]\(((?:/(?!/)|https://)[^()\s]*)\)~u';

/**
 * Metni kacirir, [yazi](adres) kaliplarini <a> yapar.
 */
function kr_inline_html( string $text ): string {
	return (string) preg_replace_callback(
		KR_INLINE_LINK,
		static function ( array $m ): string {
			$url = html_entity_decode( $m[2], ENT_QUOTES, 'UTF-8' );

			return sprintf( '<a href="%s">%s</a>', esc_url( str_starts_with( $url, '/' ) ? kr_link( $url ) : $url ), $m[1] );
		},
		esc_html( $text )
	);
}

/**
 * Duz metin karsiligi (arama aciklamasi, llms.txt): baglanti -> yazi,
 * baslik isareti atilir.
 */
function kr_strip_inline( string $text ): string {
	$text = (string) preg_replace( KR_INLINE_LINK, '$1', $text );

	return (string) preg_replace( '/^\s*#{2,3}\s+/mu', '', $text );
}

/**
 * kr_rich_text yardimcisi: basliksiz satir grubu; hepsi "- " ile basliyorsa
 * liste, degilse tek paragraf (satir sonlari <br />). Bos grup: bos metin.
 *
 * @param string[] $lines
 */
function kr_rich_lines( array $lines ): string {
	$lines = array_values( array_filter( array_map( 'trim', $lines ), static fn( string $line ): bool => '' !== $line ) );

	if ( ! $lines ) {
		return '';
	}

	if ( count( array_filter( $lines, static fn( $line ) => preg_match( '/^[-–•]\s+/u', $line ) ) ) === count( $lines ) ) {
		return '<ul>' . implode( '', array_map( static fn( $line ) => '<li>' . kr_inline_html( (string) preg_replace( '/^[-–•]\s+/u', '', $line ) ) . '</li>', $lines ) ) . '</ul>';
	}

	return '<p>' . implode( '<br />', array_map( 'kr_inline_html', $lines ) ) . '</p>';
}

/**
 * Bos satirla ayrilmis bloklar: "## " / "### " ile baslayan satir baslik
 * (yalnizca o satir), "- " satirlari liste, digerleri paragraf (satir sonu <br>). $top: "## " blogunun etiketi
 * (h2; sayfada H2'nin altindaki alanlarda h3).
 */
function kr_rich_text( string $value, string $top = 'h2' ): string {
	$top  = in_array( $top, array( 'h2', 'h3' ), true ) ? $top : 'h2';
	$sub  = 'h2' === $top ? 'h3' : 'h4';
	$html = '';

	foreach ( preg_split( '/\R\s*\R/u', trim( $value ) ) ?: array() as $block ) {
		// Baslik yalnizca kendi satiridir: "## Baslik" ardindan bos satir
		// birakilmadan yazilan metin basliga katilmaz, paragraf/liste olur.
		$rest = array();

		foreach ( preg_split( '/\R/u', trim( $block ) ) ?: array() as $line ) {
			if ( preg_match( '/^\s*(#{2,3})\s+(\S.*)$/u', $line, $m ) ) {
				$html .= kr_rich_lines( $rest );
				$rest  = array();
				$tag   = '##' === $m[1] ? $top : $sub;
				$html .= sprintf( '<%1$s>%2$s</%1$s>', $tag, kr_inline_html( trim( $m[2] ) ) );
				continue;
			}

			$rest[] = $line;
		}

		$html .= kr_rich_lines( $rest );
	}

	return wp_kses(
		$html,
		array(
			'p'      => array(),
			'br'     => array(),
			'h2'     => array(),
			'h3'     => array(),
			'h4'     => array(),
			'ul'     => array(),
			'li'     => array(),
			'a'      => array( 'href' => true ),
		)
	);
}

/*
 * Otomatik arama aciklamasi ve llms metni panel alanindan geliyorsa yazim
 * isaretleri atilir (eklenti: nwcs_seo_field_text).
 */
add_filter( 'nwcs_seo_field_text', 'kr_seo_field_text', 10, 1 );
function kr_seo_field_text( $text ) {
	return is_string( $text ) ? kr_strip_inline( $text ) : $text;
}

/* ====================================================================== *
 * Rehber sayfalari (WordPress sayfasi; kavakkeresteci 10.11.2026 yolu)
 * ====================================================================== */

/**
 * Sayfa uzun metinli rehber/makale sayfasi mi (Article semasi alan sayfa).
 */
function kr_is_article_page( $post = null ): bool {
	$post = get_post( $post );

	return $post instanceof WP_Post && ! kr_current_product_key() && kr_seo_page_is_article( false, $post );
}

/**
 * Rehber dizini: adresi /rehber/ olan sayfa (ust sayfa). Kimligi; yoksa 0.
 */
function kr_guide_root_id(): int {
	$root = get_page_by_path( 'rehber' );

	return ( $root instanceof WP_Post && 'publish' === $root->post_status ) ? (int) $root->ID : 0;
}

/**
 * Bir ust sayfanin yayindaki alt sayfalari (menu sirasi, sonra baslik).
 *
 * @return WP_Post[]
 */
function kr_child_pages( int $parent ): array {
	if ( $parent <= 0 ) {
		return array();
	}

	return get_pages(
		array(
			'parent'      => $parent,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
}

/**
 * Sayfanin kisa ozeti: elle yazilan ozet ya da ilk paragraf (180 karakter).
 * Tarih satiri ("Son güncelleme: ...") ozet sayilmaz; "Kısa cevap:" gibi
 * paragraf etiketi atilir.
 */
function kr_page_summary( WP_Post $page ): string {
	$text = '' !== trim( $page->post_excerpt ) ? $page->post_excerpt : '';

	if ( '' === $text && preg_match_all( '~<p[^>]*>(.*?)</p>~is', (string) $page->post_content, $m ) ) {
		foreach ( $m[1] as $paragraph ) {
			$plain = trim( wp_strip_all_tags( strip_shortcodes( $paragraph ) ) );

			if ( '' !== $plain && 0 !== mb_stripos( $plain, 'Son güncelleme' ) ) {
				$text = $paragraph;
				break;
			}
		}
	}

	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
	$text = (string) preg_replace( '/^(Kısa cevap|Kısaca|Özet)\s*:\s*/iu', '', $text );

	return mb_strlen( $text ) > 180 ? rtrim( mb_substr( $text, 0, 177 ) ) . '…' : $text;
}

/*
 * llms.txt "Rehberler": kavakkeresteci rehberlerini kendi mekanizmasi
 * (inc/rehber.php, "## Rehber" bolumu) zaten listeliyor; eklentinin listesi
 * ayni sayfalari ikinci kez yazmasin. Kavak'ta listede olmayan sayfalar
 * (ornegin /rehber/ dizini) kalir.
 */
add_filter( 'nwcs_seo_llms_article_pages', 'kr_llms_article_pages' );
function kr_llms_article_pages( array $pages ): array {
	if ( ! function_exists( 'kk_rehber_items' ) ) {
		return $pages;
	}

	$own = array_map( static fn( array $item ): string => (string) ( $item['slug'] ?? '' ), kk_rehber_items() );

	return array_values( array_filter( $pages, static fn( $page ): bool => $page instanceof WP_Post && ! in_array( $page->post_name, $own, true ) ) );
}

/**
 * Rehber sayfasindaki soru-cevaplar: "Sık sorulan sorular" H2'sinden sonra
 * (bir sonraki H2'ye kadar) her H3 soru, onu izleyen metin cevap. Yalnizca
 * sayfada gorunen, sorusu ve cevabi dolu satirlar; "[FİRMA ONAYI" iceren
 * satir atlanir (yayina hazir degil).
 *
 * @return array<int, array{question:string, answer:string}>
 */
function kr_guide_faq( WP_Post $post ): array {
	$html = (string) $post->post_content;

	if ( ! preg_match( '~<h2[^>]*>\s*(?:<[^>]+>\s*)*s[ıi]k sorulan sorular.*?</h2>(.*?)(?=<h2[\s>]|$)~isu', $html, $m ) ) {
		return array();
	}

	$items = array();
	$parts = preg_split( '~<h3[^>]*>(.*?)</h3>~is', $m[1], -1, PREG_SPLIT_DELIM_CAPTURE );

	for ( $i = 1; $i < count( $parts ); $i += 2 ) {
		$clean    = static fn( string $s ): string => trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( strip_shortcodes( preg_replace( array( '/<!--.*?-->/s', '~</(p|li|td|th|div)>|<br\s*/?>~i' ), array( '', '$0 ' ), $s ) ) ), ENT_QUOTES, 'UTF-8' ) ) );
		$question = $clean( (string) $parts[ $i ] );
		$answer   = $clean( (string) ( $parts[ $i + 1 ] ?? '' ) );

		if ( '' === $question || '' === $answer || false !== mb_stripos( $question . ' ' . $answer, 'FİRMA ONAYI' ) ) {
			continue;
		}

		$items[] = array(
			'question' => $question,
			'answer'   => $answer,
		);
	}

	return $items;
}

/*
 * Rehber sorulari FAQPage olarak (ayni @graph; sayfa dugumu WebPage + FAQPage).
 * Eklentinin nwcs_seo_page_faq suzgeci makale sayfalarinda calismadigi icin
 * kr_product_faq_graph ile ayni yol.
 */
add_filter( 'nwcs_seo_graph', 'kr_guide_faq_graph', 11, 2 );
function kr_guide_faq_graph( array $graph, array $context ): array {
	if ( ! is_page() || ! kr_is_article_page( get_queried_object() ) ) {
		return $graph;
	}

	$faq = kr_guide_faq( get_queried_object() );

	if ( ! $faq ) {
		return $graph;
	}

	foreach ( $graph as $i => $node ) {
		$types = (array) ( $node['@type'] ?? array() );

		if ( ! str_ends_with( (string) ( $node['@id'] ?? '' ), '#webpage' ) || in_array( 'FAQPage', $types, true ) ) {
			continue;
		}

		$graph[ $i ]['@type']      = array_values( array_unique( array_merge( $types, array( 'FAQPage' ) ) ) );
		$graph[ $i ]['mainEntity'] = array_map(
			static fn( array $qa ): array => array(
				'@type'          => 'Question',
				'name'           => $qa['question'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $qa['answer'],
				),
			),
			$faq
		);
		break;
	}

	return $graph;
}

/*
 * Tablolar dar ekranda yatay kaysin: sayfa metnindeki her <table> bir
 * kaydirma kutusuna alinir (yalnizca on yuzde, sayfa icerigi).
 */
add_filter( 'the_content', 'kr_wrap_tables', 20 );
function kr_wrap_tables( string $content ): string {
	if ( is_admin() || false === stripos( $content, '<table' ) ) {
		return $content;
	}

	return (string) preg_replace( '~(<table\b(?![^>]*kr-m3__table).*?</table>)~is', '<div class="kr-table-scroll">$1</div>', $content );
}

/*
 * [kr_m3_hesap]: kereste m3 hesaplayicisi. Betik yalnizca kisa kodun
 * bulundugu sayfada yuklenir.
 */
add_shortcode( 'kr_m3_hesap', 'kr_m3_shortcode' );
function kr_m3_shortcode(): string {
	// llms-full.txt: arayuz metni (etiketler, tablo basliklari) yerine formul.
	if ( function_exists( 'nwcs_llms_full_rendering' ) && nwcs_llms_full_rendering() ) {
		return '<p>Hesap formülü: kalınlık (m) × genişlik (m) × boy (m) × adet = m³.</p>';
	}

	ob_start();
	get_template_part( 'template-parts/m3-calculator' );

	return (string) ob_get_clean();
}

add_action( 'wp_enqueue_scripts', 'kr_m3_assets', 15 );
function kr_m3_assets(): void {
	$post = get_post();

	if ( ! is_singular() || ! $post instanceof WP_Post || ! has_shortcode( (string) $post->post_content, 'kr_m3_hesap' ) ) {
		return;
	}

	$file = 'assets/m3-calculator.js';
	$ver  = wp_get_theme( get_template() )->get( 'Version' ) . '.' . (int) @filemtime( get_template_directory() . '/' . $file );

	wp_enqueue_script( 'kr-m3', get_template_directory_uri() . '/' . $file, array(), $ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
