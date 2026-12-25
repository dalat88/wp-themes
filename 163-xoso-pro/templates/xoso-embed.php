<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$widget = generate_xoso_current_embed();
$color = sanitize_key( generate_xoso_scalar_input( $_GET['mau'] ?? 'red', 'red' ) );
if ( ! in_array( $color, array( 'red', 'blue', 'green', 'orange', 'purple' ), true ) ) { $color = 'red'; }
?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head><body class="xp-embed-body xp-embed-color-<?php echo esc_attr( $color ); ?>"><main class="xp-embed-widget xp-api-output"><?php generate_xoso_render_embed_widget( $widget ); ?><footer><a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Nguồn: <?php echo esc_html( get_bloginfo( 'name' ) ); ?></a></footer><?php Xoso_Master::date_navigation(); ?></main><?php wp_footer(); ?></body></html>
