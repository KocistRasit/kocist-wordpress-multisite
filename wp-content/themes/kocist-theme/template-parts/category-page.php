<?php
/**
 * Kategori sayfalari (inc/catalog.php):
 *   /kategoriler/                    tum gruplar, her birinin alt kategorileri
 *   /kategoriler/<grup>/             grubun urunleri
 *   /kategoriler/<grup>/<kategori>/  tek kategorinin urunleri
 *
 * Grup ve kategori sayfalarinda solda grubun kategori listesi, sagda urunler.
 * Urunlerin altinda sayfanin kendi sorulari (#sss): kategoride havuzdan, grupta
 * panelden (grp-<grup> 'faq'); bossa bolum yok.
 * Gorunum assets/css/category.css.
 *
 * @var array $args { group: ?array, sub: ?array }
 */

defined( 'ABSPATH' ) || exit;

$group  = $args['group'] ?? null;
$sub    = $args['sub'] ?? null;
$groups = kocist_catalog_groups();
$counts = kocist_catalog_counts();

$quote_url = kocist_link( '#teklif' );

// Panelde bu kategori ya da grup icin ayri sayfa varsa (kat-<slug>, grp-<slug>).
$page_key = $group ? kocist_catalog_page_key( $group['slug'], $sub['slug'] ?? '' ) : '';
$lead     = $page_key ? trim( (string) nwcs_field( $page_key, 'head', 'lead' ) ) : '';
// Kategori eki (inc/main-pages.php): kodda yazilan giris metni paneldekinin yerine gecer.
// Grup sayfasinin eki 'grp-<grup>' anahtariyla okunur; ek yoksa null, eski yol.
$sub_slug  = (string) ( $args['sub']['slug'] ?? '' );
$extra_key = $sub ? $sub_slug : ( $group ? 'grp-' . $group['slug'] : '' );
$lead      = trim( (string) ( kocist_page_extra( $extra_key, 'lead' ) ?? $lead ) );

get_header();

if ( ! $group ) :
	?>
	<div class="k-pagehead">
		<div class="k-wrap">
			<?php kocist_the_trail( kocist_catalog_trail(), 'k-crumbs--on-dark' ); ?>
			<h1 class="k-pagehead__title" <?php nwcs_edit_attr( 'kategoriler', 'index', 'title' ); ?>><?php echo esc_html( nwcs_field( 'kategoriler', 'index', 'title' ) ); ?></h1>
			<p class="k-pagehead__sub" <?php nwcs_edit_attr( 'kategoriler', 'index', 'lead' ); ?>>
				<?php echo esc_html( kocist_text( 'kategoriler', 'index', 'lead', kocist_catalog_index_vars() ) ); ?>
			</p>
		</div>
	</div>

	<section class="k-section">
		<div class="k-wrap">
			<div class="k-shelf">
				<?php foreach ( $groups as $item ) : ?>
					<?php
					$item_count = (int) ( $counts[ $item['slug'] ][''] ?? 0 );
					$image_row  = kocist_catalog_group_image_row( $item['slug'] );
					?>
					<article class="k-shelf__row">
						<?php // Grup fotografi ana sayfadaki "Urun gruplari" kartindan gelir; tiklaninca o satir acilir. ?>
						<a class="k-shelf__media" href="<?php echo esc_url( $item['url'] ); ?>" tabindex="-1" aria-hidden="true" <?php if ( $image_row >= 0 ) { nwcs_edit_attr( 'home', 'catalog', 'items', $image_row, 'image' ); } ?>>
							<?php echo kocist_image_tag( $item['image'], 'k-shelf__img', $item['name'] ); // phpcs:ignore WordPress.Security.EscapingOutput ?>
						</a>

						<div class="k-shelf__body">
							<h2 class="k-shelf__title" <?php nwcs_edit_attr( 'global', 'header', 'menu', $item['menu_row'], 'label' ); ?>>
								<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['name'] ); ?></a>
							</h2>
							<p class="k-shelf__meta" <?php nwcs_edit_attr( 'kategoriler', 'texts', $item_count ? 'meta_subs_products' : 'meta_subs' ); ?>>
								<?php echo esc_html( kocist_text( 'kategoriler', 'texts', $item_count ? 'meta_subs_products' : 'meta_subs', array( 'kategori' => count( $item['subs'] ), 'urun' => $item_count ) ) ); ?>
							</p>

							<ul class="k-shelf__subs">
								<?php foreach ( $item['subs'] as $sub_item ) : ?>
									<li><a href="<?php echo esc_url( $sub_item['url'] ); ?>" <?php kocist_sub_edit_attr( $sub_item ); ?>><?php echo esc_html( $sub_item['name'] ); ?></a></li>
								<?php endforeach; ?>
							</ul>

							<a class="k-shelf__all" href="<?php echo esc_url( $item['url'] ); ?>" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'group_all' ); ?>>
								<?php echo esc_html( kocist_text( 'kategoriler', 'texts', 'group_all', array( 'grup' => $item['name'] ) ) ); ?>
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
									<path d="M3 8h9.5M8.5 4l4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
								</svg>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
