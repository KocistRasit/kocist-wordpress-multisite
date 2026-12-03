<?php
/**
 * Ana firma baglantilari: Kavak Keresteci, Koçist Orman Ürünleri'nin grup
 * markasidir. Alt bilgide telif satirinin altinda marka satiri, Hakkimizda
 * sayfasinda ana firmayi anlatan kisa paragraf.
 *
 * - Metinler kodda: panel metni (nwcs_content) degismez, dagitimla yayina cikar.
 * - Baglantilar dogal (nofollow/sponsored yok); ayni pencerede acilir.
 * - Ana temadaki (kereste-base) kr_footer_note ve kr_about_story_after
 *   kancalarina baglanir; o kancalar dinleyen yoksa bos gecer.
 */

defined( 'ABSPATH' ) || exit;

const KK_PARENT_URL = 'https://kocist.com.tr/';

// Alt bilgi: tum sayfalarda tek satir, marka adiyla (baglantisiz).
add_action(
	'kr_footer_note',
	static function (): void {
		// Baglantisiz: ayni sayfadaki "Kardeş sitelerimiz" listesi zaten
		// https://kocist.com.tr'ye "Koçist Orman Ürünleri" metniyle bagliyor;
		// ikinci, ayni hedef ve ayni metinli site geneli baglanti bir sey katmaz.
		echo '<p class="mt-2 text-sm text-paper/50">Kavak Keresteci, Koçist Orman Ürünleri markasıdır.</p>' . "\n";
	}
);

// Hakkimizda: ana firma paragrafi, tek baglanti.
add_action(
	'kr_about_story_after',
	static function (): void {
		printf(
			'<p>Kavak Keresteci, Çatalca’da kereste, ambalaj ve ahşap dekorasyon ürünleri hazırlayan Koçist Orman Ürünleri’nin grup markalarından biridir. Palet, sandık ve takoz gibi ihracata giden ürünlerde ISPM-15 ısıl işlemi grubun kendi fırınında yapılır; damgada TR-1080-HT kodu yer alır. Grubun diğer ürün gruplarına ve belgelerine <a href="%s">Koçist Orman Ürünleri’nin kurumsal sitesinden</a> ulaşabilirsiniz.</p>' . "\n",
			esc_url( KK_PARENT_URL )
		);
	}
);
