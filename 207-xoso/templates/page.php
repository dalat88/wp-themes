<?php
defined( 'ABSPATH' ) || exit;

$xs_html = xs_view( is_404() ? array( 'type' => '404' ) : ( xs_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="xs-site" tabindex="-1">
	<?php echo $xs_html; ?>
</main>
<?php
get_footer();
