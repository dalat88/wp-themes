<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php
		do_action( 'generate_before_main_content' );
		if ( have_posts() ) {
			generate_xoso_render_post_cards( $GLOBALS['wp_query']->posts );
			do_action( 'generate_after_loop', 'archive' );
		} else {
			generate_do_template_part( 'none' );
		}
		do_action( 'generate_after_main_content' );
		?>
	</main>
</div>
<?php
do_action( 'generate_after_primary_content_area' );
generate_construct_sidebars();
get_footer();
