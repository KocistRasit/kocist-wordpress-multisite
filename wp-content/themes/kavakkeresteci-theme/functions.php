<?php
/**
 * Kavak Keresteci cocuk temasi. Ana tema (kereste-base) functions.php'si de
 * yuklenir; burada yalnizca bu siteye ozgu ekler var.
 *
 * - inc/rehber.php: kavak kereste rehber sayfalari (fiyat, ozellikler,
 *   metrekup hesabi, palet ve sandik) ve onlarin SSS isareti.
 * - inc/grup.php: ana firma (kocist.com.tr) baglantilari; alt bilgi marka
 *   satiri ve Hakkimizda paragrafi.
 */

defined( 'ABSPATH' ) || exit;

require_once get_stylesheet_directory() . '/inc/rehber.php';
require_once get_stylesheet_directory() . '/inc/grup.php';
