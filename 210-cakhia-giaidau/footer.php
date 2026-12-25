<?php
defined( 'ABSPATH' ) || exit;
$ckgd_tops = array_filter( array_map( 'ckgd_league', array_slice( ckgd_top_league_ids(), 0, 10 ) ) );
?>
<?php
if (is_front_page()) {
    $copy = get_post_field('post_content',(int)get_option('page_on_front'));
    if ($copy) echo '<section class="ckgd-wrap ckgd-page-copy"><div class="ckgd-card ckgd-prose">' . apply_filters('the_content',$copy) . '</div></section>';
} else {
    ckgd_page_content_block();
}
?>
</main>
<footer class="ckgd-ftr">
	<div class="ckgd-wrap">
		<div class="ckgd-ftr-grid">
			<div class="ckgd-ftr-brand">
				<?php echo ckgd_logo_svg( 'big' ); ?>
				<div class="ckgd-ftr-social">
					<?php if ( get_theme_mod( 'ckgd_telegram' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckgd_telegram' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Telegram"><svg viewBox="0 0 24 24"><path d="m21.5 3.5-19 7.3c-1 .4-1 1.6 0 1.9l4.7 1.5 1.8 5.6c.3.8 1.3 1 1.9.4l2.6-2.5 4.9 3.6c.7.5 1.7.1 1.9-.8l3.1-15.6c.2-1-.8-1.8-1.9-1.4z"/></svg></a><?php endif; ?>
					<?php if ( get_theme_mod( 'ckgd_facebook' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckgd_facebook' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/></svg></a><?php endif; ?>
				</div>
			</div>
			<?php foreach ( ckgd_menu( 'foot' ) as $ckgd_col ) : ?>
				<div>
					<h4><?php echo esc_html( $ckgd_col['label'] ); ?></h4>
					<?php foreach ( $ckgd_col['kids'] as $ckgd_it ) : ?>
						<a href="<?php echo esc_url( $ckgd_it['url'] ); ?>"><?php echo esc_html( $ckgd_it['label'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<div class="ckgd-ftr-lg">
				<h4>Giải đấu hot</h4>
				<?php foreach ( $ckgd_tops as $l ) : ?>
					<a href="<?php echo esc_url( ckgd_url_league( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ckgd-ftr-bot">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ckgd_brand() ); ?>. Dữ liệu cập nhật tự động.</span>
			<nav class="ckgd-ftr-pol" aria-label="Chính sách">
				<?php echo ckgd_menu_links( 'legal' ); ?>
				<span>18+</span>
			</nav>
		</div>
	</div>
</footer>

<div class="ckgd-search" data-search-modal hidden>
	<div class="ckgd-search-box" role="dialog" aria-modal="true" aria-label="Tìm trận đấu">
		<div class="ckgd-search-in"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Nhập tên đội bóng hoặc giải đấu…" data-search-input autocomplete="off"><button type="button" data-close-search>Esc</button></div>
		<div class="ckgd-search-res" data-search-res><p class="ckgd-search-hint">Gõ ít nhất 2 ký tự để tìm trong hàng trăm trận đấu hôm nay và 7 ngày tới.</p></div>
	</div>
</div>
<div class="ckgd-vmodal" data-vmodal hidden>
	<div class="ckgd-vmodal-box" role="dialog" aria-modal="true">
		<div class="ckgd-vmodal-h"><b data-vmodal-title></b><button type="button" data-vmodal-close aria-label="Đóng"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
		<div class="ckgd-vmodal-v"><iframe data-vmodal-frame allow="autoplay; encrypted-media; picture-in-picture; fullscreen" title="Video"></iframe></div>
	</div>
</div>
<a href="#ckgd-top" class="ckgd-totop" aria-label="Lên đầu trang"><svg viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></a>
<?php wp_footer(); ?>
</body>
</html>
