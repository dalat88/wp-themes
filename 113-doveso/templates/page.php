<?php
defined( 'ABSPATH' ) || exit;

$dvs_html = dvs_view( is_404() ? array( 'type' => '404' ) : ( dvs_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="dvs-frameset" tabindex="-1">
	<?php echo $dvs_html; ?>
</main>
<?php
get_footer();
