<?php
/**
 * Sayfa yonlendiricisi: adres manifestte 'template' => 'product' isaretli
 * bir sayfaya denk geliyorsa urun sablonu; degilse sade duzen.
 */

defined( 'ABSPATH' ) || exit;

$product_key = kr_current_product_key();

get_header();

if ( $product_key ) {
	get_template_part( 'template-parts/product-page', null, array( 'key' => $product_key ) );
} else {
	while ( have_posts() ) :
		the_post();
		?>
		<article class="mx-auto max-w-[78rem] px-5 pt-12 md:px-8 md:pt-16">
			<h1 class="text-[2.75rem] md:text-[4rem]" <?php kr_post_attr( (int) get_the_ID() ); ?>><?php the_title(); ?></h1>
			<?php if ( kr_is_article_page() && false === stripos( (string) get_post()->post_content, 'Son güncelleme' ) ) : ?>
				<?php
				// Rehber/makale: guncelleme tarihi sayfada da (Article dateModified ile ayni
				// kaynak). Metin kendi tarih satirini tasiyorsa (kavakkeresteci rehberleri,
				// inc/rehber.php) ikinci satir basilmaz.
				?>
				<p class="mt-3 text-sm text-muted">Son güncelleme: <time datetime="<?php echo esc_attr( get_the_modified_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'j F Y' ) ); ?></time></p>
			<?php endif; ?>
			<div class="reading mt-6 text-lg" <?php kr_post_attr( (int) get_the_ID() ); ?>><?php the_content(); ?></div>
			<?php get_template_part( 'template-parts/guide-list', null, array( 'page' => get_post() ) ); ?>
		</article>
		<?php
	endwhile;
}

get_footer();
