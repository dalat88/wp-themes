<?php
defined( 'ABSPATH' ) || exit;
$hl = ckkq_yt_items( 'live.json' );
$news = ckkq_yt_items( 'news.json' );
$lists = ckkq_yt_playlists( 10, 12 );
$top = $hl[0] ?? ( $news[0] ?? null );
get_header();
?>
<div class="ckkq-wrap page">
	<?php echo ckkq_breadcrumb( [ [ 'Video', '' ] ] ); ?>
	<div class="ckkq-phead"><div>
		<span class="ckkq-eyebrow">Highlights · Bản tin · Playlist</span>
		<h1>Video bóng đá <span class="ckkq-grad">mới nhất</span></h1>
		<p>Highlights, bàn thắng đẹp và bản tin thể thao cập nhật liên tục.</p>
	</div></div>

	<?php if ( $top ) : ?>
	<div class="ckkq-vhero">
		<button type="button" class="ckkq-vhero-main" data-yt="<?php echo esc_attr( $top['id'] ); ?>" data-title="<?php echo esc_attr( $top['title'] ); ?>">
			<img src="<?php echo esc_url( $top['thumb_hq'] ); ?>" data-ytfb="<?php echo esc_url( $top['thumb'] ); ?>" alt="<?php echo esc_attr( $top['title'] ); ?>" width="1280" height="720" fetchpriority="high">
			<span class="ckkq-vhero-ov">
				<span class="ckkq-vcard-play ckkq-big"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
				<span class="ckkq-vhero-t"><em>Mới nhất · <?php echo esc_html( ckkq_ago( $top['pub'] ) ); ?></em><b><?php echo esc_html( $top['title'] ); ?></b></span>
			</span>
		</button>
		<div class="ckkq-vhero-side">
			<?php
			foreach ( array_slice( $hl, 1, 4 ) as $v ) {
				echo ckkq_video_card( $v );
			}
			?>
		</div>
	</div>
	<?php endif; ?>

	<div class="ckkq-card" data-tabs>
		<div class="ckkq-tabs ckkq-line" role="tablist">
			<button type="button" class="ckkq-on" data-tab="hl">Highlights <span><?php echo count( $hl ); ?></span></button>
			<button type="button" data-tab="news">Bản tin <span><?php echo count( $news ); ?></span></button>
			<button type="button" data-tab="pl">Playlist <span><?php echo count( $lists ); ?></span></button>
		</div>
		<div data-pane="hl"><div class="ckkq-vgrid"><?php
		foreach ( $hl as $v ) {
			echo ckkq_video_card( $v );
		}
		?></div></div>
		<div data-pane="news" hidden><div class="ckkq-vgrid"><?php
		foreach ( $news as $v ) {
			echo ckkq_video_card( $v );
		}
		?></div></div>
		<div data-pane="pl" hidden>
			<?php foreach ( $lists as $p ) : ?>
				<div class="ckkq-vpl">
					<h3><?php echo esc_html( $p['title'] ); ?> <small><?php echo (int) $p['count']; ?> video</small></h3>
					<div class="ckkq-rail" data-rail>
						<button class="ckkq-rail-btn ckkq-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
						<div class="ckkq-rail-track ckkq-vrail" data-rail-track><?php
						foreach ( $p['videos'] as $v ) {
							echo ckkq_video_card( $v );
						}
						?></div>
						<button class="ckkq-rail-btn ckkq-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
