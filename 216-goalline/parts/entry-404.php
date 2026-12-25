<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="inside-article">

	<?php
	do_action( 'generate_before_content' );
	?>

	<header <?php generate_do_attr( 'entry-header' ); ?>>
		<h1 class="entry-title" itemprop="headline"><?php echo apply_filters( 'generate_404_title', __( 'Oops! That page can&rsquo;t be found.', 'generatepress' ) ); ?></h1>
	</header>

	<?php
	do_action( 'generate_after_entry_header' );

	$itemprop = '';

	if ( 'microdata' === generate_get_schema_type() ) {
		$itemprop = ' itemprop="text"';
	}
	?>

	<div class="entry-content"<?php echo $itemprop; ?>>
		<?php
		printf(
			'<p>%s</p>',
			apply_filters( 'generate_404_text', __( 'It looks like nothing was found at this location. Maybe try searching?', 'generatepress' ) )
		);

		get_search_form();
		?>
	</div>

	<?php
	do_action( 'generate_after_content' );
	?>

</div>
