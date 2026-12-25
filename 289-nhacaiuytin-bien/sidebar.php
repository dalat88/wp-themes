<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div <?php generate_do_attr( 'right-sidebar' ); ?>>
	<div class="inside-right-sidebar">
		<?php
		do_action( 'generate_before_right_sidebar_content' );

		if ( ! dynamic_sidebar( 'sidebar-1' ) ) {
			generate_do_default_sidebar_widgets( 'right-sidebar' );
		}

		do_action( 'generate_after_right_sidebar_content' );
		?>
	</div>
</div>
