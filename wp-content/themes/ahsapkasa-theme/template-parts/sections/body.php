<?php
/**
 * Ana sayfa govde metni: ara baslik (H2) + metin bloklari, iki sutunlu
 * kutular. Bloklarin hepsi bossa bolum hic basilmaz (cikti degismez).
 * Metinde [yazi](/adres/) satir ici baglanti olur.
 */

defined( 'ABSPATH' ) || exit;

$body_blocks = array_filter(
	(array) nwcs_rows( 'home', 'body', 'blocks' ),
	static fn( $row ): bool => '' !== trim( (string) ( $row['title'] ?? '' ) ) || '' !== trim( (string) ( $row['text'] ?? '' ) )
);

if ( ! $body_blocks ) {
	return;
}
?>
<section class="mx-auto max-w-[76rem] px-6 pt-10 md:pt-14">
	<div class="mx-auto grid max-w-[66rem] gap-6 md:grid-cols-2 md:gap-8">
		<?php foreach ( $body_blocks as $body_index => $body_block ) : ?>
			<div class="panel flex h-full flex-col p-7 md:p-9">
				<?php if ( '' !== trim( (string) ( $body_block['title'] ?? '' ) ) ) : ?>
					<h2 class="font-display text-xl font-semibold md:text-2xl" <?php nwcs_edit_attr( 'home', 'body', 'blocks', $body_index, 'title' ); ?>>
						<?php echo esc_html( $body_block['title'] ); ?>
					</h2>
				<?php endif; ?>

				<div class="rich-text mt-4 text-[1.0625rem] leading-[1.7] text-ink/80" <?php nwcs_edit_attr( 'home', 'body', 'blocks', $body_index, 'text' ); ?>>
					<?php echo ahsapkasa_paragraphs( (string) ( $body_block['text'] ?? '' ), true ); // phpcs:ignore WordPress.Security.EscapingOutput -- kacisli. ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
