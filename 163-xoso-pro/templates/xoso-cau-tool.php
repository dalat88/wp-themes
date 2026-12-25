<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$type = generate_xoso_current_cau_tool();
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output"><h1><?php echo esc_html($type==='index'?'Thống kê cầu':(generate_xoso_cau_tool_types()[$type]['label']??'Thống kê cầu')); ?></h1>
	<?php generate_xoso_render_cau_tool_page( $type ); ?>
</div></article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
