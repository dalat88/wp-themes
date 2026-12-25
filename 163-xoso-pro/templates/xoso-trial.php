<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mode = generate_xoso_current_trial_page();
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output">
	<?php generate_xoso_render_trial_page( $mode ); ?>
</div></article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
