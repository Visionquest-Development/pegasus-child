<?php
/**
 * Blog index ("Blog & News" posts page) — child override of pegasus/index.php.
 *
 * Adds a page title and intro, and shows posts as cards in a grid
 * (see the BLOG GRID rules in style.css). Uses the main query, so the
 * number of posts per page follows Settings > Reading.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cg_container_class = ( 'on' === pegasus_get_option( 'full_container_chk' ) ) ? 'container-fluid' : 'container';
$cg_sidebar_left    = ( 'on' === pegasus_get_option( 'sidebar_left_chk' ) );
$cg_both_sidebars   = ( 'on' === pegasus_get_option( 'both_sidebar_chk' ) );
$cg_content_class   = $cg_both_sidebars ? 'col-12 col-lg-6' : 'col-12 col-lg-9';

$cg_blog_page_id = (int) get_option( 'page_for_posts' );
$cg_blog_title   = $cg_blog_page_id ? get_the_title( $cg_blog_page_id ) : __( 'Blog & News', 'pegasus-child' );
$cg_blog_intro   = $cg_blog_page_id ? get_post_field( 'post_excerpt', $cg_blog_page_id ) : '';
if ( '' === trim( (string) $cg_blog_intro ) ) {
	$cg_blog_intro = __( 'Articles, event news and practical guidance on records and information management from the Cadence Group team.', 'pegasus-child' );
}
?>

<div id="page-wrap">
	<div class="<?php echo esc_attr( $cg_container_class ); ?>">
		<div class="row">
			<?php
				if ( $cg_both_sidebars && $cg_sidebar_left ) {
					get_sidebar( 'left' );
				} elseif ( $cg_sidebar_left ) {
					get_sidebar( 'right' );
				}
			?>

			<div class="<?php echo esc_attr( $cg_content_class ); ?>">
				<div class="inner-content">
					<header class="page-header cg-blog-header">
						<h1><?php echo esc_html( $cg_blog_title ); ?></h1>
						<p class="cg-blog-intro"><?php echo esc_html( $cg_blog_intro ); ?></p>
					</header>

					<?php if ( have_posts() ) : ?>
						<div class="cg-blog-grid">
							<?php
								while ( have_posts() ) :
									the_post();
									get_template_part( 'templates/content_item', 'content-item' );
								endwhile;
							?>
						</div>
						<?php
							if ( function_exists( 'wp_bootstrap_posts_pagination' ) ) {
								echo '<div class="cg-blog-pagination">';
								wp_bootstrap_posts_pagination();
								echo '</div>';
							}
						?>
					<?php else : ?>
						<p><?php esc_html_e( 'No posts have been published yet.', 'pegasus-child' ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<?php
				if ( $cg_both_sidebars ) {
					get_sidebar( 'right' );
				}
				if ( ! $cg_sidebar_left ) {
					get_sidebar( 'right' );
				}
			?>
		</div><!-- end row -->
	</div><!-- end container -->
</div><!-- end page wrap -->

<?php get_footer(); ?>
