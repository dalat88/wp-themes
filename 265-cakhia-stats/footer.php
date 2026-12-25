<?php
defined( 'ABSPATH' ) || exit;
$ckst_tops = array_filter( array_map( 'ckst_league', array_slice( ckst_top_league_ids(), 0, 10 ) ) );
?>
<?php
if (is_front_page()) {
    $copy = get_post_field('post_content',(int)get_option('page_on_front'));
    if ($copy) echo '<section class="ckst-wrap ckst-page-copy"><div class="ckst-card ckst-prose">' . apply_filters('the_content',$copy) . '</div></section>';
} else {
    ckst_page_content_block();
}
?>
</main>
<footer class="ckst-ftr">
	<div class="ckst-wrap">
		<div class="ckst-ftr-grid">
			<div class="ckst-ftr-brand">
				<?php echo ckst_logo_svg( 'big' ); ?>
				<div class="ckst-ftr-social">
					<?php if ( get_theme_mod( 'ckst_telegram' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckst_telegram' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Telegram"><svg viewBox="0 0 24 24"><path d="m21.5 3.5-19 7.3c-1 .4-1 1.6 0 1.9l4.7 1.5 1.8 5.6c.3.8 1.3 1 1.9.4l2.6-2.5 4.9 3.6c.7.5 1.7.1 1.9-.8l3.1-15.6c.2-1-.8-1.8-1.9-1.4z"/></svg></a><?php endif; ?>
					<?php if ( get_theme_mod( 'ckst_facebook' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ckst_facebook' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/></svg></a><?php endif; ?>
				</div>
			</div>
			<?php foreach ( ckst_menu( 'foot' ) as $ckst_col ) : ?>
				<div>
					<h4><?php echo esc_html( $ckst_col['label'] ); ?></h4>
					<?php foreach ( $ckst_col['kids'] as $ckst_it ) : ?>
						<a href="<?php echo esc_url( $ckst_it['url'] ); ?>"><?php echo esc_html( $ckst_it['label'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<div class="ckst-ftr-lg">
				<h4>Giải đấu hot</h4>
				<?php foreach ( $ckst_tops as $l ) : ?>
					<a href="<?php echo esc_url( ckst_url_league( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ckst-ftr-bot">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ckst_brand() ); ?>. Dữ liệu cập nhật tự động.</span>
			<nav class="ckst-ftr-pol" aria-label="Chính sách">
				<?php echo ckst_menu_links( 'legal' ); ?>
				<span>18+</span>
			</nav>
		</div>
	</div>
</footer>

<div class="ckst-search" data-search-modal hidden>
	<div class="ckst-search-box" role="dialog" aria-modal="true" aria-label="Tìm trận đấu">
		<div class="ckst-search-in"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Nhập tên đội bóng hoặc giải đấu…" data-search-input autocomplete="off"><button type="button" data-close-search>Esc</button></div>
		<div class="ckst-search-res" data-search-res><p class="ckst-search-hint">Gõ ít nhất 2 ký tự để tìm trong hàng trăm trận đấu hôm nay và 7 ngày tới.</p></div>
	</div>
</div>
<div class="ckst-vmodal" data-vmodal hidden>
	<div class="ckst-vmodal-box" role="dialog" aria-modal="true">
		<div class="ckst-vmodal-h"><b data-vmodal-title></b><button type="button" data-vmodal-close aria-label="Đóng"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
		<div class="ckst-vmodal-v"><iframe data-vmodal-frame allow="autoplay; encrypted-media; picture-in-picture; fullscreen" title="Video"></iframe></div>
	</div>
</div>
<a href="#ckst-top" class="ckst-totop" aria-label="Lên đầu trang"><svg viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></a>
<?php wp_footer(); ?>
</body>
</html>
