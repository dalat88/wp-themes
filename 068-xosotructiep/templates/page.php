<?php
defined( 'ABSPATH' ) || exit;

$xtt_html = xtt_view( is_404() ? array( 'type' => '404' ) : ( xtt_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="xtt-outer" tabindex="-1">
	<?php echo $xtt_html; ?>
</main>
<?php
get_footer();
