<?php
/**
 * 404 Page Template (child override)
 *
 * Short, branded "page not found": friendly line, search box and buttons back
 * to the key pages. No sidebar, so the long contact form does not appear here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cg_404_links = array(
	array( 'label' => __( 'Home', 'pegasus-child' ),         'url' => home_url( '/' ) ),
	array( 'label' => __( 'Services', 'pegasus-child' ),     'url' => pegasus_child_page_url( 'services' ) ),
	array( 'label' => __( 'White Papers', 'pegasus-child' ), 'url' => pegasus_child_page_url( 'about/white-papers' ) ),
	array( 'label' => __( 'Contact Us', 'pegasus-child' ),   'url' => pegasus_child_page_url( 'contact' ) ),
);
?>

<div id="page-wrap">
	<div class="container">
		<div class="cg-404">
			<p class="cg-404-code" aria-hidden="true">404</p>
			<h1><?php esc_html_e( "We can't find that page", 'pegasus-child' ); ?></h1>
			<p class="cg-404-lead"><?php esc_html_e( 'The page may have moved or the link may be out of date. Try a search, or head to one of these pages:', 'pegasus-child' ); ?></p>

			<div class="cg-404-search">
				<?php get_search_form(); ?>
			</div>

			<div class="cg-404-buttons">
				<?php foreach ( $cg_404_links as $cg_404_link ) : ?>
					<?php if ( $cg_404_link['url'] ) : ?>
						<a class="btn" href="<?php echo esc_url( $cg_404_link['url'] ); ?>"><?php echo esc_html( $cg_404_link['label'] ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div><!-- end container -->
</div><!-- end page wrap -->

<?php get_footer(); ?>
