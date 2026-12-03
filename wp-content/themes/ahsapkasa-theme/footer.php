<?php
/**
 * Alt bilgi. Tum sayfalarda aynidir; icerik global.footer bileseninden gelir.
 */

defined( 'ABSPATH' ) || exit;

$menu = ahsapkasa_menu();
?>
</main>

<footer class="mt-24 bg-night text-bone/85">
	<div class="mx-auto max-w-[76rem] px-6 py-16">

		<div class="grid gap-12 md:grid-cols-[1.4fr_1fr_1fr]">

			<div>
				<p class="font-display text-xl font-semibold text-bone" <?php nwcs_edit_attr( 'global', 'header', 'logo_text' ); ?>>
					<?php echo esc_html( nwcs_field( 'global', 'header', 'logo_text' ) ); ?>
					<span class="font-normal text-bone/60" <?php nwcs_edit_attr( 'global', 'header', 'logo_sub' ); ?>><?php echo esc_html( nwcs_field( 'global', 'header', 'logo_sub' ) ); ?></span>
				</p>
				<p class="reading mt-4 text-base/relaxed text-bone/70" <?php nwcs_edit_attr( 'global', 'footer', 'tagline' ); ?>>
					<?php echo esc_html( nwcs_field( 'global', 'footer', 'tagline' ) ); ?>
				</p>

				<p class="mt-8 text-sm text-bone/60">
					<span <?php nwcs_edit_attr( 'global', 'footer', 'external_note' ); ?>><?php echo esc_html( nwcs_field( 'global', 'footer', 'external_note' ) ); ?></span>
					<a href="<?php echo esc_url( ahsapkasa_link( nwcs_field( 'global', 'footer', 'external_url' ) ) ); ?>"
						class="border-b border-timber/60 pb-0.5 font-display text-timber-soft transition-colors hover:border-timber-soft hover:text-bone"
						<?php nwcs_edit_attr( 'global', 'footer', 'external_label' ); ?>>
						<?php echo esc_html( nwcs_field( 'global', 'footer', 'external_label' ) ); ?>
					</a>
				</p>
			</div>

			<div>
				<p class="font-display text-sm font-semibold tracking-[0.12em] text-bone/55" <?php nwcs_edit_attr( 'global', 'footer', 'nav_title' ); ?>>
					<?php echo esc_html( nwcs_field( 'global', 'footer', 'nav_title' ) ); ?>
				</p>
				<ul class="mt-5 space-y-3">
					<?php foreach ( $menu as $index => $item ) : ?>
						<li>
							<a href="<?php echo esc_url( ahsapkasa_link( $item['url'] ?? '' ) ); ?>"
								class="font-display text-base text-bone/80 transition-colors hover:text-bone"
								<?php nwcs_edit_attr( 'global', 'header', 'menu', $index, 'label' ); ?>>
								<?php echo esc_html( $item['label'] ?? '' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<p class="font-display text-sm font-semibold tracking-[0.12em] text-bone/55" <?php nwcs_edit_attr( 'global', 'footer', 'contact_title' ); ?>><?php echo esc_html( nwcs_field( 'global', 'footer', 'contact_title' ) ); ?></p>
				<ul class="mt-5 space-y-3 text-base">
					<li>
						<a href="<?php echo esc_url( ahsapkasa_link( nwcs_field( 'global', 'footer', 'phone_url' ) ) ); ?>"
							class="font-display text-bone transition-colors hover:text-timber-soft"
							<?php nwcs_edit_attr( 'global', 'footer', 'phone_label' ); ?>>
							<?php echo esc_html( nwcs_field( 'global', 'footer', 'phone_label' ) ); ?>
						</a>
					</li>
					<?php if ( '' !== trim( (string) nwcs_field( 'global', 'footer', 'mobile_label' ) ) ) : ?>
						<li>
							<a href="<?php echo esc_url( ahsapkasa_link( nwcs_field( 'global', 'footer', 'mobile_url' ) ) ); ?>"
								class="font-display text-bone transition-colors hover:text-timber-soft"
								<?php nwcs_edit_attr( 'global', 'footer', 'mobile_label' ); ?>>
								<?php echo esc_html( nwcs_field( 'global', 'footer', 'mobile_label' ) ); ?>
							</a>
						</li>
					<?php endif; ?>
					<li>
						<a href="<?php echo esc_url( ahsapkasa_link( nwcs_field( 'global', 'footer', 'email_url' ) ) ); ?>"
							class="font-display text-bone/80 transition-colors hover:text-timber-soft"
							<?php nwcs_edit_attr( 'global', 'footer', 'email_label' ); ?>>
							<?php echo esc_html( nwcs_field( 'global', 'footer', 'email_label' ) ); ?>
						</a>
					</li>
					<li class="pt-2 text-base/relaxed text-bone/65" <?php nwcs_edit_attr( 'global', 'footer', 'address' ); ?>>
						<?php echo ahsapkasa_multiline( nwcs_field( 'global', 'footer', 'address' ) ); // phpcs:ignore WordPress.Security.EscapingOutput ?>
					</li>
				</ul>
			</div>
		</div>

		<div class="mt-14 flex flex-col gap-2 border-t border-bone/12 pt-6 text-sm text-bone/51 sm:flex-row sm:items-center sm:justify-between">
			<p <?php nwcs_edit_attr( 'global', 'footer', 'copyright' ); ?>>
				© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( nwcs_field( 'global', 'footer', 'copyright' ) ); ?>. <span <?php nwcs_edit_attr( 'global', 'footer', 'rights_text' ); ?>><?php echo esc_html( nwcs_field( 'global', 'footer', 'rights_text' ) ); ?></span>
			</p>
			<p class="font-display tracking-[0.1em]" <?php nwcs_edit_attr( 'global', 'footer', 'domain_label' ); ?>><?php echo esc_html( nwcs_field( 'global', 'footer', 'domain_label' ) ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
