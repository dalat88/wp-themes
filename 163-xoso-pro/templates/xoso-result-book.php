<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$region = generate_xoso_current_result_book_region();
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output">
	<?php generate_xoso_render_result_book_page( $region ); ?>
</div></article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
