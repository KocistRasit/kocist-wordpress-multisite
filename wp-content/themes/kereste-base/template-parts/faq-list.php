<?php
/**
 * Sik sorulan sorular listesi (acilir kapanir). SSS sayfasi, ana sayfa ve
 * urun sayfalari ayni parcayi kullanir.
 *
 * $args['limit']:     kac soru (0 = hepsi).
 * $args['heading']:   soru basliginin duzeyi: 'h2' (SSS sayfasi, H1'in hemen
 *                     alti) ya da 'h3' (H2 baslikli bir bolumun icinde).
 * $args['page'], $args['component'], $args['field']: sorularin kaynagi;
 *                     varsayilan SSS sayfasi (faq.items.rows).
 *
 * Soru, <summary> icinde gercek baslik (HTML: summary bir baslik ogesi
 * alabilir). Acilir kapanir davranis tarayicinin <details> ogesinden gelir;
 * JavaScript yok. Yalnizca sorusu ve cevabi dolu satirlar gorunur: arama
 * motorlarina verilen FAQPage verisiyle ayni kural.
 */

defined( 'ABSPATH' ) || exit;

$page      = (string) ( $args['page'] ?? 'faq' );
$component = (string) ( $args['component'] ?? 'items' );
$field     = (string) ( $args['field'] ?? 'rows' );
$heading   = in_array( $args['heading'] ?? 'h3', array( 'h2', 'h3', 'h4' ), true ) ? $args['heading'] : 'h3';
$limit     = (int) ( $args['limit'] ?? 0 );

$items = array();

foreach ( nwcs_rows( $page, $component, $field ) as $index => $row ) {
	$question = trim( (string) ( $row['question'] ?? '' ) );
	$answer   = trim( (string) ( $row['answer'] ?? '' ) );

	if ( '' !== $question && '' !== $answer ) {
		$items[] = array( 'question' => $question, 'answer' => $answer, 'row' => (int) $index );
	}
}

if ( $limit > 0 ) {
	$items = array_slice( $items, 0, $limit );
}

if ( ! $items ) {
	return;
}
?>
<div class="border-t-2 border-ink" <?php nwcs_edit_attr( $page, $component, $field ); ?>>
	<?php foreach ( $items as $item ) : ?>
		<details class="faq border-b border-line">
			<summary class="flex items-center justify-between gap-6 py-5">
				<<?php echo $heading; // phpcs:ignore WordPress.Security.EscapingOutput -- izinli listeden ?> class="font-slab text-[1.3rem] font-bold leading-snug" <?php nwcs_edit_attr( $page, $component, $field, $item['row'], 'question' ); ?>><?php echo esc_html( $item['question'] ); ?></<?php echo $heading; // phpcs:ignore WordPress.Security.EscapingOutput ?>>
				<span class="faq__sign stencil shrink-0 text-2xl" aria-hidden="true">+</span>
			</summary>
			<div class="reading pb-6 text-[1.0625rem] leading-relaxed text-muted" <?php nwcs_edit_attr( $page, $component, $field, $item['row'], 'answer' ); ?>>
				<?php echo kr_paragraphs( $item['answer'] ); // phpcs:ignore WordPress.Security.EscapingOutput ?>
			</div>
		</details>
	<?php endforeach; ?>
</div>
