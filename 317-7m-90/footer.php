<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	</div>
</div>

<?php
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
