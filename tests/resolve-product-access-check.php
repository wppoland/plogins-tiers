<?php
/**
 * An explicit product ID in [tiers_table] or the block must not render prices
 * of a draft, private or password-protected product to someone who cannot read it.
 *
 * existing-checked: tests/tier-pricing-check.php - it stubs a different WC surface (cart math), access needs its own stubs.
 *
 * Run: php tests/resolve-product-access-check.php
 */

declare(strict_types=1);

// phpcs:disable
namespace {
	define( 'ABSPATH', __DIR__ . '/' );

	class WC_Product {
		public function __construct( private int $id, private int $parent = 0 ) {}
		public function get_id() { return $this->id; }
		public function get_parent_id() { return $this->parent; }
	}

	// id => [status, password_required, user_can_read].
	$GLOBALS['posts'] = array(
		1 => array( 'publish', false, true ),
		2 => array( 'draft', false, false ),
		3 => array( 'private', false, false ),
		4 => array( 'publish', true, true ),
		5 => array( 'draft', false, true ),
	);

	function wc_get_product( $id ) { return 6 === $id ? new WC_Product( 6, 2 ) : ( isset( $GLOBALS['posts'][ $id ] ) ? new WC_Product( $id ) : false ); }
	function get_post_status( $id ) { return $GLOBALS['posts'][ $id ][0]; }
	function post_password_required( $id ) { return $GLOBALS['posts'][ $id ][1]; }
	function current_user_can( $cap, $id ) { return $GLOBALS['posts'][ $id ][2]; }

	require __DIR__ . '/../autoload.php';

	$service = ( new ReflectionClass( Tiers\Service\TiersService::class ) )->newInstanceWithoutConstructor();
	$resolve = new ReflectionMethod( $service, 'resolve_product' );

	$expect = array( 1 => true, 2 => false, 3 => false, 4 => false, 5 => true, 6 => false, 99 => false );
	$fail   = 0;
	foreach ( $expect as $id => $visible ) {
		$got = null !== $resolve->invoke( $service, $id );
		if ( $got !== $visible ) {
			fwrite( STDERR, "FAIL: product $id visible=" . var_export( $got, true ) . "\n" );
			$fail = 1;
		}
	}
	echo $fail ? '' : "OK\n";
	exit( $fail );
}
