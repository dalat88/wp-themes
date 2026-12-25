<?php
defined( 'ABSPATH' ) || exit;
$ckkq_tops = array_filter( array_map( 'ckkq_league', array_slice( ckkq_top_league_ids(), 0, 10 ) ) );
?>
<?php
if (is_front_page()) {
    $copy = get_post_field('post_content',(int)get_option('page_on_front'));
    if ($copy) echo '<section class="ckkq-wrap ckkq-page-copy"><div class="ckkq-card ckkq-prose">' . apply_filters('the_content',$copy) . '</div></section>';
} else {
    ckkq_page_content_block();
}
?>
</main>
<footer class="ckkq-ftr">
	<div class="ckkq-wrap">
		<div class="ckkq-ftr-grid">
			<div class="ckkq-ftr-brand">
				<?php echo ckkq_logo_svg( 'big' ); ?>
				<div class="ckkq-ftr-social">
					<?php if ( get_theme_mod( 'ckkq_telegram' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckkq_telegram' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Telegram"><svg viewBox="0 0 24 24"><path d="m21.5 3.5-19 7.3c-1 .4-1 1.6 0 1.9l4.7 1.5 1.8 5.6c.3.8 1.3 1 1.9.4l2.6-2.5 4.9 3.6c.7.5 1.7.1 1.9-.8l3.1-15.6c.2-1-.8-1.8-1.9-1.4z"/></svg></a><?php endif; ?>
					<?php if ( get_theme_mod( 'ckkq_facebook' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckkq_facebook' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/></svg></a><?php endif; ?>
				</div>
			</div>
			<?php foreach ( ckkq_menu( 'foot' ) as $ckkq_col ) : ?>
				<div>
					<h4><?php echo esc_html( $ckkq_col['label'] ); ?></h4>
					<?php foreach ( $ckkq_col['kids'] as $ckkq_it ) : ?>
						<a href="<?php echo esc_url( $ckkq_it['url'] ); ?>"><?php echo esc_html( $ckkq_it['label'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<div class="ckkq-ftr-lg">
				<h4>Giải đấu hot</h4>
				<?php foreach ( $ckkq_tops as $l ) : ?>
					<a href="<?php echo esc_url( ckkq_url_league( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ckkq-ftr-bot">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ckkq_brand() ); ?>. Dữ liệu cập nhật tự động.</span>
			<nav class="ckkq-ftr-pol" aria-label="Chính sách">
				<?php echo ckkq_menu_links( 'legal' ); ?>
				<span>18+</span>
			</nav>
		</div>
	</div>
</footer>

<div class="ckkq-search" data-search-modal hidden>
	<div class="ckkq-search-box" role="dialog" aria-modal="true" aria-label="Tìm trận đấu">
		<div class="ckkq-search-in"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Nhập tên đội bóng hoặc giải đấu…" data-search-input autocomplete="off"><button type="button" data-close-search>Esc</button></div>
		<div class="ckkq-search-res" data-search-res><p class="ckkq-search-hint">Gõ ít nhất 2 ký tự để tìm trong hàng trăm trận đấu hôm nay và 7 ngày tới.</p></div>
	</div>
</div>
<div class="ckkq-vmodal" data-vmodal hidden>
	<div class="ckkq-vmodal-box" role="dialog" aria-modal="true">
		<div class="ckkq-vmodal-h"><b data-vmodal-title></b><button type="button" data-vmodal-close aria-label="Đóng"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
		<div class="ckkq-vmodal-v"><iframe data-vmodal-frame allow="autoplay; encrypted-media; picture-in-picture; fullscreen" title="Video"></iframe></div>
	</div>
</div>
<a href="#ckkq-top" class="ckkq-totop" aria-label="Lên đầu trang"><svg viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></a>
<?php wp_footer(); ?>
</body>
</html>
