<?php
/**
 * Rehber gezinmesi (page.php, sayfa metninin altinda):
 * - /rehber/ ust sayfasinda alt sayfalarin listesi (baslik + kisa ozet).
 * - /rehber/ altindaki bir sayfada "Diger rehberler" (kardes sayfalar).
 * Yalnizca adresi /rehber/ olan ust sayfaya bagli sayfalarda calisir; alt
 * sayfasi olmayan (rehberleri kok adreste duran) sitelerde hicbir sey basmaz.
 */

defined( 'ABSPATH' ) || exit;

$page = $args['page'] ?? null;
$root = kr_guide_root_id();

if ( ! $page instanceof WP_Post || ! $root ) {
	return;
}

if ( (int) $page->ID === $root ) {
	$items = kr_child_pages( $root );
	$title = '';
} elseif ( (int) $page->post_parent === $root ) {
	$items = array_values( array_filter( kr_child_pages( $root ), static fn( WP_Post $p ): bool => (int) $p->ID !== (int) $page->ID ) );
	$title = 'Diğer rehberler';
} else {
	return;
}

if ( ! $items ) {
	return;
}
?>
<section class="mt-14 max-w-[48rem]" <?php echo $title ? 'aria-labelledby="diger-rehberler"' : 'aria-label="Rehberler"'; ?>>
	<?php if ( $title ) : ?>
		<h2 id="diger-rehberler" class="text-[1.85rem]"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>
	<ul class="mt-4 border-t-2 border-ink">
		<?php foreach ( $items as $item ) : ?>
			<?php $summary = $title ? '' : kr_page_summary( $item ); ?>
			<li class="border-b border-line py-4">
				<a href="<?php echo esc_url( get_permalink( $item ) ); ?>" class="font-slab text-[1.3rem] font-bold leading-snug"><?php echo esc_html( get_the_title( $item ) ); ?></a>
				<?php if ( '' !== $summary ) : ?>
					<p class="mt-1 text-muted"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
