<?php
defined( 'ABSPATH' ) || exit;
$ck_tops = array_filter( array_map( 'ck_league', array_slice( ck_top_league_ids(), 0, 10 ) ) );
?>
<?php ck_page_content_block(); ?>
</main>
<footer class="ck-ftr">
	<div class="ck-wrap">
		<div class="ck-ftr-grid">
			<div class="ck-ftr-brand">
				<?php echo ck_logo_svg( 'big' ); ?>
				<p><?php echo esc_html( ck_brand() ); ?> là kênh xem trực tiếp bóng đá miễn phí với chất lượng Full HD, đường truyền ổn định, cập nhật tỉ số, lịch thi đấu, kết quả và bảng xếp hạng của hơn 1.000 giải đấu trên toàn thế giới.</p>
				<div class="ck-ftr-social">
					<?php if ( get_theme_mod( 'ck_telegram' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ck_telegram' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Telegram"><svg viewBox="0 0 24 24"><path d="m21.5 3.5-19 7.3c-1 .4-1 1.6 0 1.9l4.7 1.5 1.8 5.6c.3.8 1.3 1 1.9.4l2.6-2.5 4.9 3.6c.7.5 1.7.1 1.9-.8l3.1-15.6c.2-1-.8-1.8-1.9-1.4z"/></svg></a><?php endif; ?>
					<?php if ( get_theme_mod( 'ck_facebook' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'ck_facebook' ) ); ?>" rel="nofollow noopener" target="_blank" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v8h4v-8h3l1-4h-4V8.5c0-.3.2-.5.5-.5z"/></svg></a><?php endif; ?>
				</div>
			</div>
			<?php foreach ( ck_menu( 'foot' ) as $ck_col ) : ?>
				<div>
					<h4><?php echo esc_html( $ck_col['label'] ); ?></h4>
					<?php foreach ( $ck_col['kids'] as $ck_it ) : ?>
						<a href="<?php echo esc_url( $ck_it['url'] ); ?>"><?php echo esc_html( $ck_it['label'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
			<div class="ck-ftr-lg">
				<h4>Giải đấu hot</h4>
				<?php foreach ( $ck_tops as $l ) : ?>
					<a href="<?php echo esc_url( ck_url_league( $l ) ); ?>"><?php echo esc_html( $l['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ck-ftr-bot">
			<span>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . ck_brand() ); ?>. Dữ liệu cập nhật tự động.</span>
			<nav class="ck-ftr-pol" aria-label="Chính sách">
				<?php echo ck_menu_links( 'legal' ); ?>
				<span>18+</span>
			</nav>
		</div>
	</div>
</footer>

<div class="ck-search" data-search-modal hidden>
	<div class="ck-search-box" role="dialog" aria-modal="true" aria-label="Tìm trận đấu">
		<div class="ck-search-in"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Nhập tên đội bóng hoặc giải đấu…" data-search-input autocomplete="off"><button type="button" data-close-search>Esc</button></div>
		<div class="ck-search-res" data-search-res><p class="ck-search-hint">Gõ ít nhất 2 ký tự để tìm trong hàng trăm trận đấu hôm nay và 7 ngày tới.</p></div>
	</div>
</div>
<div class="ck-vmodal" data-vmodal hidden>
	<div class="ck-vmodal-box" role="dialog" aria-modal="true">
		<div class="ck-vmodal-h"><b data-vmodal-title></b><button type="button" data-vmodal-close aria-label="Đóng"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>
		<div class="ck-vmodal-v"><iframe data-vmodal-frame allow="autoplay; encrypted-media; picture-in-picture; fullscreen" title="Video"></iframe></div>
	</div>
</div>
<a href="#ck-top" class="ck-totop" aria-label="Lên đầu trang"><svg viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg></a>
<?php wp_footer(); ?>
</body>
</html>
