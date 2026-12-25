<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	</div>
</div>

<?php
$editorial = svpu_ctx()['page_html'] ?? '';
if ($editorial !== '') {
    echo '<div class="m7-wrap m7-seobox"><div class="m7-card m7-seobox-page" style="padding:1rem;line-height:1.7;overflow-wrap:anywhere">' . $editorial . '</div></div>';
}
do_action( 'generate_before_footer' );
?>

<div <?php generate_do_attr( 'footer' ); ?>>
	<?php
	do_action( 'generate_before_footer_content' );

	do_action( 'generate_footer' );

	do_action( 'generate_after_footer_content' );
	?>
</div>

<?php
do_action( 'generate_after_footer' );

wp_footer();
?>

</body>
</html>
