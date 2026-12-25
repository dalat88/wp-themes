<?php
defined( 'ABSPATH' ) || exit;

$kqx_html = kqx_view( is_404() ? array( 'type' => '404' ) : ( kqx_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="kqx-pagewrap" tabindex="-1">
	<?php echo $kqx_html; ?>
</main>
<?php
get_footer();
