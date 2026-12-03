<?php
/**
 * Kavak Keresteci rehber sayfalari.
 *
 * Saf dizi dondurur; WordPress fonksiyonu kullanmaz. inc/rehber.php bu
 * sayfalari sitede yoksa olusturur, metni sonradan elle degistirilmemisse
 * gunceller. Metinler bu siteye ozgudur: kocist.com.tr ve istanbulkeresteci.com
 * metinlerinden kopyalanmadi (kopya icerik olmasin).
 *
 * Kural (2026-12-01, site sahibi): sitede fiyat, lira tutari ya da fiyat
 * araligi yazilmaz; tum fiyatlar "teklif al" ile verilir. Sevk: stoklu
 * urunlerde ayni gun, ozel sipariste 1-3 is gunu.
 *
 * Kaynak bilgiler (2026-11-10, kocist.com.tr): standart kavak olculeri (10'luk, 15'lik,
 * 10x5, 10x10, 15x15, ozel imalat), kuru kereste nemi %12-18, kendi ISPM-15
 * isil islem firini (TR-1080-HT), sevkiyat Istanbul ve Trakya. Agacin genel
 * ozellikleri (yogunluk, dayaniklilik sinifi) yaygin teknik kaynaklardan,
 * "yaklasik" diye yazildi.
 *
 * 'faq' bolumu sayfanin sonunda gorunur ve FAQPage isaretine gider.
 * 'updated' sayfada "Son guncelleme" olarak yazar.
 */

