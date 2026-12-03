<?php
/**
 * Hakkimizda: kisa firma metni, fotograf ve ilkeler; doluysa rakamlar,
 * ekip ve belgeler (bos bolum gorunmez). Paragraflarda "## " ara baslik ve
 * [yazi](adres) baglanti yazilabilir (kr_rich_text).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$photo  = nwcs_image( 'about', 'story', 'image', 'large' );
$values = nwcs_rows( 'about', 'values', 'rows' );
$filled = static fn( array $rows, string $need ): array => array_values( array_filter( $rows, static fn( $row ): bool => '' !== trim( (string) ( $row[ $need ] ?? '' ) ) ) );
$facts  = $filled( nwcs_rows( 'about', 'facts', 'rows' ), 'value' );
$team   = $filled( nwcs_rows( 'about', 'team', 'rows' ), 'name' );
$docs   = $filled( nwcs_rows( 'about', 'docs', 'rows' ), 'name' );
?>
<article>
	<?php get_template_part( 'template-parts/page-head', null, array( 'page' => 'about' ) ); ?>

	<div class="mx-auto grid max-w-[78rem] items-start gap-10 px-5 pt-12 md:px-8 md:pt-16 lg:grid-cols-[1fr_1fr] lg:gap-14">
		<div class="shot aspect-[16/10]" <?php nwcs_edit_attr( 'about', 'story', 'image' ); ?>>
			<?php echo kr_image_tag( $photo, '', 'Kereste sevkiyatı', true ); // phpcs:ignore WordPress.Security.EscapingOutput ?>
		</div>

		<div class="reading text-lg leading-relaxed">
			<?php foreach ( array( 'p1', 'p2', 'p3' ) as $key ) :
				$text = trim( (string) nwcs_field( 'about', 'story', $key ) );
				if ( '' === $text ) {
					continue;
				}
				?>
				<div <?php nwcs_edit_attr( 'about', 'story', $key ); ?>><?php echo kr_rich_text( $text ); // phpcs:ignore WordPress.Security.EscapingOutput -- kacirilir ve wp_kses'ten gecer. ?></div>
			<?php endforeach; ?>
			<?php
			// Ana firmanin kurumsal sayfasina tek baglanti; paragraflar zaten
			// kocist.com.tr'ye bagliyorsa basilmaz.
			$story = implode( "\n", array_map( static fn( string $k ): string => (string) nwcs_field( 'about', 'story', $k ), array( 'p1', 'p2', 'p3' ) ) );
			kr_the_parent_link( 'about', 'parent_link', '', $story );
			?>
		</div>
	</div>

	<?php if ( $values ) : ?>
		<ul class="mx-auto mt-16 grid max-w-[78rem] gap-8 px-5 md:mt-20 md:grid-cols-3 md:px-8" <?php nwcs_edit_attr( 'about', 'values', 'rows' ); ?>>
			<?php foreach ( $values as $index => $value ) : ?>
				<li class="border-t-4 border-mark pt-4">
					<h2 class="text-[1.6rem]" <?php nwcs_edit_attr( 'about', 'values', 'rows', (int) $index, 'title' ); ?>><?php echo esc_html( $value['title'] ?? '' ); ?></h2>
					<p class="mt-2 text-muted" <?php nwcs_edit_attr( 'about', 'values', 'rows', (int) $index, 'text' ); ?>><?php echo esc_html( $value['text'] ?? '' ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $facts ) : ?>
		<dl class="mx-auto mt-16 grid max-w-[78rem] gap-8 px-5 sm:grid-cols-2 md:mt-20 md:px-8 lg:grid-cols-4" <?php nwcs_edit_attr( 'about', 'facts', 'rows' ); ?>>
			<?php foreach ( $facts as $fact ) : ?>
				<div class="flex flex-col border-t-4 border-mark pt-4">
					<dt class="text-muted"><?php echo esc_html( $fact['label'] ?? '' ); ?></dt>
					<dd class="font-slab text-[2.25rem] font-bold leading-none order-first mb-2"><?php echo esc_html( $fact['value'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>

	<?php if ( $team ) : ?>
		<section class="mx-auto mt-16 max-w-[78rem] px-5 md:mt-20 md:px-8" aria-labelledby="ekip" <?php nwcs_edit_attr( 'about', 'team', 'rows' ); ?>>
			<h2 id="ekip" class="text-[2.25rem]"><?php echo esc_html( nwcs_field( 'about', 'team', 'title' ) ); ?></h2>
			<ul class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $team as $person ) : ?>
					<li>
						<?php $photo = nwcs_image_by_id( (int) ( $person['image'] ?? 0 ), 'medium_large' ); ?>
						<?php if ( $photo['url'] ) : ?>
							<div class="shot mb-4 aspect-[4/3]"><?php echo kr_image_tag( $photo, '', (string) $person['name'] ); // phpcs:ignore WordPress.Security.EscapingOutput ?></div>
						<?php endif; ?>
						<h3 class="text-[1.4rem]"><?php echo esc_html( $person['name'] ); ?></h3>
						<?php if ( '' !== trim( (string) ( $person['role'] ?? '' ) ) ) : ?>
							<p class="font-semibold text-mark"><?php echo esc_html( $person['role'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== trim( (string) ( $person['note'] ?? '' ) ) ) : ?>
							<p class="mt-1 text-muted"><?php echo esc_html( $person['note'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<?php if ( $docs ) : ?>
		<section class="mx-auto mt-16 max-w-[78rem] px-5 md:mt-20 md:px-8" aria-labelledby="belgeler" <?php nwcs_edit_attr( 'about', 'docs', 'rows' ); ?>>
			<h2 id="belgeler" class="text-[2.25rem]"><?php echo esc_html( nwcs_field( 'about', 'docs', 'title' ) ); ?></h2>
			<ul class="mt-6 border-t-2 border-ink">
				<?php foreach ( $docs as $doc ) : ?>
					<li class="border-b border-line py-4">
						<?php if ( '' !== trim( (string) ( $doc['url'] ?? '' ) ) ) : ?>
							<a href="<?php echo esc_url( kr_link( $doc['url'] ) ); ?>" class="font-semibold"><?php echo esc_html( $doc['name'] ); ?></a>
						<?php else : ?>
							<span class="font-semibold"><?php echo esc_html( $doc['name'] ); ?></span>
						<?php endif; ?>
						<?php $meta = array_filter( array( trim( (string) ( $doc['issuer'] ?? '' ) ), trim( (string) ( $doc['number'] ?? '' ) ) ) ); ?>
						<?php if ( $meta ) : ?>
							<span class="block text-muted"><?php echo esc_html( implode( ' · ', $meta ) ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</article>
<?php
get_footer();
