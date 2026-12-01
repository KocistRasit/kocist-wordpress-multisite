/**
 * Kereste siteleri: ust menu, teklif penceresi ve urun galerisi. Hepsi JavaScript olmadan da calisan HTML'in ustune eklenir:
 * teklif dugmeleri iletisim sayfasindaki forma giden normal baglantidir.
 */
( function () {
	'use strict';

	/* ---------------- Mobil menu ---------------- */
	var toggle = document.querySelector( '[data-nav-toggle]' );
	var panel = document.querySelector( '[data-nav-panel]' );

	if ( toggle && panel ) {
		toggle.addEventListener( 'click', function () {
			var open = panel.hidden;
			panel.hidden = ! open;
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-label', open ? 'Menüyü kapat' : 'Menüyü aç' );
		} );
	}

	/* ---------------- Teklif penceresi ---------------- */
	var dialog = document.querySelector( '[data-kr-dialog]' );

	var fillForm = function ( scope, product ) {
		var select = scope.querySelector( '[data-kr-product]' );

		if ( select && product ) {
			select.value = product;
		}
	};

	document.addEventListener( 'click', function ( event ) {
		var trigger = event.target.closest( '[data-kr-quote]' );

		if ( ! trigger ) {
			return;
		}

		var product = trigger.getAttribute( 'data-kr-product-name' ) || '';

		// Iletisim sayfasinda pencere yok; form sayfada, oraya kaydirip doldur.
		if ( ! dialog || 'function' !== typeof dialog.showModal ) {
			var inline = document.getElementById( 'teklif' );

			if ( inline ) {
				event.preventDefault();
				fillForm( inline, product );
				inline.scrollIntoView( { behavior: 'smooth' } );
			}

			return;
		}

		event.preventDefault();
		fillForm( dialog, product );
		dialog.showModal();

		var first = dialog.querySelector( 'input:not([type=hidden]):not([tabindex="-1"])' );
		if ( first ) {
			first.focus();
		}
	} );

	if ( dialog ) {
		// Gonderimden sonra (hata ya da basari) pencere kendiliginden acilir.
		if ( dialog.hasAttribute( 'data-open-on-load' ) && 'function' === typeof dialog.showModal ) {
			dialog.showModal();
		}

		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );
	}

	/* ---------------- Urun galerisi ve buyutme ---------------- */
	var lightbox = document.querySelector( '[data-kr-lightbox]' );

	document.querySelectorAll( '[data-kr-gallery]' ).forEach( function ( holder ) {
		var gallery = [];

		try {
			gallery = JSON.parse( holder.getAttribute( 'data-kr-gallery' ) ) || [];
		} catch ( e ) {
			gallery = [];
		}

		var main = holder.querySelector( '[data-kr-main]' );
		var mainImage = holder.querySelector( '[data-kr-main-image]' );
		var thumbs = holder.querySelectorAll( '[data-kr-thumb]' );

		thumbs.forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function () {
				var index = parseInt( thumb.getAttribute( 'data-kr-thumb' ), 10 ) || 0;

				if ( ! gallery[ index ] ) {
					return;
				}

				mainImage.src = gallery[ index ].url;
				mainImage.alt = gallery[ index ].alt || '';
				main.setAttribute( 'data-kr-open', String( index ) );
				thumbs.forEach( function ( other ) {
					other.setAttribute( 'aria-pressed', other === thumb ? 'true' : 'false' );
				} );
			} );
		} );

		// Panel onizlemesinde gorsele tiklamak alan duzenleyicisini acar;
		// buyutme penceresi araya girmesin.
		if ( ! main || ! lightbox || 'function' !== typeof lightbox.showModal || document.body.classList.contains( 'nwcs-preview-mode' ) ) {
			return;
		}

		var image = lightbox.querySelector( '[data-kr-lightbox-image]' );
		var caption = lightbox.querySelector( '[data-kr-lightbox-caption]' );
		var nav = lightbox.querySelector( '[data-kr-lightbox-nav]' );
		var root = document.documentElement;
		var at = 0;
		var returnTo = null;
		var show;

		// Pencere icinde ikinci kademe yakinlastirma (assets/zoom.js).
		var zoom = 'function' === typeof window.woodZoom
			? window.woodZoom( lightbox.querySelector( '[data-kr-zoom-stage]' ), image, {
				in: lightbox.querySelector( '[data-kr-zoom-in]' ),
				out: lightbox.querySelector( '[data-kr-zoom-out]' ),
				reset: lightbox.querySelector( '[data-kr-zoom-reset]' ),
				level: lightbox.querySelector( '[data-kr-zoom-level]' ),
				// Telefonda parmakla yana kaydirinca onceki / sonraki gorsel.
				swipe: function ( direction ) {
					if ( gallery.length > 1 ) {
						show( at + direction );
					}
				},
			} )
			: null;

		show = function ( index ) {
			at = ( index + gallery.length ) % gallery.length;
			if ( zoom ) {
				zoom.reset();
			}
			image.src = gallery[ at ].full || gallery[ at ].url;
			image.alt = gallery[ at ].alt || '';
			caption.textContent = gallery[ at ].alt || '';
			nav.hidden = gallery.length < 2;
		};

		// Fareyle buyuk gorselin uzerine gelince imlecin oldugu yer buyur (yalnizca fare).
		var lens = function ( event ) {
			if ( 'mouse' !== event.pointerType || ! main.querySelector( 'img' ) ) {
				return;
			}

			var box = main.getBoundingClientRect();

			main.style.setProperty( '--zx', ( ( event.clientX - box.left ) / box.width * 100 ) + '%' );
			main.style.setProperty( '--zy', ( ( event.clientY - box.top ) / box.height * 100 ) + '%' );
			main.classList.add( 'is-lens' );
		};

		main.addEventListener( 'pointerenter', lens );
		main.addEventListener( 'pointermove', lens );
		main.addEventListener( 'pointerleave', function () {
			main.classList.remove( 'is-lens' );
		} );

		main.addEventListener( 'click', function () {
			main.classList.remove( 'is-lens' );

			// Gorsel yoksa (yer tutucu) buyutulecek bir sey yok.
			if ( ! main.querySelector( 'img' ) ) {
				return;
			}
			show( parseInt( main.getAttribute( 'data-kr-open' ), 10 ) || 0 );
			returnTo = document.activeElement;

			// Arkadaki sayfa kaymasin; kaybolan kaydirma cubugunun yeri korunur.
			root.style.paddingRight = ( window.innerWidth - root.clientWidth ) + 'px';
			root.style.overflow = 'hidden';

			lightbox.showModal();
		} );

		lightbox.addEventListener( 'close', function () {
			root.style.overflow = '';
			root.style.paddingRight = '';

			if ( returnTo && returnTo.isConnected ) {
				returnTo.focus();
			}
		} );

		lightbox.querySelector( '[data-kr-lightbox-prev]' ).addEventListener( 'click', function () { show( at - 1 ); } );
		lightbox.querySelector( '[data-kr-lightbox-next]' ).addEventListener( 'click', function () { show( at + 1 ); } );

		lightbox.addEventListener( 'keydown', function ( event ) {
			if ( zoom && zoom.key( event ) ) {
				return;
			}

			if ( gallery.length < 2 ) {
				return;
			}

			if ( 'ArrowRight' === event.key ) {
				event.preventDefault();
				show( at + 1 );
			} else if ( 'ArrowLeft' === event.key ) {
				event.preventDefault();
				show( at - 1 );
			}
		} );

		lightbox.addEventListener( 'click', function ( event ) {
			if ( event.target === lightbox ) {
				lightbox.close();
			}
		} );
	} );
	/* ---------------- Olcum olaylari (GA4) ----------------
	 * Yalnizca sitede olcum kodu varsa (panelde GA4 kimligi girildiyse,
	 * functions.php kr_analytics_head) window.gtag tanimlidir; yoksa hicbir
	 * sey yapilmaz. Onay verilmeden gtag.js yuklenmez: olaylar sirada bekler,
	 * onaysiz hicbir veri gitmez. Kisisel veri (numara, ad) gonderilmez.
	 */
	document.addEventListener( 'click', function ( event ) {
		if ( 'function' !== typeof window.gtag || ! event.target.closest ) {
			return;
		}

		var where = function ( el ) {
			var marked = el.closest( '[data-konum]' );

			if ( marked ) {
				return marked.getAttribute( 'data-konum' );
			}

			return el.closest( 'header' ) ? 'ust_menu' : el.closest( 'footer' ) ? 'alt_bilgi' : el.closest( 'dialog' ) ? 'teklif_penceresi' : 'sayfa';
		};

		var quote = event.target.closest( '[data-kr-quote]' );

		if ( quote ) {
			window.gtag( 'event', 'open_quote_form', { product: quote.getAttribute( 'data-kr-product-name' ) || '', location: where( quote ) } );
			return;
		}

		var link = event.target.closest( 'a[href]' );

		if ( ! link ) {
			return;
		}

		var href = link.getAttribute( 'href' ) || '';
		var name = '';

		if ( 0 === href.indexOf( 'tel:' ) ) {
			name = 'click_phone';
		} else if ( /wa\.me\/|whatsapp\.com/i.test( href ) ) {
			name = 'click_whatsapp';
		} else if ( 0 === href.indexOf( 'mailto:' ) ) {
			name = 'click_email';
		}

		if ( name ) {
			window.gtag( 'event', name, { location: where( link ) } );
		}
	} );
}() );