return array(
	array(
		'slug'    => 'kavak-kereste-fiyatlari',
		'title'   => 'Kavak Kereste Fiyatları: Metreküp Fiyatı Neye Göre Belirlenir?',
		'excerpt' => 'Kavak kereste metreküp fiyatını ebat, boy, kalite, kurutma, ISPM-15, miktar ve nakliye belirler. 1 m³ kaç adet eder, teklif için hangi bilgiler gerekir?',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Kavak kereste metreküp (m³) üzerinden fiyatlanır; metreküp fiyatını ise ebat, boy, kalite, kurutma, ısıl işlem, miktar ve teslim yeri belirler.</strong> Bu etkenler her siparişte farklı birleştiği için sitede sabit bir fiyat listesi yayımlamıyoruz. Ölçünüzü, adedinizi ve teslim yerinizi gönderdiğinizde size özel yazılı teklif hazırlıyoruz.</p>
<p>Aşağıda fiyatı hangi etkenlerin değiştirdiğini, siparişinizin kaç metreküp ettiğini nasıl hesaplayacağınızı ve teklifi en hızlı nasıl alacağınızı bulacaksınız.</p>

<h2>Kavak kereste metreküp fiyatını ne belirler?</h2>
<ul>
<li><strong>Ebat ve kesit:</strong> 10’luk ve 15’lik tahta, 10 × 5 kereste, 10 × 10 ve 15 × 15 kalas standart ölçülerdir. Listede olmayan bir kesit ek biçme işçiliği ister.</li>
<li><strong>Boy:</strong> Uzun ve düzgün boy tomruktan daha az çıkar; bu yüzden uzun boylu kerestenin metreküp fiyatı yükselebilir.</li>
<li><strong>Kalite sınıfı ve budak:</strong> Budak, çatlak ve lif düzgünlüğü fiyata yansır. Sandık ve palet için ambalajlık kalite yeterlidir; görünen yüzeylerde daha temiz kereste gerekir.</li>
<li><strong>Kuru ya da yaş:</strong> Fırında kurutulmuş kavak (nem yaklaşık %12–18) yaş kavaktan pahalıdır, ama çarpılma ve küflenme riski düşer.</li>
<li><strong>ISPM-15 ısıl işlem:</strong> İhracat ambalajı için ısıl işlem ve TR-1080-HT damgası ek bir işlemdir; teklifte ayrıca belirtilir.</li>
<li><strong>Miktar ve süreklilik:</strong> Toptan ve düzenli alımlarda birim fiyat, birkaç parçalık alıma göre daha avantajlı olur.</li>
<li><strong>Nakliye mesafesi:</strong> Teslim adresi ve yükün hacmi nakliye bedelini belirler; nakliye teklifte ayrı kalem olarak yazılır.</li>
<li><strong>KDV:</strong> Teklifteki tutarlar KDV hariç yazılır, KDV ayrıca eklenir.</li>
</ul>

<h2>Neden sabit fiyat listesi yayımlamıyoruz?</h2>
<p>Kerestenin hammaddesi olan tomruğun fiyatı mevsime, kesim dönemine ve piyasaya göre sık değişir. Sitede yazılı bir rakam birkaç hafta içinde eskir ve sizi yanlış bütçeye yönlendirebilir. Üstelik aynı “10’luk tahta” bile kalınlığına, boyuna, kuruluğuna ve adedine göre farklı fiyatlanır. Bu yüzden fiyatı yalnızca sizin ölçünüze ve miktarınıza göre, o günün koşullarıyla yazılı teklifte veriyoruz.</p>

<h2>Siparişiniz kaç metreküp eder?</h2>
<p>Teklif metreküp üzerinden hazırlandığı için önce siparişinizin hacmini bilmek işinizi kolaylaştırır. Tabloda tahtalarda kalınlık 2 cm, boylar 3 m ve 4 m varsayılmıştır. Sizin kalınlık ve boyunuz farklıysa aynı yöntemle yeniden hesaplayın.</p>
<table>
<thead><tr><th>Ürün (kesit, cm)</th><th>Boy</th><th>1 adet hacmi (m³)</th><th>1 m³’te adet</th></tr></thead>
<tbody>
<tr><td>10’luk tahta (2 × 10)</td><td>4 m</td><td>0,008</td><td>125</td></tr>
<tr><td>15’lik tahta (2 × 15)</td><td>4 m</td><td>0,012</td><td>83</td></tr>
<tr><td>10 × 5 kereste</td><td>3 m</td><td>0,015</td><td>66</td></tr>
<tr><td>10 × 5 kereste</td><td>4 m</td><td>0,020</td><td>50</td></tr>
<tr><td>10 × 10 kalas</td><td>4 m</td><td>0,040</td><td>25</td></tr>
<tr><td>15 × 15 kalas</td><td>3 m</td><td>0,0675</td><td>14</td></tr>
<tr><td>15 × 15 kalas</td><td>4 m</td><td>0,090</td><td>11</td></tr>
</tbody>
</table>
<p>1 adet hacmi = kalınlık × en × boy (metre cinsinden). 1 m³’teki adet aşağı yuvarlanmıştır, çünkü yarım parça satılmaz.</p>

<h2>Hesap örneği: 300 adet 10’luk kavak tahta</h2>
<ol>
<li>Tek tahtanın hacmi: 0,02 m × 0,10 m × 4 m = 0,008 m³.</li>
<li>Toplam hacim: 300 × 0,008 = 2,4 m³.</li>
<li>Teklif isterken “2 × 10 cm, 4 m, 300 adet (2,4 m³)” yazmanız yeterli; fiyat bu hacim üzerinden hesaplanır.</li>
</ol>
<p>Aynı yöntemle 40 adet 10 × 10 cm, 4 m kalas 40 × 0,04 = 1,6 m³ eder. Hacmi adım adım hesaplamak ve daha fazla ölçü görmek için <a href="/kavak-kereste-metrekup-hesaplama/">kavak kereste metreküp hesaplama rehberine</a> bakın.</p>

<h2>Farklı teklifleri nasıl karşılaştırırsınız?</h2>
<p>İnternette kavak tahta çoğu zaman adet ya da paket fiyatıyla satılır. Adet fiyatları, kalınlık ve boy farklı olduğunda yanıltıcıdır. Teklifleri karşılaştırırken her satıcıdan aynı ölçüyü, toplam metreküpü, kurutma durumunu ve nakliyenin dahil olup olmadığını isteyin. Kısa boylu, hobi amaçlı parçalar metreküp hesabında belirgin şekilde pahalı çıkar.</p>

<h2>Teklif nasıl alınır?</h2>
<p>Teklif için şu bilgileri gönderin:</p>
<ul>
<li><strong>Ölçü:</strong> ürün ve kesit (örneğin 10’luk tahta, 2 × 10 cm) ile boy</li>
<li><strong>Miktar:</strong> adet ya da toplam metreküp</li>
<li><strong>Kurutma ve ısıl işlem:</strong> fırınlanmış mı yaş mı; ihracat için ISPM-15 gerekiyor mu</li>
<li><strong>Kullanım yeri:</strong> palet, sandık, ambalaj, iç mekân işi…</li>
<li><strong>Teslim yeri:</strong> adres ve istenen tarih</li>
</ul>
<p>Bilgileri <a href="/iletisim/#teklif">teklif formuna</a> yazabilir ya da <a href="/iletisim/">iletişim sayfasındaki</a> telefon ve WhatsApp hattından ulaşabilirsiniz; ölçünüze göre KDV hariç yazılı teklif gönderelim.</p>
<p><strong>Sevk süresi:</strong> stoklu ürünlerde aynı gün sevk, özel siparişlerde 1–3 iş günü. İstanbul (Adalar hariç) ve Trakya’ya kendi araçlarımızla teslim ediyoruz. Palet ve sandık üretimi için hangi ölçülerin uygun olduğunu <a href="/palet-ve-sandik-icin-kavak-kereste/">palet ve sandık için kavak kereste</a> rehberinde, stoktaki ürünleri <a href="/urunler/kavak-kereste/">kavak kereste</a> sayfasında bulabilirsiniz.</p>
<p>Aynı siparişe çam kereste, kalas ya da OSB gibi levhalar da girecekse ana firmamız Koçist’in <a href="https://kocist.com.tr/kategoriler/kereste/">kereste ürün grubuna</a> göz atıp hepsini tek teklifte isteyebilirsiniz.</p>
HTML,
		'faq'     => array(
			array( '1 m³ kavak kereste fiyatı neden sitede yazmıyor?', 'Tomruk fiyatı ve piyasa sık değiştiği, aynı ürün de ölçüye, kaliteye, kurutmaya ve miktara göre farklı fiyatlandığı için sabit liste yayımlamıyoruz. Ölçünüzü ve adedinizi gönderdiğinizde güncel fiyatı yazılı teklifle veriyoruz.' ),
			array( 'Kavak kereste metreküp fiyatını neler etkiler?', 'Ebat ve kesit, boy, kalite (budak, çatlak), kuru ya da yaş olması, ISPM-15 ısıl işlem, sipariş miktarı ve teslim yerine olan nakliye mesafesi. Teklifteki tutarlara KDV ayrıca eklenir.' ),
			array( '1 m³ kavak kereste kaç adet eder?', 'Ölçüye bağlıdır: 10 × 5 cm, 4 m kereste 50 adet; 10 × 10 cm, 4 m kalas 25 adet; 2 × 10 cm, 4 m tahta 125 adet eder. 1 m³’ü tek parçanın hacmine bölerek bulursunuz.' ),
			array( 'Teklif almak için hangi bilgileri göndermeliyim?', 'Kesit ve boy, adet ya da toplam metreküp, fırınlanmış mı yaş mı, ihracat için ISPM-15 gerekip gerekmediği ve teslim adresi. Bilgileri teklif formuna yazabilir ya da iletişim sayfasındaki telefon ve WhatsApp hattından iletebilirsiniz.' ),
			array( 'Kavak kereste ne kadar sürede sevk edilir?', 'Stoklu ürünlerde aynı gün, özel siparişlerde 1–3 iş günü içinde sevk edilir. İstanbul (Adalar hariç) ve Trakya’ya kendi araçlarımızla teslim ediyoruz.' ),
			array( 'Özel ölçüde kavak kereste kesiliyor mu?', 'Evet. Standart ölçülerin dışında istenilen ebatta özel kesim yapılır; fiyat yine metreküp üzerinden hesaplanıp teklifte yazılır.' ),
		),
	),
	array(
		'slug'    => 'kavak-kereste-ozellikleri',
		'title'   => 'Kavak Kereste Nedir? Özellikleri, Kullanım Alanları ve Çamla Farkı',
		'excerpt' => 'Kavak hafif, açık renkli ve kolay işlenen bir kerestedir. Yoğunluğu, neme dayanımı, en çok kullanıldığı işler ve çam keresteyle karşılaştırması.',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Kavak kereste, hızlı büyüyen kavak ağacından biçilen hafif, açık renkli ve kolay işlenen bir kerestedir.</strong> Düşük ağırlığı ve uygun fiyatı nedeniyle en çok palet, sandık ve ahşap ambalaj üretiminde; ayrıca mobilya iskeletinde, iç mekân işlerinde ve inşaatta geçici destek olarak kullanılır.</p>

<h2>Kavak kerestenin özellikleri</h2>
<table>
<thead><tr><th>Özellik</th><th>Kavak</th></tr></thead>
<tbody>
<tr><td>Renk</td><td>Beyazımsı krem, açık gri tonlar</td></tr>
<tr><td>Yoğunluk (yaklaşık, %12 nemde)</td><td>400 – 450 kg/m³</td></tr>
<tr><td>Lif yapısı</td><td>Düz, ince ve homojen</td></tr>
<tr><td>İşlenme</td><td>Kolay kesilir, çivi ve zımba tutar, yarılmaya dirençlidir</td></tr>
<tr><td>Koku ve reçine</td><td>Kokusuz, reçinesiz</td></tr>
<tr><td>Dış mekân dayanımı</td><td>Düşük; açıkta kalacaksa emprenye ya da boya gerekir</td></tr>
</tbody>
</table>

<h2>Nerelerde kullanılır?</h2>
<ul>
<li><strong>Palet ve sandık:</strong> Hafif olduğu için taşınan yükün toplam ağırlığını az artırır; çiviyi yarılmadan tutar.</li>
<li><strong>Ahşap ambalaj ve kafes:</strong> Reçinesiz ve kokusuz olması gıda ve hassas ürün ambalajında avantajdır.</li>
<li><strong>Mobilya iskeleti:</strong> Kanepe, yatak ve dolap karkasında; dışarıdan görünmeyen taşıyıcı parçalarda.</li>
<li><strong>Kontrplak ve iç işler:</strong> Kontrplak çekirdeği, raf, lambri ve iç mekân kaplamaları.</li>
<li><strong>İnşaat:</strong> Kalıp ve iskelede geçici destek gibi kısa süreli işler.</li>
</ul>

<h2>Kavak ile çam arasındaki fark</h2>
<table>
<thead><tr><th></th><th>Kavak</th><th>Çam</th></tr></thead>
<tbody>
<tr><td>Ağırlık</td><td>Daha hafif (yaklaşık 400–450 kg/m³)</td><td>Daha ağır (yaklaşık 500–550 kg/m³)</td></tr>
<tr><td>Reçine</td><td>Yok</td><td>Var</td></tr>
<tr><td>Taşıyıcılık</td><td>Hafif yük ve ambalaj</td><td>Çatı, kalıp, yapı iskeleti</td></tr>
<tr><td>Fiyat</td><td>Genellikle daha uygun</td><td>Genellikle daha yüksek</td></tr>
<tr><td>Dış mekân</td><td>Emprenyesiz önerilmez</td><td>Emprenyeli olarak yaygın</td></tr>
</tbody>
</table>
<p>Kısaca: yük taşıyan çatı ve yapı işleri için çam, ağırlığın ve maliyetin önemli olduğu ambalaj ve palet işleri için kavak seçilir. Meşe, kayın ya da ladin gibi diğer türlerin hangi işe uygun olduğunu merak ediyorsanız Koçist’in <a href="https://kocist.com.tr/kereste-cesitleri-ve-kullanim-alanlari/">kereste türlerini kullanım yerine göre karşılaştıran yazısına</a> bakabilirsiniz.</p>

<h2>Kurutma ve nem</h2>
<p>Kuru kerestede nem yaklaşık %12–18, yaş kerestede %30’un üzerindedir. Yaş kavak kuruyunca çekip çarpılabilir ve kapalı sandıkta küflenebilir. Bu yüzden ihracat ambalajı ve mobilya için <strong>fırınlanmış kavak</strong> önerilir.</p>

<h2>Hangi ölçülerde bulunur?</h2>
<p>Depoda standart olarak 10’luk ve 15’lik tahta, 10 × 5 cm kereste, 10 × 10 ve 15 × 15 cm kalas bulunur. Bunların dışındaki kesit ve boylar siparişe göre kesilir. Fiyatı neyin belirlediği ve teklif almak için <a href="/kavak-kereste-fiyatlari/">kavak kereste fiyatları</a> sayfasına, ürün için <a href="/urunler/kavak-kereste/">Kavak Kereste</a> sayfasına bakabilirsiniz.</p>
HTML,
		'faq'     => array(
			array( 'Kavak kereste sağlam mı?', 'Hafif yük, ambalaj ve iç mekân işleri için yeterince sağlamdır ve çiviyi yarılmadan tutar. Çatı ve yapı iskeleti gibi taşıyıcı işlerde çam ya da daha sert ağaçlar tercih edilir.' ),
			array( 'Kavak kereste suya dayanıklı mı?', 'Hayır, doğal hâliyle neme ve dış etkilere dayanımı düşüktür. Açıkta kalacaksa emprenye edilmeli ya da boyanmalıdır.' ),
			array( 'Kavak kerestenin yoğunluğu ne kadar?', 'Yaklaşık 400–450 kg/m³ (%12 nemde). Çamdan hafif olduğu için palet ve sandıkta ağırlık avantajı sağlar.' ),
			array( 'Kavak mı çam mı?', 'Ambalaj, palet ve sandık için kavak; çatı, kalıp ve yapı iskeleti için çam daha uygundur.' ),
		),
	),
	array(
		'slug'    => 'kavak-kereste-metrekup-hesaplama',
		'title'   => 'Kereste Metreküp Hesaplama: 1 m³ Kaç Adet? Formül ve Hazır Tablo',
		'excerpt' => 'Kereste metreküpü kalınlık × en × boy × adet ile bulunur. 1 m³ kaç adet tahta, kalas ve çıta eder? Adım adım örnekler, hazır tablo ve teklif için hacim bilgisi.',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Kerestenin metreküpü kalınlık × en × boy × adet formülüyle bulunur; bütün ölçüler önce metreye çevrilir.</strong> Örneğin 5 × 10 cm kesit ve 4 m boydaki bir kereste 0,02 m³’tür; 1 m³’te bu ölçüden 50 adet vardır.</p>

<h2>Formül</h2>
<p><strong>Hacim (m³) = kalınlık (m) × en (m) × boy (m) × adet</strong></p>
<p>Tersini sormak da aynı hesaptır: <strong>1 m³’teki adet = 1 ÷ bir parçanın hacmi</strong>. Sonuç kesirli çıkarsa aşağı yuvarlanır, çünkü yarım parça olmaz.</p>
<p>Ölçüleri santimetreyle yazmak isterseniz iki kısa yol vardır:</p>
<ul>
<li>Kalınlık ve en cm, boy m ise: <strong>kalınlık × en × boy ÷ 10.000</strong>. Örnek: 5 × 10 × 4 ÷ 10.000 = 0,02 m³.</li>
<li>Üç ölçü de cm ise: <strong>kalınlık × en × boy ÷ 1.000.000</strong>. Örnek: 5 × 10 × 400 ÷ 1.000.000 = 0,02 m³.</li>
</ul>

<h2>Birim dönüşümleri</h2>
<table>
<thead><tr><th>Ölçü</th><th>Karşılığı</th></tr></thead>
<tbody>
<tr><td>1 cm</td><td>0,01 m</td></tr>
<tr><td>25 mm = 2,5 cm</td><td>0,025 m</td></tr>
<tr><td>10 cm</td><td>0,10 m</td></tr>
<tr><td>400 cm</td><td>4 m</td></tr>
<tr><td>1 m³</td><td>1.000 dm³ = 1.000.000 cm³</td></tr>
<tr><td>1 dm³ (desimetreküp)</td><td>0,001 m³</td></tr>
</tbody>
</table>
<p>Kerestecide “metreküp”, “m³” ve “mikap” aynı birimdir. “Desi” bazen 1 dm³ (0,001 m³) anlamında kullanılır; kargo firmalarının fiyatlandırmada kullandığı desi ise ayrı bir hesaptır, kereste hacmiyle karıştırmayın.</p>

<h2>Adım adım üç örnek</h2>

<h3>1. Tahta: 15’lik, 2 × 15 cm, 4 m, 120 adet</h3>
<ol>
<li>Metreye çevirin: 2 cm = 0,02 m; 15 cm = 0,15 m.</li>
<li>Bir tahtanın hacmi: 0,02 × 0,15 × 4 = 0,012 m³.</li>
<li>Adetle çarpın: 0,012 × 120 = <strong>1,44 m³</strong>.</li>
</ol>

<h3>2. Kalas: 10 × 10 cm, 3 m, 40 adet</h3>
<ol>
<li>Metreye çevirin: 10 cm = 0,10 m.</li>
<li>Bir kalasın hacmi: 0,10 × 0,10 × 3 = 0,03 m³.</li>
<li>Adetle çarpın: 0,03 × 40 = <strong>1,2 m³</strong>.</li>
</ol>

<h3>3. Çıta: 2,5 × 5 cm, 2 m, 500 adet</h3>
<ol>
<li>Metreye çevirin: 2,5 cm = 0,025 m; 5 cm = 0,05 m.</li>
<li>Bir çıtanın hacmi: 0,025 × 0,05 × 2 = 0,0025 m³.</li>
<li>Adetle çarpın: 0,0025 × 500 = <strong>1,25 m³</strong>.</li>
</ol>
<p>Çıta ince olduğu için aynı metreküpe çok daha fazla parça sığar. Sipariş verirken adedi ve boyu birlikte yazın.</p>

<h2>Hazır tablo: 1 m³ kereste kaç adet?</h2>
<p>Aşağıdaki adetler 1 ÷ parça hacmi ile hesaplanıp <strong>aşağı yuvarlandı</strong>. Tahtalarda kalınlık <strong>örnek kalınlık olarak 2 cm</strong> alındı; 10’luk ve 15’lik tahta farklı kalınlıklarda da kesilir, kendi kalınlığınızla formülü kullanın. 5 × 10 cm, piyasada “10 × 5” diye de yazılan aynı kesittir.</p>
<table>
<thead><tr><th>Kesit (kalınlık × en)</th><th>2 m boy</th><th>3 m boy</th><th>4 m boy</th></tr></thead>
<tbody>
<tr><td>2,5 × 5 cm çıta</td><td>400 adet</td><td>266 adet</td><td>200 adet</td></tr>
<tr><td>3 × 5 cm çıta</td><td>333 adet</td><td>222 adet</td><td>166 adet</td></tr>
<tr><td>2 × 10 cm (10’luk tahta)</td><td>250 adet</td><td>166 adet</td><td>125 adet</td></tr>
<tr><td>2 × 15 cm (15’lik tahta)</td><td>166 adet</td><td>111 adet</td><td>83 adet</td></tr>
<tr><td>5 × 10 cm kereste</td><td>100 adet</td><td>66 adet</td><td>50 adet</td></tr>
<tr><td>10 × 10 cm kalas</td><td>50 adet</td><td>33 adet</td><td>25 adet</td></tr>
<tr><td>15 × 15 cm kalas</td><td>22 adet</td><td>14 adet</td><td>11 adet</td></tr>
</tbody>
</table>

<h2>Hazır tablo: 1 adet kaç metreküp?</h2>
<p>Bu tablodaki hacimler yuvarlanmadan, tam değeriyle yazıldı. Toplam hacim için bu sayıyı adetle çarpmanız yeterli.</p>
<table>
<thead><tr><th>Kesit (kalınlık × en)</th><th>2 m boy</th><th>3 m boy</th><th>4 m boy</th></tr></thead>
<tbody>
<tr><td>2,5 × 5 cm çıta</td><td>0,0025 m³</td><td>0,00375 m³</td><td>0,005 m³</td></tr>
<tr><td>3 × 5 cm çıta</td><td>0,003 m³</td><td>0,0045 m³</td><td>0,006 m³</td></tr>
<tr><td>2 × 10 cm (10’luk tahta)</td><td>0,004 m³</td><td>0,006 m³</td><td>0,008 m³</td></tr>
<tr><td>2 × 15 cm (15’lik tahta)</td><td>0,006 m³</td><td>0,009 m³</td><td>0,012 m³</td></tr>
<tr><td>5 × 10 cm kereste</td><td>0,01 m³</td><td>0,015 m³</td><td>0,02 m³</td></tr>
<tr><td>10 × 10 cm kalas</td><td>0,02 m³</td><td>0,03 m³</td><td>0,04 m³</td></tr>
<tr><td>15 × 15 cm kalas</td><td>0,045 m³</td><td>0,0675 m³</td><td>0,09 m³</td></tr>
</tbody>
</table>
<p>Tahtanız 2,5 cm kalınlıktaysa adet azalır: 2,5 × 10 cm tahtadan 4 m boyda 100, 3 m boyda 133 adet; 2,5 × 15 cm tahtadan 4 m boyda 66, 3 m boyda 88 adet 1 m³ eder (aşağı yuvarlanmış).</p>

<h2>1 m³ kaç metre ve kaç metrekare eder?</h2>
<p>Boydan bağımsız düşünmek isterseniz 1 m³’ü kesit alanına bölün; sonuç toplam uzunluktur (metretül). Tahtada ise 1 m³’ü kalınlığa bölmek, kaç metrekare yüzey kapatacağını verir.</p>
<table>
<thead><tr><th>Kesit (kalınlık × en)</th><th>1 m³’te toplam uzunluk</th><th>1 m³’ün kapladığı yüzey</th></tr></thead>
<tbody>
<tr><td>2 × 10 cm (10’luk tahta)</td><td>500 m</td><td>50 m²</td></tr>
<tr><td>2 × 15 cm (15’lik tahta)</td><td>yaklaşık 333 m</td><td>50 m²</td></tr>
<tr><td>2,5 × 5 cm çıta</td><td>800 m</td><td>—</td></tr>
<tr><td>5 × 10 cm kereste</td><td>200 m</td><td>—</td></tr>
<tr><td>10 × 10 cm kalas</td><td>100 m</td><td>—</td></tr>
</tbody>
</table>
<p>Yüzey hesabı kesim payı ve aralık bırakılmadan, tahtaların yan yana dizildiği varsayımıyla yapıldı.</p>

<h2>Metreküpten teklife</h2>
<p>Kereste metreküp üzerinden fiyatlandığı için teklif isterken toplam hacmi bilmek işinizi hızlandırır. Birkaç örnek:</p>
<ul>
<li><strong>150 adet 5 × 10 cm, 4 m kereste:</strong> 0,02 × 150 = <strong>3 m³</strong>.</li>
<li><strong>120 adet 15’lik tahta (2 × 15 cm, 4 m):</strong> 0,012 × 120 = <strong>1,44 m³</strong>.</li>
<li><strong>Tek parça:</strong> 2 × 15 cm, 4 m bir tahta 0,012 m³’tür; 1 m³’te bu ölçüden 83 adet vardır.</li>
</ul>
<p>Kesin fiyat, bu hacimle birlikte kesit, boy, kalite, kurutma, miktar ve teslim yerine göre teklifte verilir. Fiyatı hangi etkenlerin belirlediğini <a href="/kavak-kereste-fiyatlari/">kavak kereste fiyatları</a> sayfasında bulabilirsiniz.</p>

<h2>Palet, sandık ve fire payı</h2>
<p>Bir palet ya da sandığın parça listesini satır satır yazın (kesit, boy, adet), her satırın hacmini bulun ve toplayın; sonra sipariş adediyle çarpın. Kesim firesi için küçük bir pay eklemek yaygındır. Örneğin net ihtiyaç 3 m³ ise ve %5 pay eklemek isterseniz 3 × 1,05 = 3,15 m³ sipariş edersiniz. Ölçüler için <a href="/palet-ve-sandik-icin-kavak-kereste/">palet ve sandık rehberine</a>, çıta için <a href="/kavak-cita/">kavak çıta rehberine</a> bakabilirsiniz. Sandığın parça listesini çıkarmak yerine yalnızca ürününüzün ölçüsünü ve ağırlığını vermek isterseniz <a href="https://kocist.com.tr/ozel-olcu-ahsap-sandik-siparisi/">özel ölçüde sandık siparişinin adım adım nasıl ilerlediğini</a> grup firmamızın yazısında bulabilirsiniz.</p>

<h2>Sık yapılan hatalar</h2>
<ul>
<li><strong>Santimetreyle çarpıp metreküp yazmak:</strong> 5 × 10 × 400 = 20.000 çıkar; bu cm³’tür. 1.000.000’a bölmeden m³ değildir.</li>
<li><strong>Kesiti tek ölçüyle yazmak:</strong> “10’luk” yalnızca eni söyler. 4 m boyda 10’luk tahtada 2 cm ile 2,5 cm kalınlık arasında 1 m³’te 25 adet fark vardır (125’e karşı 100).</li>
<li><strong>Adedi yukarı yuvarlamak:</strong> 3 m boyda 5 × 10 kerestede 66,67 çıkan sonucu 67 yazarsanız toplam 1 m³’ü aşar.</li>
<li><strong>Rendeli ölçüyle kaba ölçüyü karıştırmak:</strong> Rendelenen parça kaba biçilmiş ölçüsünden biraz incedir. Teklifte hacmin hangi ölçüyle hesaplandığını sorun.</li>
<li><strong>Yalnızca adet fiyatını karşılaştırmak:</strong> Farklı kalınlıktaki iki tahtanın adet fiyatı yakın görünebilir; metreküp fiyatı ve toplam metreküpü birlikte isteyin.</li>
<li><strong>Kargo desisiyle karıştırmak:</strong> Kargo desisi taşıma bedeli içindir; kereste hacmi m³ (ya da dm³) ile hesaplanır.</li>
</ul>

<p>Parça listenizi <a href="/iletisim/#teklif">teklif formuna</a> yazarsanız metreküp hesabını biz yapar, toplamı yazılı teklifte gösteririz. Tüm ölçüler istenilen ebatlarda özel kesilebilir; standart ölçüler için <a href="/urunler/kavak-kereste/">kavak kereste</a> sayfasına bakın.</p>
HTML,
		'faq'     => array(
			array( 'Kereste metreküp nasıl hesaplanır?', 'Kalınlık, en ve boy metreye çevrilip çarpılır, sonra adetle çarpılır. Örnek: 10 × 10 cm kesitli, 3 m boyunda 40 kalas 0,10 × 0,10 × 3 × 40 = 1,2 m³ eder.' ),
			array( '1 m³ kerestede kaç adet var?', 'Kesit ve boya bağlıdır. 5 × 10 cm kerestede 4 m boyda 50, 3 m boyda 66 adet; 10 × 10 cm kalasta 4 m boyda 25, 3 m boyda 33 adet vardır (aşağı yuvarlanmış).' ),
			array( '1 m³ kaç adet 10’luk tahta eder?', '2 cm kalınlık örneğiyle 4 m boyda 125, 3 m boyda 166, 2 m boyda 250 adet. Tahta 2,5 cm kalınlıktaysa 4 m boyda 100 adet eder.' ),
			array( '1 m³ kaç adet 15’lik tahta eder?', '2 cm kalınlık örneğiyle 4 m boyda 83, 3 m boyda 111, 2 m boyda 166 adet. Tahta 2,5 cm kalınlıktaysa 4 m boyda 66 adet eder.' ),
			array( '10 × 10 kalasın 1 adedi kaç metreküp?', '4 m boyda 0,04 m³, 3 m boyda 0,03 m³, 2 m boyda 0,02 m³.' ),
			array( 'Metreküpü bildiğimde fiyatı nasıl öğrenirim?', 'Toplam metreküpü, kesit ve boyu, kurutma ihtiyacını ve teslim adresini teklif formuyla gönderin. Örneğin 150 adet 5 × 10 cm, 4 m kereste 3 m³ eder; kesin fiyat bu hacim üzerinden yazılı teklifte verilir.' ),
		),
	),
	array(
		'slug'    => 'palet-ve-sandik-icin-kavak-kereste',
		'title'   => 'Paletlik, Sandıklık ve Ambalajlık Kereste: Kavak Ölçü ve ISPM-15',
		'excerpt' => 'Paletlik, sandıklık ve ambalajlık kereste ne demek, hangi parçada hangi kavak ölçüsü kullanılır, ne zaman kuru kereste ve ISPM-15 gerekir?',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Paletlik, sandıklık ve ambalajlık kereste; palet, sandık, kafes ve kasa gibi taşıma ambalajlarını yapmak için kesilen tahta, kereste ve kalaslardır. Bu işlerde en çok kavak ve çam kullanılır; kavak hafif olduğu, çiviyi yarılmadan tuttuğu ve metreküp fiyatı genellikle daha uygun olduğu için seri ambalaj üretiminde öne çıkar.</strong> Yurt dışına gidecek ambalajın masif parçaları ayrıca ISPM-15 ısıl işleminden geçirilip damgalanmalıdır.</p>

<h2>Paletlik, sandıklık ve ambalajlık kereste arasındaki fark</h2>
<p>Üç terim piyasada çoğu zaman birbirinin yerine kullanılır. Hepsi aynı hammaddeyi anlatır: ambalajda kullanılacak, görünüşten çok dayanım ve fiyatın önemli olduğu kereste. Fark, kerestenin hangi ürüne gideceğinde ve bu yüzden hangi kesitlerin ağır bastığındadır.</p>
<table>
<thead><tr><th>Terim</th><th>Nereye gider?</th><th>Öne çıkan kesitler</th></tr></thead>
<tbody>
<tr><td><strong>Paletlik kereste</strong></td><td>Ahşap palet: üst ve alt tahtalar, ara kirişler, takozlar</td><td>10’luk ve 15’lik tahta, 10 × 10 cm kalas, palet takozu</td></tr>
<tr><td><strong>Sandıklık kereste</strong></td><td>Kapalı sandık, ihracat sandığı, kafes sandık</td><td>Gövde için tahta; kızak ve taban için 10 × 5 cm kereste, 10 × 10 ve 15 × 15 cm kalas; kafes için çıta</td></tr>
<tr><td><strong>Ambalajlık kereste</strong></td><td>Palet, sandık, kasa, kafes ve yük sabitleme işlerinin hepsi</td><td>Yukarıdakilerin tamamı ve siparişe göre özel kesit</td></tr>
</tbody>
</table>
<p>Kısacası ambalajlık kereste genel addır; paletlik ve sandıklık kereste onun alt gruplarıdır. Teklif isterken hangi terimi kullandığınızdan çok, parça listesini vermeniz önemlidir.</p>

<h2>Paletlik kereste: parça parça ölçüler</h2>
<p>Blok tipi palette yükün oturduğu üst tahtalar, bunları takozlara bağlayan ara (bağlantı) tahtaları, forklift çatalına boşluk bırakan takozlar ve paleti zemine oturtan alt tahtalar bulunur. Kirişli palette ise takoz yerine boydan boya uzanan kiriş kullanılır; çatal çoğunlukla yalnızca iki uçtan girer.</p>
<table>
<thead><tr><th>Palet parçası</th><th>Sık kullanılan kavak ölçüsü</th></tr></thead>
<tbody>
<tr><td>Üst ve alt tahta</td><td>10’luk ve 15’lik tahta</td></tr>
<tr><td>Ara (bağlantı) tahtası</td><td>10’luk ve 15’lik tahta</td></tr>
<tr><td>Ayak (blok palette)</td><td>Ahşap palet takozu (ISPM-15 HT seçenekli)</td></tr>
<tr><td>Kiriş (kirişli palette)</td><td>10 × 5 cm kereste ya da 10 × 10 cm kalas (tasarıma göre)</td></tr>
</tbody>
</table>
<p>Yaygın palet ölçüleri 80 × 120 cm (Euro palet ölçüsü) ve 100 × 120 cm’dir; makineye, ürüne ya da konteynere göre özel ölçü de yapılır. Tahta kalınlığı ve takoz sayısı paletin taşıyacağı yüke göre seçilir; aynı ölçüdeki iki palet farklı yük taşıyabilir. Takoz seçenekleri için <a href="/ahsap-takoz-cesitleri/">ahşap takoz çeşitleri</a> rehberine bakın.</p>

<h2>Sandıklık kereste: gövde, taban ve kızak</h2>
<p>Sandıkta kerestenin işi palete göre daha çeşitlidir. Gövde yüzeyi tahtadan ya da levhadan (OSB, kontrplak) yapılabilir; yükü asıl taşıyan taban ve kızaklar ise masif keresteden olur.</p>
<table>
<thead><tr><th>Sandık parçası</th><th>Sık kullanılan kavak ölçüsü</th></tr></thead>
<tbody>
<tr><td>Yan ve kapak tahtası</td><td>10’luk ve 15’lik tahta</td></tr>
<tr><td>Taban kirişi</td><td>10 × 5 cm kereste, 10 × 10 cm kalas</td></tr>
<tr><td>Kızak (forklift ayağı)</td><td>10 × 10 cm kalas; ağır makinede 15 × 15 cm kalas</td></tr>
<tr><td>Kafes ve iç destek</td><td>Çıta (kesit siparişe göre)</td></tr>
<tr><td>Yük sabitleme, takozlama</td><td>Takoz ve çıta parçaları</td></tr>
</tbody>
</table>
<p>Kızak ve taban kalınlığını belirleyen şey ürünün ağırlığı ve ağırlık merkezidir; bu yüzden sandık için kereste isterken ürünün kilosunu ve kaldırma şeklini (forklift ya da vinç) de yazın. Kafes sandıklarda kullanılan çıtalar için <a href="/kavak-cita/">kavak çıta</a> rehberine bakabilirsiniz.</p>
<p>Tablolardaki ölçüler sık kullanılan kesitlerdir, kural değildir. Listede olmayan kesit ve boylar istenilen ebatlarda özel kesilir.</p>

<h2>Kavak mı çam mı?</h2>
<p>Ambalajlık kerestede iki tür öne çıkar: kavak ve çam. Seçim yüke, maliyete ve ambalajın kaç kez kullanılacağına göre yapılır. Tablodaki karşılaştırma genel bilgidir; değerler ağaca ve kaliteye göre değişir.</p>
<table>
<thead><tr><th>Ölçüt</th><th>Kavak</th><th>Çam</th></tr></thead>
<tbody>
<tr><td>Ağırlık</td><td>Daha hafif (yaklaşık 400–450 kg/m³)</td><td>Daha ağır (yaklaşık 500–550 kg/m³)</td></tr>
<tr><td>Çivi ve zımba</td><td>Homojen lif yapısıyla kolay yarılmaz</td><td>Budak çevresinde yarılma görülebilir</td></tr>
<tr><td>Reçine, koku</td><td>Yok; ürüne leke yapmaz</td><td>Reçine içerebilir</td></tr>
<tr><td>Dayanım</td><td>Hafif ve orta yük için yeterli</td><td>Daha sağlam; ağır yükte tercih edilir</td></tr>
<tr><td>Fiyat</td><td>Genellikle daha uygun</td><td>Genellikle daha yüksek</td></tr>
</tbody>
</table>
<p>Tek kullanımlık ihracat paleti, gıda ve tekstil sandığı gibi işlerde kavak maliyeti düşürür ve navlunu hafifletir. Çok ağır makine sandıklarında ya da defalarca kullanılacak paletlerde çam veya daha kalın kavak kesitler seçilir. Ayrıntılı karşılaştırma için <a href="/kavak-kereste-ozellikleri/">kavak kereste özellikleri</a> sayfasına bakın.</p>

<h2>Kurutma: yaş mı, fırınlanmış mı?</h2>
<p>Yaş kerestede nem %30’un üzerindedir; kuru (fırınlanmış) kerestede yaklaşık %12–18’dir. Yaş kereste kurudukça çeker ve eğilebilir; kapalı sandıkta da terleme ve küf riski yaratır.</p>
<ul>
<li><strong>Fırınlanmış kavak seçin:</strong> deniz yolu, uzun yolculuk, kapalı sandık, nemden etkilenen ürün (elektronik, metal parça, kâğıt).</li>
<li><strong>Yaş kereste yeterli olabilir:</strong> kısa mesafe, açık yük, kısa süre kullanılacak yurt içi palet.</li>
</ul>
<p>ISPM-15 ısıl işlemi bir sterilizasyon işlemidir; kurutmayla aynı şey değildir. Isıl işlem gören kereste bir miktar nem kaybetse de kuru kereste sayılmaz; kuru istiyorsanız teklifte ayrıca belirtin.</p>

<h2>ISPM-15: ihracat ambalajında ne gerekir?</h2>
<p>ISPM-15, ahşap ambalajla ülkeler arasında zararlı böcek taşınmasını önleyen uluslararası standarttır. Yurt dışına gidecek palet, sandık, kafes ve takozun masif parçaları için şunlar gerekir:</p>
<ul>
<li><strong>Isıl işlem (HT):</strong> Ahşabın çekirdek sıcaklığı en az 56 °C’ye çıkarılır ve en az 30 dakika bu sıcaklıkta tutulur.</li>
<li><strong>Kabuksuz ahşap:</strong> Ambalaj kabuğu soyulmuş keresteden yapılır. Ambalajlık kerestede kabuklu kenar (kenar kabuğu) bırakılmamasını isteyin.</li>
<li><strong>Damga:</strong> Ambalajın üzerinde IPPC logosu, ülke kodu (TR), üretici kayıt numarası ve işlem kodu (HT) bulunan damga olmalıdır.</li>
</ul>
<p>Kontrplak ve OSB gibi işlenmiş levhalar ISPM-15 kapsamı dışındadır; ancak bu levhalarla yapılan bir sandığın masif kızak ve takozları kapsama girer. 6 mm ya da daha ince ham ahşap da kapsam dışıdır.</p>
<p>Koçist Orman Ürünleri’nin Çatalca’daki tesisinde kendi ISPM-15 ısıl işlem fırını bulunur; damga kodu <strong>TR-1080-HT</strong>’dir. Palet, sandık parçası ve takozlar bu fırında işlenip damgalanabilir; ISPM-15 işaretleme izni ve diğer belgeler <a href="https://kocist.com.tr/belgelerimiz/">Koçist Orman Ürünleri belgeler sayfasında</a> yayımlanıyor. Yurt içi sevkiyatta ısıl işlem zorunlu değildir. İhracat ambalajında karekod dönemi de geliyor: Koçist’in duyurusuna göre uygulama 31 Aralık 2026’da başlıyor. İhracat yapıyorsanız ayrıntıları sipariş sırasında sorun.</p>

<h2>Ne kadar kereste gerekir?</h2>
<p>Ambalajlık kereste metreküple satılır. Hacim; kalınlık × genişlik × boy (hepsi metre) × adet ile bulunur. Örneğin 4 m boyundaki 5 × 10 cm bir kavak kereste 0,05 × 0,10 × 4 = 0,02 m³ eder; 1 m³’te bu parçadan 50 adet çıkar. Palet ya da sandık başına parça listesini çıkarıp aylık adetle çarparsanız toplam ihtiyacınızı bulursunuz. Hesap örnekleri için <a href="/kavak-kereste-metrekup-hesaplama/">kavak kereste metreküp hesaplama</a> rehberine, fiyatı neyin belirlediği ve teklif almak için <a href="/kavak-kereste-fiyatlari/">kavak kereste fiyatları</a> sayfasına bakın.</p>

<h2>Sipariş listesi: teklif için gereken bilgiler</h2>
<ol>
<li><strong>Parça listesi:</strong> her parçanın kalınlığı, genişliği, boyu ve adedi (aynı birimde, cm ya da mm)</li>
<li><strong>Ne yapılacak:</strong> palet, kapalı sandık, kafes sandık ya da başka ambalaj</li>
<li><strong>Yük:</strong> ürünün ağırlığı, ölçüsü ve kaldırma şekli (forklift, vinç)</li>
<li><strong>Kurutma:</strong> fırınlanmış mı yaş mı</li>
<li><strong>İhracat:</strong> varsa ISPM-15 ısıl işlem ve damga; varış ülkesi ve taşıma şekli (karayolu, deniz, hava)</li>
<li><strong>Miktar:</strong> tek seferlik mi, aylık ya da dönemsel düzenli alım mı</li>
<li><strong>Teslim:</strong> adres ve istenen tarih</li>
</ol>
<p>İstanbul (Adalar hariç) ve Trakya’ya kendi araçlarımızla teslim ediyoruz; stoklu ürünlerde aynı gün, özel siparişlerde 1–3 iş günü içinde sevk ederiz. Listenizi <a href="/iletisim/#teklif">teklif formuyla</a> gönderin; ölçüye ve miktara göre yazılı teklif verelim.</p>
HTML,
		'faq'     => array(
			array( 'Paletlik kereste ile sandıklık kereste arasında fark var mı?', 'Hammadde aynıdır; ikisi de ambalajlık kerestenin alt grubudur. Paletlikte tahta ve takoz ağırlıktadır, sandıklıkta ise kızak ve taban için 10 × 10 ya da 15 × 15 cm kalas gibi kalın kesitler de gerekir.' ),
			array( 'Palet ve sandık için kavak mı çam mı kullanılır?', 'İkisi de kullanılır. Kavak daha hafif ve genellikle daha uygun fiyatlıdır; tek kullanımlık, hafif ve orta yük ambalajında öne çıkar. Çok ağır yükte ya da defalarca kullanılacak paletlerde çam veya daha kalın kesitler tercih edilir.' ),
			array( 'Ambalajlık kerestenin kuru olması gerekir mi?', 'Kapalı sandık, deniz yolu ve nemden etkilenen ürünlerde fırınlanmış (nemi yaklaşık %12–18) kereste önerilir. Kısa mesafeli yurt içi paletlerde yaş kereste de kullanılabilir.' ),
			array( 'İhracat paletinde ve sandığında ISPM-15 şart mı?', 'Evet. Yurt dışına giden ahşap ambalajın masif parçaları ısıl işlem görmüş (çekirdekte en az 56 °C, en az 30 dakika) ve IPPC damgalı olmalıdır. Kontrplak ve OSB levhalar kapsam dışıdır, ama bu levhalı sandığın masif kızakları kapsama girer.' ),
			array( 'Paletlik ve sandıklık kereste özel ölçüde kesiliyor mu?', 'Evet. 10’luk ve 15’lik tahta, 10 × 5 cm kereste, 10 × 10 ve 15 × 15 cm kalas standart ölçülerdir; bunların dışındaki kesit ve boylar istenilen ebatlarda özel kesilir.' ),
			array( 'Kavak kereste nereye gönderiliyor?', 'İstanbul (Adalar hariç) ve Trakya’ya kendi araçlarımızla gönderiyoruz. Stoklu ürünler aynı gün, özel siparişler 1–3 iş günü içinde sevk edilir. Nakliye ücreti adrese, ölçüye ve miktara göre teklifte ayrıca yazılır.' ),
		),
	),
	array(
		'slug'    => 'kavak-cita',
		'title'   => 'Kavak Çıta: Ölçüler, Kullanım Alanları ve Sipariş Rehberi',
		'excerpt' => 'Kavak çıta ince kesitli, uzun kesilmiş kavak kerestedir. Sandık takviyesi, kaplama altı iskelet ve çerçevede kullanılır; kesit ve boy siparişe göre kesilir.',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Kavak çıta, kavak tomruğundan ince kesitli ve uzun olarak biçilmiş kerestedir.</strong> Hafif olduğu, çiviyi yarılmadan tuttuğu ve reçine bırakmadığı için en çok ambalaj, sandık ve kaplama altı iskelet işlerinde kullanılır. Kesit ve boy siparişe göre kesilir; stok ölçüsüne bağlı kalmazsınız.</p>

<h2>Çıta ile kereste arasındaki fark ne?</h2>
<p>İkisi de aynı ağaçtan biçilir; fark kesittedir. Çıta, eni ve kalınlığı birkaç santimetreyi geçmeyen ince parçadır. Yük taşıyan kiriş ve kızak işlerinde kalın kereste ya da kalas, bağlantı, takviye ve iskelet işlerinde çıta kullanılır. Kavak yerine çam ya da ladin çıta gerekiyorsa grubumuzun <a href="https://kocist.com.tr/kategoriler/kereste/ahsap-cita/">çam ve ladin çıta seçeneklerini</a> inceleyebilirsiniz.</p>

<h2>Kavak çıta nerelerde kullanılır?</h2>
<ul>
<li><strong>Sandık ve kafes:</strong> Panelleri birleştiren takviye, köşe ve kafes çıtası.</li>
<li><strong>Paketleme:</strong> Yük arasında ayırıcı ve istif çıtası; ürünler birbirine sürtünmez.</li>
<li><strong>Kaplama altı iskelet:</strong> Lambiri, alçıpan ya da levha kaplamanın arkasındaki taşıyıcı ızgara.</li>
<li><strong>Konstrüksiyon:</strong> Hafif bölme, kalıp desteği ve geçici iskelet.</li>
<li><strong>Çerçeve ve hobi:</strong> Tablo, pano ve maket çerçeveleri.</li>
</ul>

<h2>Hangi ölçüde sipariş vermeliyim?</h2>
<p>Çıta için sabit bir ölçü listesi yoktur; işin yüküne ve vida-çivi boyuna göre seçilir. Sık sorulan kesitler 2 × 4 cm, 2,5 × 5 cm ve 3 × 5 cm civarındadır. Boyu da işe göre seçin: kısa parçayı uzun çıtadan kendiniz kesmek fire demektir, doğrudan kullanacağınız boyda isteyin.</p>
<table>
<thead><tr><th>İş</th><th>Seçerken dikkat</th></tr></thead>
<tbody>
<tr><td>Sandık takviyesi</td><td>Çivinin çıtayı delip geçmeyeceği kalınlık</td></tr>
<tr><td>İstif ve ayırıcı</td><td>Yükün ağırlığı; ince kesit ezilebilir</td></tr>
<tr><td>Kaplama altı ızgara</td><td>Düzgünlük ve kuruluk; eğri çıta kaplamayı dalgalandırır</td></tr>
<tr><td>Çerçeve</td><td>Yüzey kalitesi ve düz lif</td></tr>
</tbody>
</table>

<h2>Kaç metreküp eder?</h2>
<p>Kesiti metreye çevirin, boy ve adetle çarpın. Örnek: 2,5 × 5 cm kesitli, 3 m boyunda 400 adet çıta = 0,025 × 0,05 × 3 × 400 = <strong>1,5 m³</strong>. Daha fazla örnek ve hazır tablo <a href="/kavak-kereste-metrekup-hesaplama/">metreküp hesaplama rehberinde</a>.</p>

<h2>Kuru mu yaş mı?</h2>
<p>Kaplama altı ve kapalı sandık işlerinde kuru çıta seçin; yaş çıta kurudukça çeker ve eğilebilir. Kısa süreli istif ve açık ambalajda yaş çıta da iş görür. İhracat ambalajında kullanılacaksa çıtanın da ISPM-15 ısıl işlem görmüş olması gerekir.</p>

<h2>Sipariş için ne gönderin?</h2>
<ul>
<li>Kesit (en × kalınlık, cm) ve boy (m)</li>
<li>Adet ya da toplam metreküp</li>
<li>Kuru mu yaş mı, ihracat için ısıl işlem gerekip gerekmediği</li>
<li>Teslim adresi</li>
</ul>
<p>Bilgileri <a href="/iletisim/#teklif">teklif formuyla</a> gönderin; ürün özellikleri için <a href="/urunler/cita/">çıta sayfasına</a> bakabilirsiniz.</p>
HTML,
		'faq'     => array(
			array( 'Kavak çıta ne işe yarar?', 'Sandık ve kafes takviyesi, yük arasında ayırıcı, kaplama altı taşıyıcı ızgara, hafif konstrüksiyon ve çerçeve işlerinde kullanılır.' ),
			array( 'Kavak çıta hangi ölçülerde kesilir?', 'Sabit bir ölçü listesi yoktur; kesit ve boy siparişe göre kesilir. Sık istenen kesitler 2 × 4, 2,5 × 5 ve 3 × 5 cm civarındadır.' ),
			array( 'Çıtanın metreküpü nasıl hesaplanır?', 'Kesit ölçüleri metreye çevrilip boy ve adetle çarpılır. 2,5 × 5 cm, 3 m, 400 adet çıta 0,025 × 0,05 × 3 × 400 = 1,5 m³ eder.' ),
			array( 'Çıta fiyatı neye göre değişir?', 'Kesite, boya, kuruluğa ve miktara göre değişir. Ölçü ve adedi gönderirseniz KDV hariç yazılı teklif hazırlanır.' ),
		),
	),
	array(
		'slug'    => 'ahsap-takoz-cesitleri',
		'title'   => 'Palet Takozu ve Ahşap Takoz Çeşitleri: Ölçü, Seçim, ISPM-15',
		'excerpt' => 'Palet takozu ölçüsü nasıl seçilir, ahşap mı presli mi? Kanallı, üçgen, mil ve semer tahta takoz çeşitleri, ISPM-15 damgası ve sipariş bilgisi.',
		'updated' => '2026-12-03',
		'body'    => <<<'HTML'
<p><strong>Ahşap takoz, yükü taşımak, yerden yükseltmek, birbirinden ayırmak ya da kaymasını önlemek için kesilmiş kısa ahşap bloktur; palet takozu ise paletin alt ve üst tahtaları arasında duran, forklift ve transpalet çatalının gireceği boşluğu oluşturan ayaktır.</strong> Takozlar istenen en, boy ve yükseklikte kesilir; ihracat için ISPM-15 ısıl işlemli ve damgalı hazırlanabilir.</p>

<h2>Takoz çeşitleri ve kullanım yerleri</h2>
<p>Sahada “tahta takoz” denince çoğu zaman kare bir blok akla gelir, ama işe göre şekil değişir. En çok kullanılan modeller:</p>
<table>
<thead><tr><th>Takoz</th><th>Şekli</th><th>Ne işe yarar?</th></tr></thead>
<tbody>
<tr><td>Standart takoz</td><td>Kare ya da dikdörtgen blok</td><td>Makine ve pano altlığı, yükseltme, zemin dengeleme</td></tr>
<tr><td>Palet takozu</td><td>Kare ya da dikdörtgen blok</td><td>Palet ayağı; çatal boşluğunu oluşturur, yükü tabana aktarır</td></tr>
<tr><td>Kanallı takoz</td><td>Yüzeyine yuva açılmış blok</td><td>Çember, kayış ya da çatal için geçiş; istifte kaymayı önler</td></tr>
<tr><td>Üçgen (kama) takoz</td><td>Üçgen kesit</td><td>Tekerlek ve yükün yuvarlanmasını, devrilmesini önler</td></tr>
<tr><td>Mil ve merdane takozu</td><td>Yuvarlak oyuklu</td><td>Rulo ve merdanenin yuvarlanmasını önler</td></tr>
<tr><td>Semer takoz</td><td>Yükün çapına göre oyulmuş yatak</td><td>Boru, tank, kazan gibi silindirik yükü taşır</td></tr>
</tbody>
</table>
<p>Ürün özellikleri ve tüm modeller için <a href="/urunler/ahsap-takoz/">ahşap takoz sayfasına</a> bakabilirsiniz; tablodaki modeller ana firmamızın sitesinde <a href="https://kocist.com.tr/kategoriler/kereste/ahsap-takoz/">Koçist takoz kataloğu</a> altında da listelenir.</p>

<h2>Palet takozu nedir, ölçüsü nasıl seçilir?</h2>
<p>Blok tipi palette alt tahtalar (taban) ile üst tahtalar (döşeme) arasına takozlar çakılır. Takoz iki iş görür: paletin ve yükün ağırlığını zemine aktarır, aradaki yüksekliği vererek çatalın girmesine yer açar. Bu yüzden palet takozu seçerken üç şeye bakılır.</p>

<h3>1. Çatal boşluğu: yükseklik</h3>
<p>Takozun yüksekliği, alt ve üst tahta arasındaki boşluğu belirler. Önce kendi transpaletinizin ya da forkliftinizin çatal kalınlığını inik konumda ölçün; takoz yüksekliği bunun üzerine rahat giriş için birkaç santim pay bırakmalı. Boşluk dar olursa çatal tahtaya çarpar ve paleti kırar, gereğinden yüksek olursa palet ağırlaşır, istif yüksekliği artar.</p>

<h3>2. Yük: kesit ve takoz sayısı</h3>
<p>Ağır yükte takozun taban alanı büyütülür ya da palet altına daha fazla takoz konur. Yük, takozların üzerine eşit dağılmalıdır; tek noktaya binen ağır makine altında kesiti büyük takoz ya da kızak (kalas) daha güvenlidir. Kızak ve kalas ölçüleri için <a href="/palet-ve-sandik-icin-kavak-kereste/">palet ve sandık için kavak kereste rehberine</a> bakın.</p>

<h3>3. Palet tipi: kaç yönden girilecek?</h3>
<ul>
<li><strong>Dört yönden girişli blok palet:</strong> Çatal dört yandan girer. Standart Euro palette (1200 × 800 mm) 9 takoz bulunur: dördü köşelerde, dördü kenar ortalarında, biri merkezde (genel bilgi).</li>
<li><strong>İki yönden girişli palet:</strong> Takoz yerine boydan boya kızak kullanılabilir; çatal yalnızca iki uçtan girer.</li>
<li><strong>Tek kullanımlık ihracat paleti:</strong> Yük hafifse daha küçük kesitli takoz yeterli olabilir; ISPM-15 damgası gerekir (aşağıda).</li>
</ul>

<h3>Hazır bir takoz ölçüsü var mı?</h3>
<p>Tek bir standart ölçü yoktur; palet takozu, paletin ebadına ve taşıyacağı yüke göre kesilir. Elinizde kullandığınız bir palet varsa takozunun en, boy ve yüksekliğini ölçüp gönderin; yoksa çatal ölçünüzü, palet ebadını ve yükü yazın, ölçüyü birlikte belirleyelim. Takozlar istenen ebatta özel kesilir.</p>
<p>Hacim hesabı kerestedeki gibidir: en × boy × yükseklik (metre cinsinden). Örneğin 10 × 10 × 10 cm takoz 0,1 × 0,1 × 0,1 = 0,001 m³’tür; 1.000 adedi 1 m³ eder. Ayrıntılı hesap için <a href="/kavak-kereste-metrekup-hesaplama/">kavak kereste metreküp hesaplama rehberine</a> bakın.</p>

<h2>Ahşap takoz mu, presli ya da plastik takoz mu?</h2>
<p>Piyasada masif ahşap takozun yanında talaş ve yongaların tutkalla preslenmesiyle yapılan presli (yonga) takozlar ve plastik ya da kompozit takozlar da satılır. Her birinin yeri ayrıdır; aşağıdaki karşılaştırma genel bilgidir, ürünler üreticiye göre farklılık gösterebilir.</p>
<table>
<thead><tr><th></th><th>Masif ahşap takoz</th><th>Presli (yonga) takoz</th><th>Plastik / kompozit takoz</th></tr></thead>
<tbody>
<tr><td>Hammadde</td><td>Doğrudan kütükten kesilmiş masif ağaç (kavak, çam vb.)</td><td>Kurutulmuş talaş ve yonga, tutkal ile sıcak preste</td><td>Plastik ya da geri dönüştürülmüş kompozit</td></tr>
<tr><td>Ölçü esnekliği</td><td>Her ölçüde, küçük adette bile kesilebilir</td><td>Çoğunlukla üreticinin standart kesitleri; yükseklik kesilir</td><td>Kalıba bağlı, standart ölçüler</td></tr>
<tr><td>Çivi tutma ve onarım</td><td>Çivi ve vidayı iyi tutar; kırılan takoz kolayca değiştirilir</td><td>Uygun çiviyle çakılır; masife göre farklı davranabilir</td><td>Modele göre farklı bağlantı yöntemi gerekebilir</td></tr>
<tr><td>Nem ve dış mekân</td><td>Fırınlanmış takoz şeklini korur; uzun süre ıslak kalmamalı</td><td>Uzun süreli suda şişme riski taşır</td><td>Neme dayanıklı</td></tr>
<tr><td>ISPM-15</td><td>İhracatta ısıl işlem ve damga gerekir</td><td>İşlenmiş ahşap ürünü sayıldığı için kapsam dışıdır</td><td>Ahşap olmadığı için kapsam dışıdır</td></tr>
<tr><td>Uygun olduğu iş</td><td>Özel ölçü, karışık sipariş, makine altlığı, kanallı, üçgen, semer takoz</td><td>Büyük adetli standart palet üretimi</td><td>Kapalı döngüde, tekrar tekrar kullanılan paletler</td></tr>
</tbody>
</table>
<p>Dikkat: Presli takoz ISPM-15 kapsamı dışında olsa da paletin masif ahşap tahtaları kapsam içindedir. Yani presli takozlu bir ihracat paletinde tahtaların yine ısıl işlem görmüş ve damgalı olması gerekir. Masif ahşap takozu ise tahtayla birlikte aynı fırında işleyip damgalatmak mümkündür.</p>

<h2>Neden fırınlanmış masif ahşap?</h2>
<p>Yaş ahşaptan kesilen takoz kurudukça çatlar ve ölçüsü değişir; altına konduğu makine ya da palet dengesini kaybeder. Fırınlanmış masif takoz şeklini korur, çatlamaya karşı dayanıklıdır. Kuru kerestede nem yaklaşık %12–18’dir. Yüzeyi zımparalanmış takozla çalışmak da daha güvenlidir; kıymık yapmaz.</p>
<p>Palet takozunda en çok kavak ve çam kullanılır. Kavak hafiftir, çiviyi yarılmadan tutar ve uygun fiyatlıdır; seri palet üretiminde öne çıkar. Çok ağır yükte daha büyük kesit ya da çam tercih edilebilir.</p>

<h2>İhracat yükünde takoz: ISPM-15 ve damga</h2>
<p>Yurt dışına giden palet ve ambalajda masif ahşap takoz da ahşap ambalaj sayılır; ISPM-15’e göre ısıl işlem görmüş ve damgalı olmalıdır. Isıl işlemde (HT) ahşabın çekirdek sıcaklığı en az 56 °C’de en az 30 dakika tutulur. Damgada IPPC işareti, ülke kodu, üretici numarası ve işlem kodu (HT) yer alır.</p>
<p>Koçist Orman Ürünleri’nin Çatalca’daki tesisinde kendi ISPM-15 ısıl işlem fırını vardır ve damga kodu <strong>TR-1080-HT</strong>’dir. Palet takozları istenirse bu fırında işlenip damgalanır. Yurt içi sevkiyatta ısıl işlem zorunlu değildir. Gideceği ülkenin ek bir şartı olup olmadığını yükleme öncesi alıcınızla ya da gümrük müşavirinizle teyit edin.</p>

<h2>Diğer takozlarda ölçü seçimi</h2>
<ul>
<li><strong>Yük:</strong> Ağır yükte takozun taban alanı ve yüksekliği artar.</li>
<li><strong>Zemin:</strong> Dış mekânda kuru, fırınlanmış masif takoz seçin.</li>
<li><strong>Şekil:</strong> Yuvarlanabilen yükte üçgen, mil ya da semer takoz kullanın; semer takozda yükün dış çapını mutlaka verin.</li>
<li><strong>Kayış ve çember:</strong> Yük bağlanacaksa kanallı takozla bağlama elemanı takozun altından rahat geçer.</li>
</ul>

<h2>Sipariş için ne gönderin?</h2>
<ul>
<li>Takoz tipi (palet, standart, kanallı, üçgen, mil, semer)</li>
<li>Ölçü: en × boy × yükseklik; semer için yük çapı</li>
<li>Adet ve varsa aylık tahmini ihtiyaç</li>
<li>Ağaç türü tercihi (kavak ya da çam)</li>
<li>İhracat varsa ISPM-15 ısıl işlem ve damga</li>
<li>Teslim adresi: İstanbul (Adalar hariç) ve Trakya’ya kendi araçlarımızla gönderiyoruz; stoklu ürünlerde aynı gün, özel kesimde 1–3 iş günü içinde sevk</li>
</ul>
<p>Listenizi <a href="/iletisim/#teklif">teklif formuyla</a> gönderin; ölçü ve adede göre yazılı teklif verelim. Palet tahtası ve kızak ihtiyacınız da varsa <a href="/palet-ve-sandik-icin-kavak-kereste/">palet ve sandık rehberindeki</a> parça listesini birlikte yollayabilirsiniz.</p>
HTML,
		'faq'     => array(
			array( 'Palet takozu nedir?', 'Blok tipi paletin alt ve üst tahtaları arasına çakılan ayaktır. Yükü zemine aktarır ve forklift ya da transpalet çatalının gireceği boşluğu oluşturur.' ),
			array( 'Palet takozu ölçüsü nasıl seçilir?', 'Yükseklik çatal kalınlığına göre, kesit ise yüke göre seçilir. Önce transpalet ya da forkliftinizin çatalını ölçün, üzerine rahat giriş payı bırakın; ağır yükte takoz kesitini ya da sayısını artırın. Takozlar istenen ebatta özel kesilir.' ),
			array( 'Ahşap takoz mu presli takoz mu daha iyi?', 'İşe göre değişir. Masif ahşap takoz her ölçüde ve küçük adette kesilebilir, çiviyi iyi tutar, kolay onarılır. Presli takoz büyük adetli standart palet üretiminde kullanılır ve ISPM-15 kapsamı dışındadır; ancak paletin masif tahtaları yine ısıl işlem ister.' ),
			array( 'Palet takozunda ISPM-15 gerekir mi?', 'Palet yurt dışına gidecekse masif ahşap takoz da ısıl işlem görmüş ve damgalı olmalıdır. Koçist’in Çatalca’daki fırınında işlenip TR-1080-HT damgası basılabilir. Yurt içinde zorunlu değildir.' ),
			array( 'Tahta takoz hangi ağaçtan yapılır?', 'Palet ve ambalaj takozunda en çok kavak ve çam kullanılır. Kavak hafif ve uygun fiyatlıdır, çiviyi yarılmadan tutar; çok ağır yükte daha büyük kesit ya da çam tercih edilebilir.' ),
			array( 'Üçgen takoz ne için kullanılır?', 'Kama şeklindeki üçgen takoz, tekerleklerin ve yuvarlanabilen yüklerin kaymasını ve devrilmesini önler.' ),
		),
	),
);
