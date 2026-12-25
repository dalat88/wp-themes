<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! is_admin() ) {
	return;
}

function generate_xoso_sanitize_virtual_seo_overrides( $input ) {
	if ( ! is_array( $input ) ) {
		return array();
	}
	$allowed = generate_xoso_virtual_seo_registry();
	$clean   = array();
	foreach ( $input as $raw_path => $values ) {
		$path = generate_xoso_normalize_virtual_route_key( $raw_path );
		if ( ! isset( $allowed[ $path ] ) || ! is_array( $values ) ) {
			continue;
		}
		$title       = sanitize_text_field( $values['title'] ?? '' );
		$description = sanitize_textarea_field( $values['description'] ?? '' );
		$robots      = sanitize_key( generate_xoso_scalar_input( $values['robots'] ?? '', '' ) );
		$robots      = in_array( $robots, array( 'index', 'noindex' ), true ) ? $robots : '';
		$title       = generate_xoso_seo_trim( $title, 200, false );
		$description = generate_xoso_seo_trim( $description, 320, false );
		if ( '' === $title && '' === $description && '' === $robots ) {
			continue;
		}
		$clean[ $path ] = array_filter(
			array(
				'title'       => $title,
				'description' => $description,
				'robots'      => $robots,
			),
			'strlen'
		);
	}
	return $clean;
}

function generate_xoso_register_virtual_seo_setting() {
	register_setting(
		'generate_xoso_virtual_seo',
		'generate_xoso_virtual_seo_overrides',
		array(
			'type'              => 'array',
			'default'           => array(),
			'sanitize_callback' => 'generate_xoso_sanitize_virtual_seo_overrides',
		)
	);
}
add_action( 'admin_init', 'generate_xoso_register_virtual_seo_setting' );

add_filter( 'xp_admin_screens', static fn( $screens ) => $screens + array(
	'xp-seo' => array( 'label' => 'SEO', 'lead' => 'Tiêu đề, mô tả và trạng thái index của từng trang kết quả, thống kê.', 'icon' => 'search', 'order' => 30, 'render' => 'generate_xoso_render_virtual_seo_admin_page' ),
) );

add_action( 'admin_enqueue_scripts', static function () {
	if ( xp_admin_here() === 'xp-seo' ) {
		wp_enqueue_style( 'xp-admin-seo', get_stylesheet_directory_uri() . '/assets/css/admin-seo.css', array( 'xp-admin' ), null );
		wp_enqueue_script( 'xp-admin-seo', get_stylesheet_directory_uri() . '/assets/js/admin-seo.js', array(), null, true );
	}
}, 20 );

