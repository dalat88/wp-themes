<?php
defined( 'ABSPATH' ) || exit;

$skt_html = skt_view( is_404() ? array( 'type' => '404' ) : ( skt_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="skt-housing" tabindex="-1">
	<?php echo $skt_html; ?>
</main>
<?php
get_footer();
