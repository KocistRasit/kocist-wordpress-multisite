<?php
/**
 * ahsapkasa temasi alan manifesti.
 *
 * Bu dosya saf bir dizi dondurur; hicbir WordPress fonksiyonuna bagimli degildir.
 * Boylece ag paneli, siteye gecmeden dosya sisteminden okuyabilir.
 *
 * Alan turleri: text, textarea, url, image, icon, repeater
 */

return array(
	'site_key'          => 'ahsapkasa',
	'site_label'        => 'Koçist · ahsapkasa.com',
	// Panelde gorunen kisa ad (alan adi olmadan).
	'panel_label'       => 'Ahşap Kasa',

	// Ek gorsel boyutlari: ad => [ genislik, yukseklik, kirp ]. Panel
	// yuklemeleri ve WebP donusturme ag yonetiminde calistigi (tema yuklu
	// olmadigi) icin add_image_size yerine eklenti buradan okur. Hero'nun
	// telefon kirpimlari: ortadan, tam yukseklikte, oran 0.9375 (bkz.
	// ahsapkasa_hero_mobile_source).
	'image_sizes'       => array(
		'ahsapkasa-hero-sm' => array( 1080, 1152, true ),
		'ahsapkasa-hero-md' => array( 1350, 1440, true ),
	),

	// SEO ve GEO sekmesindeki firma bilgisinin ilk degerleri: sitenin kendi
	// iletisim ve alt bilgi alanlarindaki bilgiler. Konum bilinmedigi icin bos.
	'seo_site_defaults' => array(
		// Bu site Kocist'in alt markasi (Ahsap Kasa): ad marka adi, ana kurum
		// parentOrganization ile baglanir. Resmi unvan panelde dogrulanmali.
		'name'        => 'Ahşap Kasa',
		'legal_name'  => 'Koçist Orman Ürünleri İnş. ve İnş. Yap. Malz. San. Tic. Ltd. Şti.',
		'description' => 'Ahşap Kasa, Koçist Orman Ürünleri’nin özel ölçü ahşap kasa markasıdır: ürünün ölçüsüne göre kapalı ve kafes tip ahşap kasa üretir, demonte paketler hâlinde sevk eder.',
		'parent_name' => 'Koçist Orman Ürünleri',
		'parent_url'  => 'https://kocist.com.tr/',
		'phone'       => '+90 212 648 19 19',
		'email'       => 'info@kocist.com.tr',
		'street'      => 'Kestanelik Mahallesi Eski Edirne Asfaltı Cad. 2125/1',
		'district'    => 'Çatalca',
		'city'        => 'İstanbul',
		'country'     => 'TR',
		// sameAs yalniz Ahsap Kasa'nin kendi profilleri; kocist.com.tr ana kurum
		// (parentOrganization), ayni varlik degil.
		'same_as'     => array(),
	),

	'pages'             => array(

		/* ---------------------------------------------------------- *
		 * Tum sayfalarda ortak: ust menu ve alt bilgi
		 * ---------------------------------------------------------- */
		'global' => array(
			'label'      => 'Tüm Sayfalar (Üst Menü, Alt Bilgi)',
			'path'       => '/',
			'components' => array(

				'header' => array(
					'label'  => 'Üst Menü',
					'fields' => array(
						'logo_image' => array( 'label' => 'Logo Görseli', 'type' => 'image', 'default' => 0 ),
						'logo_text'  => array( 'label' => 'Logo Yazısı', 'type' => 'text', 'default' => 'Koçist' ),
						'logo_sub'   => array( 'label' => 'Logo Alt Yazısı', 'type' => 'text', 'default' => 'Orman Ürünleri' ),
						'menu'       => array(
							'label'   => 'Menü Öğeleri',
							'type'    => 'repeater',
							'max'     => 6,
							'fields'  => array(
								'label' => array( 'label' => 'Bağlantı Metni', 'type' => 'text' ),
								'url'   => array( 'label' => 'Bağlantı Adresi', 'type' => 'url' ),
							),
							'default' => array(
								array( 'label' => 'Ana sayfa', 'url' => '/' ),
								array( 'label' => 'Hakkımızda', 'url' => '/hakkimizda/' ),
								array( 'label' => 'Hizmetlerimiz', 'url' => '/hizmetlerimiz/' ),
								array( 'label' => 'SSS', 'url' => '/sss/' ),
								array( 'label' => 'İletişim', 'url' => '/iletisim/' ),
							),
						),
						'whatsapp_label' => array( 'label' => 'WhatsApp Düğmesi Metni', 'type' => 'text', 'default' => 'WhatsApp' ),
						'whatsapp_url'   => array( 'label' => 'WhatsApp Bağlantısı', 'type' => 'url', 'default' => '' ),
						'whatsapp_message' => array( 'label' => 'WhatsApp Hazır Mesajı', 'type' => 'text', 'default' => 'Merhaba, ahşap kasa ürünleriniz hakkında bilgi almak istiyorum.', 'hint' => 'WhatsApp açıldığında yazı kutusunda hazır gelir (bağlantı wa.me ise).' ),
						'cta_label'  => array( 'label' => 'Menü Düğmesi Metni', 'type' => 'text', 'default' => 'Teklif alın' ),
						'cta_url'    => array( 'label' => 'Menü Düğmesi Adresi', 'type' => 'url', 'default' => '/iletisim/' ),
					),
				),

				'footer' => array(
					'label'  => 'Alt Bilgi',
					'fields' => array(
						'tagline'        => array( 'label' => 'Alt Bilgi Metni', 'type' => 'textarea', 'default' => 'Elli yıldır Çatalca’da, ölçüye göre ahşap palet, sandık, kafes ve ambalaj üretiyoruz.' ),
						'phone_label'    => array( 'label' => 'Telefon Metni', 'type' => 'text', 'default' => '0 212 648 19 19' ),
						'phone_url'      => array( 'label' => 'Telefon Bağlantısı', 'type' => 'url', 'default' => 'tel:+902126481919' ),
						'mobile_label'   => array( 'label' => 'Cep Telefonu Metni', 'type' => 'text', 'default' => '0532 374 98 32' ),
						'mobile_url'     => array( 'label' => 'Cep Telefonu Bağlantısı', 'type' => 'url', 'default' => 'tel:+905323749832' ),
						'email_label'    => array( 'label' => 'E-posta Metni', 'type' => 'text', 'default' => 'info@kocist.com.tr' ),
						'email_url'      => array( 'label' => 'E-posta Bağlantısı', 'type' => 'url', 'default' => 'mailto:info@kocist.com.tr' ),
						'address'        => array( 'label' => 'Adres', 'type' => 'textarea', 'default' => "Kestanelik Mahallesi Eski Edirne Asfaltı Cad. 2125/1\nÇatalca, İstanbul" ),
						'nav_title'      => array( 'label' => 'Menü Başlığı', 'type' => 'text', 'default' => 'Sayfalar' ),
						'external_note'  => array( 'label' => 'Diğer Ürünler Metni', 'type' => 'text', 'default' => 'Diğer ürün gruplarımız için' ),
						'external_label' => array( 'label' => 'Diğer Ürünler Bağlantı Metni', 'type' => 'text', 'default' => 'Koçist Orman Ürünleri' ),
						'external_url'   => array( 'label' => 'Diğer Ürünler Adresi', 'type' => 'url', 'default' => 'https://kocist.com.tr/' ),
						'copyright'      => array( 'label' => 'Telif Satırı', 'type' => 'text', 'default' => 'Koçist Orman Ürünleri' ),
						'contact_title'  => array( 'label' => 'İletişim Başlığı', 'type' => 'text', 'default' => 'İletişim' ),
						'rights_text'    => array( 'label' => 'Telif Satırı Sonu', 'type' => 'text', 'default' => 'Tüm hakları saklıdır.' ),
						'domain_label'   => array( 'label' => 'Alt Satırdaki Alan Adı', 'type' => 'text', 'default' => 'ahsapkasa.com' ),
					),
				),
			),
		),

		/* ---------------------------------------------------------- *
		 * Ana sayfa
		 * ---------------------------------------------------------- */
		'home' => array(
			'label'             => 'Ana Sayfa',
			'path'              => '/',
			'sortable_sections' => array( 'intro', 'body', 'family', 'ctaband' ),
			'components'        => array(

				'hero' => array(
					'label'  => 'Giriş (Hero)',
					'fields' => array(
						'title'           => array( 'label' => 'Başlık', 'type' => 'textarea', 'default' => "Ölçüyü siz verin,\nambalajı biz üretelim." ),
						'measure_label'   => array( 'label' => 'Ölçü Çizgisi Yazısı', 'type' => 'text', 'default' => 'istediğiniz her ölçü ve ebatta' ),
						'primary_label'   => array( 'label' => 'Birinci Düğme Metni', 'type' => 'text', 'default' => 'Teklif alın' ),
						'primary_url'     => array( 'label' => 'Birinci Düğme Adresi', 'type' => 'url', 'default' => '/iletisim/' ),
						'secondary_label' => array( 'label' => 'İkinci Düğme Metni', 'type' => 'text', 'default' => 'Ürünlerimizi görün' ),
						'secondary_url'   => array( 'label' => 'İkinci Düğme Adresi', 'type' => 'url', 'default' => '/hizmetlerimiz/' ),
						'slides'          => array(
							'label'   => 'Arka Plan Slaytları',
							'type'    => 'repeater',
							'max'     => 6,
							'fields'  => array(
								'image' => array( 'label' => 'Fotoğraf', 'type' => 'image' ),
							),
							'default' => array(
								array( 'image' => 0 ),
								array( 'image' => 0 ),
								array( 'image' => 0 ),
							),
						),
					),
				),

				'intro' => array(
					'label'  => 'Giriş Paragrafı',
					'fields' => array(
						'title' => array( 'label' => 'Bölüm Başlığı', 'type' => 'text', 'default' => 'Elli yıldır aynı işi yapıyoruz' ),
						'lead' => array( 'label' => 'Öne Çıkan Cümle', 'type' => 'textarea', 'hint' => '[yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => 'Koçist Orman Ürünleri; sektördeki 50 yıllık tecrübesi ile istediğiniz ölçü ve ebatlarda ahşap sandık, ahşap kafes, ahşap palet üretimi yapmaktadır.' ),
						'text' => array( 'label' => 'Paragraf', 'type' => 'textarea', 'hint' => '[yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => 'Elinizdeki ölçüleri, proje çizimini ya da hâlihazırda kullandığınız ambalajı iletin; ürününüze uygun paleti, sandığı veya kafesi tasarlayıp üretelim. Tüm parçaları içeren demonte paketler hâlinde sevk ediyoruz.' ),
					),
				),

				// Ana sayfa govdesi: baslik + metin bloklari (H2). Bos birakilirsa
				// bolum hic basilmaz. Metinde [yazi](/adres/) ya da
				// [yazi](https://kocist.com.tr/...) satir ici baglanti olur.
				'body' => array(
					'label'  => 'Gövde Metni',
					'fields' => array(
						'blocks' => array(
							'label'   => 'Bloklar',
							'type'    => 'repeater',
							'max'     => 6,
							'hint'    => 'Her blok bir ara başlık (H2) ve metin. Boş satır yeni paragraf; [yazı](/adres/) bağlantı olur.',
							'fields'  => array(
								'title' => array( 'label' => 'Ara Başlık', 'type' => 'text' ),
								'text'  => array( 'label' => 'Metin', 'type' => 'textarea' ),
							),
							'default' => array(),
						),
					),
				),

				'family' => array(
					'label'  => 'Ürün Grubu Şeridi',
					'fields' => array(
						'title' => array( 'label' => 'Bölüm Başlığı', 'type' => 'text', 'default' => 'Ürün grubumuz' ),
						'note'  => array( 'label' => 'Bölüm Notu', 'type' => 'text', 'default' => 'Bunlarla sınırlı değil elbette.' ),
						'items' => array(
							'label'   => 'Ürünler',
							'type'    => 'repeater',
							'max'     => 6,
							'fields'  => array(
								'label' => array( 'label' => 'Ürün Adı', 'type' => 'text' ),
								'note'  => array( 'label' => 'Kısa Not', 'type' => 'text' ),
								'image' => array( 'label' => 'Görsel', 'type' => 'image' ),
								'url'   => array( 'label' => 'Bağlantı Adresi', 'type' => 'url' ),
							),
							'default' => array(
								array( 'label' => 'Ahşap palet', 'note' => 'Standart dışı ölçülerde, kardonlu seçenekle', 'image' => 0, 'url' => '/hizmetlerimiz/' ),
								array( 'label' => 'Ahşap sandık', 'note' => 'İhracata uygun, demonte sevk edilebilir', 'image' => 0, 'url' => '/hizmetlerimiz/' ),
								array( 'label' => 'Ahşap kafes', 'note' => 'Ürününüzün ölçüsüne göre kafes iskeleti', 'image' => 0, 'url' => '/hizmetlerimiz/' ),
								array( 'label' => 'Ahşap ambalaj', 'note' => 'Şartnamenize uygun paketleme çözümleri', 'image' => 0, 'url' => '/hizmetlerimiz/' ),
							),
						),
					),
				),

				'ctaband' => array(
					'label'  => 'Teklif Şeridi',
					'fields' => array(
						'title'        => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Ölçülerinizi gönderin, teklifinizi hazırlayalım.' ),
						'text'         => array( 'label' => 'Metin', 'type' => 'textarea', 'default' => 'Ürünün eni, boyu, yüksekliği ve tahmini adedi yeterli. Çiziminiz varsa daha da hızlı ilerleriz.' ),
						'button_label' => array( 'label' => 'Düğme Metni', 'type' => 'text', 'default' => 'Teklif alın' ),
						'button_url'   => array( 'label' => 'Düğme Adresi', 'type' => 'url', 'default' => '/iletisim/' ),
					),
				),
			),
		),

		/* ---------------------------------------------------------- *
		 * Hakkimizda
		 * ---------------------------------------------------------- */
		'about' => array(
			'label'      => 'Hakkımızda',
			'path'       => '/hakkimizda/',
			'components' => array(

				'head' => array(
					'label'  => 'Sayfa Başlığı',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Hakkımızda' ),
						'lead'  => array( 'label' => 'Öne Çıkan Cümle', 'type' => 'textarea', 'default' => 'Elli yıllık tecrübeyle, istediğiniz ölçü ve ebatta ahşap sandık, kafes ve palet üretiyoruz. Kaliteli, dürüst ve hızlı.' ),
						'image' => array( 'label' => 'Arka Plan Fotoğrafı', 'type' => 'image', 'default' => 0 ),
					),
				),

				'story' => array(
					'label'  => 'Firma Metni',
					'fields' => array(
						'title' => array( 'label' => 'Bölüm Başlığı', 'type' => 'text', 'default' => 'Nasıl çalışıyoruz' ),
						'lead'  => array( 'label' => 'Bölüm Alt Metni', 'type' => 'text', 'default' => 'Ölçüden sevkiyata kadar izlenen yol.' ),
						'p1' => array( 'label' => 'Birinci Paragraf', 'type' => 'textarea', 'hint' => '[yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => 'Yeni bir ürün için ya da kullandığınız ambalajın yerine; her ölçüde kereste, palet, sandık ve kafesi ihtiyacınıza göre tasarlar, size sunarız.' ),
						'p2' => array( 'label' => 'İkinci Paragraf', 'type' => 'textarea', 'hint' => '[yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => 'Ölçülerinizi, spesifikasyonları veya proje çizimini alır, en hızlı şekilde üretime geçeriz. Tüm parçaları içeren demonte paketler hâlinde sevk ederiz.' ),
					),
				),

				'purpose' => array(
					'label'  => 'Amacımız',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Amacımız' ),
						'text'  => array( 'label' => 'Metin', 'type' => 'textarea', 'default' => 'En kaliteli malzemeyi en kısa zamanda müşterimizin hizmetine sunmaktır. Bu bağlamda firmamızın çalışmaları daha kaliteli ve daha hesaplı malzemeyi tüketicinin hizmetine sunma ilkesiyle devam etmektedir.' ),
					),
				),

				'quality' => array(
					'label'  => 'Kalite Politikamız',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Kalite Politikamız' ),
						'text'  => array( 'label' => 'Metin', 'type' => 'textarea', 'default' => 'Ürünlerimizi zamanında ve uygun fiyatla teslim ederek müşteri ihtiyaç ve beklentilerini karşılamak; işi ilk seferinde ve her seferinde doğru yapmak; çalışanlarımızın sağlığını ve çevreyi gözetmek; tedarikçilerimizle birlikte sürekli gelişmek.' ),
					),
				),

				// Ana kurum Koçist ile bag: sayfanin sonunda kisa bolum, metin ici
				// baglanti (marka ve konu adiyla, site geneli anahtar kelime degil).
				'group' => array(
					'label'  => 'Koçist ile Bağımız',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Bir Koçist Orman Ürünleri markası' ),
						'text'  => array( 'label' => 'Metin', 'type' => 'textarea', 'hint' => 'Boş satır yeni paragraf; [yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => "Ahşap Kasa, [Koçist Orman Ürünleri](https://kocist.com.tr/)'nin özel ölçü ahşap kasa markasıdır. Kasalarımız Çatalca'daki Koçist tesisinde, yükün ölçüsüne ve ağırlığına göre üretilir.\n\nStandart ve özel ölçü palet, kereste ve hazır sandık modelleri için Koçist'in [ahşap ambalaj ürünlerine](https://kocist.com.tr/kategoriler/ambalaj/) bakabilirsiniz. Firmanın geçmişi, belgeleri ve referansları [Koçist kurumsal sayfasında](https://kocist.com.tr/kurumsal/)." ),
					),
				),
			),
		),

		/* ---------------------------------------------------------- *
		 * Hizmetlerimiz - dortlu kare, ortasinda teklif dugmesi
		 * ---------------------------------------------------------- */
		'services' => array(
			'label'      => 'Hizmetlerimiz',
			'path'       => '/hizmetlerimiz/',
			'components' => array(

				'head' => array(
					'label'  => 'Sayfa Başlığı',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Hizmetlerimiz' ),
						'lead'  => array( 'label' => 'Öne Çıkan Cümle', 'type' => 'textarea', 'default' => 'Dört ürün grubunun hiçbirinde standart ölçü yok. Her iş, sizin verdiğiniz ölçüye göre üretilir.' ),
					),
				),

				'grid' => array(
					'label'  => 'Dörtlü Ürün Karesi',
					'fields' => array(
						'cta_label'    => array( 'label' => 'Ürün Düğmesi Metni', 'type' => 'text', 'default' => 'Bu ürün için teklif al' ),
						'cta_url'      => array( 'label' => 'Ürün Düğmesi Adresi', 'type' => 'url', 'default' => '/iletisim/' ),
						'gallery_count' => array( 'label' => 'Görsel Sayısı Yazısı ({sayi} = görsel sayısı)', 'type' => 'text', 'default' => '{sayi} görsel' ),
						'items'        => array(
							'label'   => 'Ürünler',
							'type'    => 'repeater',
							'max'     => 4,
							'fields'  => array(
								'title'   => array( 'label' => 'Ürün Adı', 'type' => 'text' ),
								'text'    => array( 'label' => 'Açıklama', 'type' => 'textarea' ),
								'image'   => array( 'label' => 'Kapak Görseli', 'type' => 'image' ),
								'image_2' => array( 'label' => '2. Görsel', 'type' => 'image' ),
								'image_3' => array( 'label' => '3. Görsel', 'type' => 'image' ),
								'image_4' => array( 'label' => '4. Görsel', 'type' => 'image' ),
							),
							'default' => array(
								array( 'title' => 'Ahşap palet', 'text' => 'Standart dışı, istediğiniz ölçü ve ebatlarda ahşap palet üretimi yapmaktayız. Kardonlu palet ihtiyaçlarınızda da bizimle irtibat kurabilirsiniz.', 'image' => 0, 'image_2' => 0, 'image_3' => 0, 'image_4' => 0 ),
								array( 'title' => 'Ahşap sandık', 'text' => 'Standart dışı, istediğiniz ölçü ve ebatlarda ahşap sandık üretimi yapmaktayız. Fiyatlarımız ve cazip tekliflerimiz için lütfen bizimle irtibat kurunuz.', 'image' => 0 ),
								array( 'title' => 'Ahşap kafes', 'text' => 'Standart dışı, istediğiniz ölçü ve ebatlarda ahşap kafes üretimi yapmaktayız. Size özel teklif ve cazip fiyat seçeneklerimiz için lütfen bizimle irtibat kurunuz.', 'image' => 0 ),
								array( 'title' => 'Ahşap ambalaj', 'text' => 'İhracat şartnamenize uygun, ölçüye göre ahşap ambalaj çözümleri üretiyoruz. Parçaları içeren demonte paketler hâlinde sevk ediyoruz.', 'image' => 0 ),
							),
						),
					),
				),

				'note' => array(
					'label'  => 'Sayfa Sonu Notu',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Ürün grubumuz bunlarla sınırlı değil.' ),
						'text'  => array( 'label' => 'Metin', 'type' => 'textarea', 'hint' => '[yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => 'Özel boy ve ebatta kereste ile aradığınız başka bir ahşap ambalaj çözümü varsa yazın; üretilebilirliğini birlikte değerlendirelim.' ),
					),
				),

				// Koçist'teki karsilik gelen urun ve rehber sayfalari: her baglanti
				// kendi konusuna gider (palet, sandik, kafes, ISPM-15).
				'group' => array(
					'label'  => 'Koçist Ürün Sayfaları',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Koçist’te ürün ürün inceleyin' ),
						'text'  => array( 'label' => 'Metin', 'type' => 'textarea', 'hint' => 'Boş satır yeni paragraf; [yazı](/adres/) ya da [yazı](https://…) bağlantı olur.', 'default' => "Ahşap Kasa, Koçist Orman Ürünleri'nin kasa markasıdır. Hazır modelleri, ölçüleri ve fotoğrafları ana firmamızın sitesinde görebilirsiniz: [ahşap palet çeşitleri](https://kocist.com.tr/kategoriler/ambalaj/ahsap-palet/), [sanayi ve ihracat sandıkları](https://kocist.com.tr/kategoriler/ambalaj/ahsap-sandik/) ve [ahşap kafes modelleri](https://kocist.com.tr/kategoriler/ambalaj/ahsap-kafes/).\n\nYurt dışına gidecek yükler için ısıl işlem damgasının ne anlama geldiğini Koçist'in [ISPM 15 rehberinde](https://kocist.com.tr/ispm-15-nedir-damga-nasil-okunur/) anlattık." ),
					),
				),
			),
		),

		/*
		 * Sik sorulan sorular (/sss/). Cevaplar yalnizca sitenin mevcut
		 * metinlerinden (hizmetler, hakkimizda, teklif formu). Cevabi bos
		 * soru firmadan cevap bekliyor (DEVAM.md): sitede ve arama verisinde
		 * gorunmez. Menudeki SSS baglantisi yalnizca cevapli soru varken
		 * gorunur (functions.php).
		 */
		'faq' => array(
			'label'      => 'Sık Sorulan Sorular',
			'path'       => '/sss/',
			'seo_source' => array(
				'type'        => 'FAQPage',
				'questions'   => 'items.rows',
				'title'       => 'head.title',
				'description' => 'head.lead',
			),
			'components' => array(
				'head'  => array(
					'label'  => 'Sayfa Başlığı',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Sık sorulan sorular' ),
						'lead' => array( 'label' => 'Açıklama', 'type' => 'textarea', 'default' => 'Ölçüye göre ahşap palet, sandık, kafes ve ambalaj hakkında en çok sorulanlar.' ),
					),
				),
				'items' => array(
					'label'  => 'Sorular',
					'fields' => array(
						'rows' => array(
							'label'   => 'Soru ve Cevaplar',
							'type'    => 'repeater',
							'max'     => 40,
							'hint'    => 'Cevabı boş soru sitede ve arama verisinde görünmez; cevabı firmadan gelince doldurun. Aynı grup adı bir başlık altında toplanır.',
							'fields'  => array(
								'group'    => array( 'label' => 'Grup', 'type' => 'text' ),
								'question' => array( 'label' => 'Soru', 'type' => 'text' ),
								'answer'   => array( 'label' => 'Cevap', 'type' => 'textarea' ),
							),
							'default' => array(
								array( 'group' => 'Ürünler', 'question' => 'Hangi ürünleri üretiyorsunuz?', 'answer' => 'Ahşap palet (standart dışı ölçülerde, kardonlu seçenekle), ahşap sandık (ihracata uygun, demonte sevk edilebilir), ahşap kafes (ürününüzün ölçüsüne göre) ve ihracat şartnamenize uygun ahşap ambalaj. Özel boy ve ebatta kereste ya da başka bir ahşap ambalaj çözümü arıyorsanız yazın; üretilebilirliğini birlikte değerlendirelim.' ),
								array( 'group' => 'Ürünler', 'question' => 'Standart ölçüde ürününüz var mı?', 'answer' => 'Dört ürün grubunun hiçbirinde standart ölçü yok. Her iş, sizin verdiğiniz ölçüye göre üretilir.' ),
								array( 'group' => 'Ürünler', 'question' => 'Kullandığım ambalajı örnek olarak gönderebilir miyim?', 'answer' => 'Evet. Elinizdeki ölçüleri, proje çizimini ya da hâlihazırda kullandığınız ambalajı iletin; ürününüze uygun paleti, sandığı veya kafesi tasarlayıp üretelim.' ),
								array( 'group' => 'Ürünler', 'question' => 'İhracat için ısıl işlem (ISPM 15) yapıyor musunuz?', 'answer' => '' ),
								array( 'group' => 'Sipariş', 'question' => 'Teklif için ne göndermeliyim?', 'answer' => 'Ürünün eni, boyu, yüksekliği ve tahmini adedi yeterli; örneğin 120 × 80 × 100 cm, yaklaşık 50 adet. Çiziminiz varsa e-postayla gönderin, daha da hızlı ilerleriz.' ),
								array( 'group' => 'Sipariş', 'question' => 'Ürünler nasıl sevk ediliyor?', 'answer' => 'Tüm parçaları içeren demonte paketler hâlinde sevk ediyoruz.' ),
								array( 'group' => 'Sipariş', 'question' => 'Üretim ve teslim ne kadar sürer?', 'answer' => '' ),
								array( 'group' => 'Sipariş', 'question' => 'Teslimat hangi bölgelere yapılıyor?', 'answer' => '' ),
								array( 'group' => 'Sipariş', 'question' => 'Ödeme nasıl yapılır?', 'answer' => '' ),
							),
						),
					),
				),
				'more'  => array(
					'label'  => 'Kapanış',
					'fields' => array(
						'group_other' => array( 'label' => 'Grubu boş sorular için grup adı', 'type' => 'text', 'default' => 'Genel' ),
						'text'        => array( 'label' => 'Kapanış satırı (yanındaki numara sitenin telefonudur)', 'type' => 'text', 'default' => 'Sorunuzun cevabı burada yoksa arayın:' ),
					),
				),
			),
		),

		/* ---------------------------------------------------------- *
		 * Iletisim
		 * ---------------------------------------------------------- */
		'contact' => array(
			'label'      => 'İletişim',
			'path'       => '/iletisim/',
			'components' => array(

				'head' => array(
					'label'  => 'Sayfa Başlığı',
					'fields' => array(
						'title' => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'İletişim' ),
						'lead'  => array( 'label' => 'Öne Çıkan Cümle', 'type' => 'textarea', 'default' => 'Ürünün ölçülerini ve tahmini adedi yazın, teklifinizi hazırlayalım.' ),
					),
				),

				'details' => array(
					'label'  => 'İletişim Bilgileri',
					'fields' => array(
						'phone_title'   => array( 'label' => 'Telefon Başlığı', 'type' => 'text', 'default' => 'Müşteri hizmetleri' ),
						'phone_icon'    => array( 'label' => 'Telefon İkonu', 'type' => 'icon', 'default' => 'phone' ),
						'phone_label'   => array( 'label' => 'Telefon', 'type' => 'text', 'default' => '0 212 648 19 19' ),
						'phone_url'     => array( 'label' => 'Telefon Bağlantısı', 'type' => 'url', 'default' => 'tel:+902126481919' ),
						'mobile_title'  => array( 'label' => 'Cep Telefonu Başlığı', 'type' => 'text', 'default' => 'Cep ve WhatsApp' ),
						'mobile_icon'   => array( 'label' => 'Cep Telefonu İkonu', 'type' => 'icon', 'default' => 'whatsapp' ),
						'mobile_label'  => array( 'label' => 'Cep Telefonu', 'type' => 'text', 'default' => '0532 374 98 32' ),
						'mobile_url'    => array( 'label' => 'Cep Telefonu Bağlantısı', 'type' => 'url', 'default' => 'tel:+905323749832' ),
						'email_title'   => array( 'label' => 'E-posta Başlığı', 'type' => 'text', 'default' => 'E-posta' ),
						'email_icon'    => array( 'label' => 'E-posta İkonu', 'type' => 'icon', 'default' => 'mail' ),
						'email_label'   => array( 'label' => 'E-posta', 'type' => 'text', 'default' => 'info@kocist.com.tr' ),
						'email_url'     => array( 'label' => 'E-posta Bağlantısı', 'type' => 'url', 'default' => 'mailto:info@kocist.com.tr' ),
						'address_title' => array( 'label' => 'Adres Başlığı', 'type' => 'text', 'default' => 'Merkez ofis ve atölye' ),
						'address_icon'  => array( 'label' => 'Adres İkonu', 'type' => 'icon', 'default' => 'pin' ),
						'address'       => array( 'label' => 'Adres', 'type' => 'textarea', 'default' => "Kestanelik Mahallesi Eski Edirne Asfaltı Cad. 2125/1\nÇatalca, İstanbul" ),
						'hours_title'   => array( 'label' => 'Çalışma Saatleri Başlığı', 'type' => 'text', 'default' => 'Çalışma saatleri' ),
						'hours_icon'    => array( 'label' => 'Çalışma Saatleri İkonu', 'type' => 'icon', 'default' => 'clock' ),
						'hours'         => array( 'label' => 'Çalışma Saatleri', 'type' => 'text', 'default' => 'Hafta içi 08:00 – 18:00' ),
					),
				),

				'form' => array(
					'label'  => 'Teklif Formu',
					'fields' => array(
						'title'         => array( 'label' => 'Form Başlığı', 'type' => 'text', 'default' => 'Teklif isteyin' ),
						'note'          => array( 'label' => 'Form Açıklaması', 'type' => 'textarea', 'default' => 'Ölçü alanına en, boy ve yükseklik yazmanız yeterli. Çiziminiz varsa e-posta ile de gönderebilirsiniz.' ),
						'name_label'    => array( 'label' => 'Ad Soyad Etiketi', 'type' => 'text', 'default' => 'Ad soyad' ),
						'company_label' => array( 'label' => 'Firma Etiketi', 'type' => 'text', 'default' => 'Firma' ),
						'email_label'   => array( 'label' => 'E-posta Etiketi', 'type' => 'text', 'default' => 'E-posta' ),
						'phone_label'   => array( 'label' => 'Telefon Etiketi', 'type' => 'text', 'default' => 'Telefon' ),
						'product_label' => array( 'label' => 'Ürün Etiketi', 'type' => 'text', 'default' => 'Hangi ürün' ),
						'size_label'    => array( 'label' => 'Ölçü Etiketi', 'type' => 'text', 'default' => 'Ölçüler ve adet' ),
						'size_hint'     => array( 'label' => 'Ölçü Alanı İpucu', 'type' => 'text', 'default' => 'Örn. 120 × 80 × 100 cm, yaklaşık 50 adet' ),
						'message_label' => array( 'label' => 'Mesaj Etiketi', 'type' => 'text', 'default' => 'Eklemek istedikleriniz' ),
						'submit_label'  => array( 'label' => 'Gönder Düğmesi Metni', 'type' => 'text', 'default' => 'Teklif isteğini gönder' ),
						'privacy_note'  => array( 'label' => 'Gizlilik Notu', 'type' => 'text', 'default' => 'Bilgileriniz yalnızca teklifinizi hazırlamak için kullanılır.' ),
						'success_title' => array( 'label' => 'Başarı Başlığı', 'type' => 'text', 'default' => 'Teklif isteğiniz bize ulaştı.' ),
						'success_text'  => array( 'label' => 'Başarı Metni', 'type' => 'textarea', 'default' => 'En kısa sürede dönüş yapacağız. Acele bir işse 0 212 648 19 19 numaralı telefondan da ulaşabilirsiniz.' ),
						'product_placeholder' => array( 'label' => 'Ürün Seçimi Boş Seçenek', 'type' => 'text', 'default' => 'Seçin' ),
						'new_request_label'   => array( 'label' => 'Yeni İstek Düğmesi Metni', 'type' => 'text', 'default' => 'Yeni bir istek gönderin' ),
					),
				),
			),
		),

		/* ---------------------------------------------------------- *
		 * Bulunamayan sayfa (404). Onizleme adresi bilerek olmayan bir sayfa.
		 * ---------------------------------------------------------- */
		'notfound' => array(
			'label'      => '404 Sayfası',
			'path'       => '/bulunamadi-404/',
			// Gizli: sekme listesinde yok, "Sayfa bul" ile acilir; SEO listelerine (llms.txt) girmez.
			'hidden'     => true,
			'components' => array(
				'head' => array(
					'label'  => 'Sayfa Metinleri',
					'fields' => array(
						'code'       => array( 'label' => 'Üst Etiket', 'type' => 'text', 'default' => '404' ),
						'title'      => array( 'label' => 'Başlık', 'type' => 'text', 'default' => 'Aradığınız sayfa burada değil.' ),
						'text'       => array( 'label' => 'Açıklama', 'type' => 'textarea', 'default' => 'Bağlantı eski olabilir. Ürünlerimize hizmetlerimiz sayfasından, teklif için iletişim sayfasından ulaşabilirsiniz.' ),
						'home_label' => array( 'label' => 'Ana Sayfa Düğmesi Metni', 'type' => 'text', 'default' => 'Ana sayfaya dön' ),
						'cta_label'  => array( 'label' => 'Teklif Düğmesi Metni', 'type' => 'text', 'default' => 'Teklif alın' ),
					),
				),
			),
		),
	),
);
