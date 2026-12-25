<?php
defined( 'ABSPATH' ) || exit;

$tkx_html = tkx_view( is_404() ? array( 'type' => '404' ) : ( tkx_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="tkx-outer" tabindex="-1">
	<?php echo $tkx_html; ?>
</main>
<?php
get_footer();
