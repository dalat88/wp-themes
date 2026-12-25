<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function tkx_header(): void {
	$route = tkx_route();
	$here  = 'stats' === ( $route['type'] ?? '' ) ? $route['stat'] : '';
	?>
	<header class="tkx-panelbar" id="masthead">
		<div class="tkx-container tkx-panelbar-inbox">
			<?php echo tkx_brand_link( 48 ) . tkx_main_nav(); ?>
			<div class="tkx-panelbar-act"><?php echo tkx_mode_button() . tkx_member_button() . tkx_menu_button(); ?></div>
		</div>
	</header>
	<nav class="tkx-lens" aria-label="Các loại thống kê">
		<div class="tkx-container tkx-lens-inbox">
			<?php foreach ( tkx_stat_types() as $type => $t ) : ?>
				<a href="<?php echo esc_url( tkx_url_stats( $type, 'mb' ) ); ?>"<?php echo $type === $here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t['tab'] ); ?></a>
			<?php endforeach; ?>
			<span><?php echo esc_html( 'Cập nhật ' . tkx_t_date( tkx_today() ) ); ?></span>
		</div>
	</nav>
	<?php
}

function tkx_footer(): void {
	?>
	<footer class="tkx-ground">
		<div class="tkx-container">
			<div class="tkx-ground-inbox">
				<div class="tkx-ground-emblem">
					<?php echo tkx_brand_link( 54 ); ?>
					<p>Số liệu mô tả các kỳ đã quay. Mỗi kỳ quay độc lập với kỳ trước nên không bảng nào báo trước kết quả.</p>
					<p class="tkx-ground-expand"><?php echo tkx_menu_links( 'top' ); ?></p>
				</div>
				<?php echo tkx_foot_columns(); ?>
			</div>
			<?php echo tkx_foot_legal(); ?>
		</div>
	</footer>
	<?php
}