function generate_xoso_after_virtual_seo_update( $old_value, $value ) {
	if ( $old_value === $value ) {
		return;
	}
	if ( class_exists( '\\RankMath\\Sitemap\\Cache' ) && is_callable( array( '\\RankMath\\Sitemap\\Cache', 'invalidate_storage' ) ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
}
add_action( 'update_option_generate_xoso_virtual_seo_overrides', 'generate_xoso_after_virtual_seo_update', 10, 2 );

function generate_xoso_render_virtual_seo_admin_page() {
	$registry  = generate_xoso_virtual_seo_registry();
	$overrides = get_option( 'generate_xoso_virtual_seo_overrides', array() );
	$overrides = is_array( $overrides ) ? $overrides : array();
	$manual_count = count( $overrides );
	$groups    = array_values( array_unique( array_column( $registry, 'group' ) ) );
	sort( $groups, SORT_NATURAL | SORT_FLAG_CASE );
	?>
	<section class="xp-backend-card">
		<h2><?php echo esc_html( number_format_i18n( count( $registry ) ) ); ?> trang, <?php echo esc_html( number_format_i18n( $manual_count ) ); ?> trang đã sửa tay</h2>
		<p class="xp-backend-hint">Để trống một ô thì trang dùng nội dung tự động (chữ mờ trong ô).</p>
		<div class="xp-seo-toolbar">
			<label for="xp-seo-search">Tìm URL hoặc tên</label>
			<input type="search" id="xp-seo-search" placeholder="Ví dụ: An Giang, lo-gan, thứ 2">
			<label for="xp-seo-group">Nhóm</label>
			<select id="xp-seo-group"><option value="">Tất cả nhóm</option><?php foreach ( $groups as $group ) : ?><option value="<?php echo esc_attr( $group ); ?>"><?php echo esc_html( $group ); ?></option><?php endforeach; ?></select>
			<span id="xp-seo-visible" aria-live="polite"></span>
		</div>
		<form action="options.php" method="post">
			<?php settings_fields( 'generate_xoso_virtual_seo' ); ?>
			<table class="widefat striped xp-seo-table">
				<thead><tr><th scope="col">URL ảo</th><th scope="col">SEO title</th><th scope="col">Meta description</th><th scope="col">Robots</th></tr></thead>
				<tbody>
				<?php foreach ( $registry as $path => $route ) :
					$saved      = isset( $overrides[ $path ] ) && is_array( $overrides[ $path ] ) ? $overrides[ $path ] : array();
					$title      = (string) ( $saved['title'] ?? '' );
					$description = (string) ( $saved['description'] ?? '' );
					$robots      = in_array( $saved['robots'] ?? '', array( 'index', 'noindex' ), true ) ? $saved['robots'] : '';
					$search_text = $route['group'] . ' ' . $route['label'] . ' ' . $path;
					$haystack    = function_exists( 'mb_strtolower' ) ? mb_strtolower( $search_text, 'UTF-8' ) : strtolower( $search_text );
					?>
					<tr data-group="<?php echo esc_attr( $route['group'] ); ?>" data-search="<?php echo esc_attr( $haystack ); ?>">
						<th scope="row">
							<strong><?php echo esc_html( $route['label'] ); ?></strong><br>
							<a href="<?php echo esc_url( $route['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( '/' . $path . '/' ); ?></a><br>
							<span class="xp-seo-group-label"><?php echo esc_html( $route['group'] ); ?></span>
						</th>
						<td>
							<input class="large-text xp-seo-counted" type="text" maxlength="200" name="generate_xoso_virtual_seo_overrides[<?php echo esc_attr( $path ); ?>][title]" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php echo esc_attr( $route['default_title'] ); ?>">
							<span class="description xp-seo-count" data-recommended="60"></span>
							<details><summary>Title tự động</summary><p><?php echo esc_html( $route['default_title'] ); ?></p></details>
						</td>
						<td>
							<textarea class="large-text xp-seo-counted" rows="2" maxlength="320" name="generate_xoso_virtual_seo_overrides[<?php echo esc_attr( $path ); ?>][description]" placeholder="<?php echo esc_attr( $route['default_description'] ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
							<span class="description xp-seo-count" data-recommended="160"></span>
							<details><summary>Miêu tả tự động</summary><p><?php echo esc_html( $route['default_description'] ); ?></p></details>
						</td>
						<td>
							<label class="screen-reader-text" for="xp-seo-robots-<?php echo esc_attr( sanitize_html_class( $path ) ); ?>">Trạng thái index</label>
							<select id="xp-seo-robots-<?php echo esc_attr( sanitize_html_class( $path ) ); ?>" name="generate_xoso_virtual_seo_overrides[<?php echo esc_attr( $path ); ?>][robots]">
								<option value="" <?php selected( $robots, '' ); ?>>Index mặc định</option>
								<option value="index" <?php selected( $robots, 'index' ); ?>>Index, follow</option>
								<option value="noindex" <?php selected( $robots, 'noindex' ); ?>>Noindex, follow</option>
							</select>
							<p class="description">Noindex sẽ tự loại URL khỏi sitemap ảo.</p>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<?php submit_button( 'Lưu SEO URL' ); ?>
		</form>
	</section>
	<?php
}
