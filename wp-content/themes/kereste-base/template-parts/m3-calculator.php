<?php
/**
 * Kereste m3 hesaplayicisi: [kr_m3_hesap] kisa kodu (functions.php).
 * Betik assets/m3-calculator.js; yalnizca kisa kodun oldugu sayfada yuklenir.
 * JavaScript kapaliysa formul metni gorunur (sayfa metnindeki tablo zaten
 * ayni bilgiyi verir). Kaynak: ithalkeresteci rehberi 03b.
 */

defined( 'ABSPATH' ) || exit;

$uid = 'kr-m3-' . wp_unique_id();
?>
<div class="kr-m3" data-kr-m3>
	<noscript><p>Hesaplayıcı için JavaScript gerekir. Formül: kalınlık (m) × genişlik (m) × boy (m) × adet.</p></noscript>
	<form class="kr-m3__form" data-kr-m3-form aria-labelledby="<?php echo esc_attr( $uid ); ?>" hidden>
		<h2 id="<?php echo esc_attr( $uid ); ?>" class="kr-m3__title">Kereste m³ hesaplayıcı</h2>
		<p class="kr-m3__unit">
			<label>Kesit birimi
				<select data-unit>
					<option value="100" selected>cm</option>
					<option value="1000">mm</option>
				</select>
			</label>
			<label>Fire payı (%)
				<input type="text" inputmode="decimal" data-waste value="0" size="4" />
			</label>
		</p>
		<div class="kr-table-scroll">
			<table class="kr-m3__table">
				<thead>
					<tr>
						<th scope="col">Kalınlık</th>
						<th scope="col">Genişlik</th>
						<th scope="col">Boy (m)</th>
						<th scope="col">Adet</th>
						<th scope="col">Hacim (m³)</th>
						<th scope="col">1 m³'te adet</th>
						<th scope="col"><span class="kr-m3__sr">Sil</span></th>
					</tr>
				</thead>
				<tbody data-rows></tbody>
			</table>
		</div>
		<p><button type="button" class="btn btn--sm btn--outline" data-add>Satır ekle</button></p>
		<p class="kr-m3__total" aria-live="polite">
			Toplam: <strong data-total>0</strong> m³
			<span data-total-waste hidden> · fire dahil: <strong data-total-w>0</strong> m³</span>
		</p>
	</form>
	<template data-row-tpl>
		<tr>
			<td><input type="text" inputmode="decimal" data-t aria-label="Kalınlık" value="5" /></td>
			<td><input type="text" inputmode="decimal" data-w aria-label="Genişlik" value="10" /></td>
			<td><input type="text" inputmode="decimal" data-l aria-label="Boy (metre)" value="4" /></td>
			<td><input type="text" inputmode="numeric" data-n aria-label="Adet" value="1" /></td>
			<td data-vol>0</td>
			<td data-per>–</td>
			<td><button type="button" class="btn btn--sm btn--outline" data-del aria-label="Satırı sil">×</button></td>
		</tr>
	</template>
</div>
