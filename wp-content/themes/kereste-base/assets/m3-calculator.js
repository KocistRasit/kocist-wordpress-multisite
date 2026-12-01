/**
 * Kereste m3 hesaplayicisi ([kr_m3_hesap], template-parts/m3-calculator.php).
 * Virgullu ondalik kabul eder; "1 m3'te tam adet" kayan nokta hatasina karsi
 * Math.floor(1 / parca + 1e-9) ile (1 / 0,02 = 49,999... cikabilir).
 */
( function () {
	'use strict';

	document.querySelectorAll( '[data-kr-m3]' ).forEach( function ( root ) {
		var form = root.querySelector( '[data-kr-m3-form]' );
		var rows = root.querySelector( '[data-rows]' );
		var tpl = root.querySelector( '[data-row-tpl]' );
		var unit = root.querySelector( '[data-unit]' );
		var waste = root.querySelector( '[data-waste]' );
		var fmt = new Intl.NumberFormat( 'tr-TR', { maximumFractionDigits: 4 } );

		if ( ! form || ! rows || ! tpl ) {
			return;
		}

		form.hidden = false;
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
		} );

		function num( el ) {
			var v = parseFloat( String( el.value ).replace( /\s/g, '' ).replace( ',', '.' ) );
			return isFinite( v ) && v > 0 ? v : 0;
		}

		function calc() {
			var div = Number( unit.value );
			var total = 0;

			rows.querySelectorAll( 'tr' ).forEach( function ( tr ) {
				var t = num( tr.querySelector( '[data-t]' ) ) / div;
				var w = num( tr.querySelector( '[data-w]' ) ) / div;
				var l = num( tr.querySelector( '[data-l]' ) );
				var n = Math.floor( num( tr.querySelector( '[data-n]' ) ) );
				var piece = t * w * l;
				var vol = piece * n;

				total += vol;
				tr.querySelector( '[data-vol]' ).textContent = fmt.format( vol );
				tr.querySelector( '[data-per]' ).textContent = piece > 0 ? String( Math.floor( 1 / piece + 1e-9 ) ) : '–';
			} );

			var wp = num( waste );
			root.querySelector( '[data-total]' ).textContent = fmt.format( total );
			root.querySelector( '[data-total-waste]' ).hidden = ! ( wp > 0 );
			root.querySelector( '[data-total-w]' ).textContent = fmt.format( total * ( 1 + wp / 100 ) );
		}

		function addRow() {
			rows.appendChild( tpl.content.cloneNode( true ) );
			calc();
		}

		root.addEventListener( 'input', calc );
		root.addEventListener( 'change', calc );
		root.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '[data-add]' ) ) {
				addRow();
			}

			var del = e.target.closest( '[data-del]' );

			if ( del && rows.children.length > 1 ) {
				del.closest( 'tr' ).remove();
				calc();
			}
		} );

		addRow();
	} );
}() );