else :
	$products = kocist_catalog_products_in( $group['slug'], $sub['slug'] ?? '' );
	// Ana sayfanin basligi kategori adindan genis olabilir ('heading', inc/main-pages.php).
	// Grup sayfasinda 'grp-<grup>' 'heading' eki; menude ve yan listede grup adi kalir.
	$title    = kocist_no_epal_on( $sub_slug, (string) ( $sub['heading'] ?? $sub['name'] ?? ( kocist_page_extra( $extra_key, 'heading' ) ?? $group['name'] ) ) );
	?>
	<div class="k-pagehead k-pagehead--browse">
		<div class="k-wrap">
			<?php kocist_the_trail( kocist_catalog_trail( $group['slug'], $sub['slug'] ?? '' ), 'k-crumbs--on-dark' ); ?>
			<?php
			// Baslik menudeki addir; tiklaninca menudeki satir acilir.
			$title_edit = $sub ? $sub['edit'] + array( 3 => null, 4 => '' ) : array( 'global', 'header', 'menu', $group['menu_row'], 'label' );

			// Alt metin: sayfaya ozel yazildiysa o, yoksa ortak metin. Sayfanin
			// kendi alani varsa tiklama oraya gider: orada yazilan metin ortak
			// metnin yerine gecer.
			if ( '' === $lead ) {
				$lead_field = $products ? 'lead_products' : ( $sub ? 'lead_sub_empty' : 'lead_group_empty' );
				$lead       = kocist_text( 'kategoriler', 'texts', $lead_field, array( 'urun' => count( $products ), 'grup' => $group['name'], 'kategori' => count( $group['subs'] ) ) );
				$lead_edit  = $page_key ? array( $page_key, 'head', 'lead' ) : array( 'kategoriler', 'texts', $lead_field );
			} else {
				$lead_edit = array( $page_key, 'head', 'lead' );
			}
			?>
			<h1 class="k-pagehead__title" <?php nwcs_edit_attr( $title_edit[0], $title_edit[1], $title_edit[2], $title_edit[3], $title_edit[4] ); ?>><?php echo esc_html( $title ); ?></h1>
			<p class="k-pagehead__sub" <?php nwcs_edit_attr( $lead_edit[0], $lead_edit[1], $lead_edit[2] ); ?>><?php echo esc_html( kocist_no_epal_on( $sub_slug, $lead ) ); ?></p>
			<?php if ( function_exists( 'kocist_pelet_group_guide_link' ) ) { kocist_pelet_group_guide_link( $group['slug'], $sub['slug'] ?? '' ); } ?>
		</div>
	</div>

	<?php
	/*
	 * Kategori listesi solda, urunler sagda. Grubun tum kategorileri tek
	 * sutunda: 24 kategorili Hirdavat'ta bile satir satir okunur. Bos
	 * kategoriler soluk; secili olanin solunda yesil cizgi. Dar ekranda liste
	 * "Kategori: ..." basligiyla acilir kapanir (details).
	 */
	$group_total = (int) ( $counts[ $group['slug'] ][''] ?? 0 );
	$all_label   = nwcs_field( 'kategoriler', 'texts', 'all_label' );
	$current_row = $sub ? $sub['name'] : $all_label;
	?>
	<section class="k-section k-section--tight">
		<div class="k-wrap k-browse">
			<aside class="k-browse__side">
				<details class="k-cats" data-k-cats open>
					<summary class="k-cats__summary">
						<span class="k-cats__summary-label" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'category_label' ); ?>><?php echo esc_html( nwcs_field( 'kategoriler', 'texts', 'category_label' ) ); ?></span>
						<span class="k-cats__summary-value" <?php $sub ? kocist_sub_edit_attr( $sub ) : nwcs_edit_attr( 'kategoriler', 'texts', 'all_label' ); ?>><?php echo esc_html( $current_row ); ?></span>
						<svg class="k-cats__chevron" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" /></svg>
					</summary>

					<nav aria-label="<?php echo esc_attr( $group['name'] . ' kategorileri' ); ?>">
						<p class="k-cats__group" <?php nwcs_edit_attr( 'global', 'header', 'menu', $group['menu_row'], 'label' ); ?>><?php echo esc_html( $group['name'] ); ?></p>
						<ul class="k-cats__list">
							<li>
								<a class="k-cats__link<?php echo $sub ? '' : ' is-current'; ?>" href="<?php echo esc_url( $group['url'] ); ?>" <?php echo $sub ? '' : 'aria-current="page"'; ?>>
									<span <?php nwcs_edit_attr( 'kategoriler', 'texts', 'all_label' ); ?>><?php echo esc_html( $all_label ); ?></span>
									<?php if ( $group_total ) : ?>
										<span class="k-cats__count"><?php echo (int) $group_total; ?></span>
									<?php endif; ?>
								</a>
							</li>
							<?php foreach ( $group['subs'] as $sub_item ) : ?>
								<?php
								$is_here   = $sub && $sub['slug'] === $sub_item['slug'];
								$sub_count = (int) ( $counts[ $group['slug'] ][ $sub_item['slug'] ] ?? 0 );
								?>
								<li>
									<a class="k-cats__link<?php echo $is_here ? ' is-current' : ''; ?><?php echo $sub_count ? '' : ' is-empty'; ?>" href="<?php echo esc_url( $sub_item['url'] ); ?>" <?php echo $is_here ? 'aria-current="page"' : ''; ?>>
										<span <?php kocist_sub_edit_attr( $sub_item ); ?>><?php echo esc_html( $sub_item['name'] ); ?></span>
										<?php if ( $sub_count ) : ?>
											<span class="k-cats__count"><?php echo (int) $sub_count; ?></span>
										<?php endif; ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php $others = array_filter( $groups, static fn( array $item ): bool => $item['slug'] !== $group['slug'] ); ?>
						<?php if ( $others ) : ?>
							<p class="k-cats__group k-cats__group--others" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'others_title' ); ?>><?php echo esc_html( nwcs_field( 'kategoriler', 'texts', 'others_title' ) ); ?></p>
							<ul class="k-cats__list k-cats__list--others">
								<?php foreach ( $others as $other ) : ?>
									<li><a class="k-cats__link" href="<?php echo esc_url( $other['url'] ); ?>"><span <?php nwcs_edit_attr( 'global', 'header', 'menu', $other['menu_row'], 'label' ); ?>><?php echo esc_html( $other['name'] ); ?></span></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</nav>
				</details>
				<script>
					// Dar ekranda liste kapali baslar; genis ekranda hep acik.
					( function () {
						var box = document.querySelector( '[data-k-cats]' );
						if ( box && window.matchMedia( '(max-width: 860px)' ).matches ) {
							box.open = false;
						}
					}() );
				</script>
			</aside>

			<div class="k-browse__main">
			<?php kocist_extra_blocks( $extra_key, 'before' ); ?>
			<?php if ( $products ) : ?>
				<ul class="k-plist" <?php if ( $page_key ) { nwcs_edit_attr( $page_key, 'products', 'pool' ); } ?>>
					<?php
					// Kart inc/catalog.php'de (arama sonuclari da ayni karti kullanir);
					// grup sayfasinda kartta urunun kategorisi yazar. Ilk kartin gorseli
					// sayfanin en buyuk ogesi: oncelikli iner.
					foreach ( array_values( $products ) as $index => $product ) {
						kocist_product_card( $product, ! $sub, false, 0 === $index );
					}
					?>
				</ul>
			<?php else : ?>
				<div class="k-empty">
					<h2 class="k-empty__title" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'empty_title' ); ?>>
						<?php echo esc_html( kocist_text( 'kategoriler', 'texts', 'empty_title', array( 'ad' => $title ) ) ); ?>
					</h2>
					<p class="k-empty__text" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'empty_text' ); ?>><?php echo esc_html( nwcs_field( 'kategoriler', 'texts', 'empty_text' ) ); ?></p>
					<div class="k-empty__actions">
						<a class="k-product__btn k-product__btn--primary" href="<?php echo esc_url( $quote_url ); ?>" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'empty_cta' ); ?>><?php echo esc_html( nwcs_field( 'kategoriler', 'texts', 'empty_cta' ) ); ?></a>
						<?php if ( $sub ) : ?>
							<a class="k-product__btn k-product__btn--ghost" href="<?php echo esc_url( $group['url'] ); ?>" <?php nwcs_edit_attr( 'kategoriler', 'texts', 'group_all' ); ?>><?php echo esc_html( kocist_text( 'kategoriler', 'texts', 'group_all', array( 'grup' => $group['name'] ) ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php kocist_extra_blocks( $extra_key, 'after' ); ?>

			<?php
			// Kategorinin govde metni (kat-<slug> 'body'): urunlerin altinda,
			// sorularin ustunde. Iki alan da bossa hicbir sey basilmaz.
			$body_title = ( $sub && $page_key ) ? trim( (string) nwcs_field( $page_key, 'body', 'heading' ) ) : '';
			$body_text  = ( $sub && $page_key ) ? trim( (string) nwcs_field( $page_key, 'body', 'text' ) ) : '';

			if ( '' !== $body_title || '' !== $body_text ) :
				?>
				<section class="k-catfaq k-catbody" aria-label="<?php echo esc_attr( '' !== $body_title ? $body_title : (string) $sub['name'] ); ?>">
					<?php if ( '' !== $body_title ) : ?>
						<h2 class="k-catfaq__title" <?php nwcs_edit_attr( $page_key, 'body', 'heading' ); ?>><?php echo esc_html( $body_title ); ?></h2>
					<?php endif; ?>
					<div class="k-prose k-catbody__text" <?php nwcs_edit_attr( $page_key, 'body', 'text' ); ?>>
						<?php echo kocist_paragraphs( $body_text, '', true ); // phpcs:ignore WordPress.Security.EscapingOutput -- kocist_paragraphs kacisli. ?>
					</div>
				</section>
			<?php endif; ?>

			<?php
			/*
			 * Sorular urunlerin altinda (#sss). Kategori sayfasi: kategorinin
			 * kendi sorulari (Ürün Havuzu -> Kategoriler -> Sık sorulan sorular),
			 * eklenti ayni sorulari FAQPage olarak isaretler. Grup sayfasi: panelde
			 * grp-<grup> sayfasinin 'faq' bileseni (kocist_seo_page_faq). Yalnizca
			 * sorusu ve cevabi dolu satirlar. Urun sayfasindaki "Tüm sorular"
			 * baglantisi #sss'ye gelir. Cizim sections/qa.php.
			 */
			if ( $sub ) {
				$faq_slug = (string) $sub['slug'];
				$faq_rows = function_exists( 'nwcs_cat_faq_public' ) ? nwcs_cat_faq_public( $faq_slug ) : array();
				// Kodda eklenen sorularin baglantisi yalnizca burada (inc/main-pages.php).
				$faq_rows = kocist_faq_with_links( $faq_slug, $faq_rows );
				$faq_attr = static function () use ( $faq_slug ): void {
					nwcs_cat_faq_attr( $faq_slug );
				};
				// Kodda eklenen sorularda [yazi](/adres/) baglanti olabilir (inc/main-pages.php).
				$faq_links = (bool) kocist_page_extra( $faq_slug, 'faq' );
			} else {
				$faq_rows  = kocist_page_faq_rows( $page_key );
				$faq_links = true;
				$faq_attr = static function ( array $row, string $field ) use ( $page_key ): void {
					// Kodda yazilan soru (_row -1): panelde satiri yok.
					if ( (int) $row['_row'] < 0 ) {
						return;
					}
					nwcs_edit_attr( $page_key, 'faq', 'items', (int) $row['_row'], $field );
				};
			}

			kocist_section(
				'qa',
				array(
					'rows'       => $faq_rows,
					'title'      => (string) nwcs_field( 'kategoriler', 'texts', 'faq_title' ),
					'title_edit' => array( 'kategoriler', 'texts', 'faq_title' ),
					'row_attr'   => $faq_attr,
					'links'      => $faq_links,
				)
			);
			?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
