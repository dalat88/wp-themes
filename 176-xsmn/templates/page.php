<?php
defined( 'ABSPATH' ) || exit;

$smn_html = smn_view( is_404() ? array( 'type' => '404' ) : ( smn_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="smn-pagewrap" tabindex="-1">
	<?php echo $smn_html; ?>
</main>
<?php
get_footer();
