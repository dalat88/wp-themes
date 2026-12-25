<?php
defined( 'ABSPATH' ) || exit;

$smb_html = smb_view( is_404() ? array( 'type' => '404' ) : ( smb_route() ?? array( 'type' => 'home' ) ) );

get_header();
?>
<main id="main" class="smb-outer" tabindex="-1">
	<?php echo $smb_html; ?>
</main>
<?php
get_footer();
