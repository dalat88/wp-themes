<?php
defined( 'ABSPATH' ) || exit;
$hl = ckbx_yt_items( 'live.json' );
$news = ckbx_yt_items( 'news.json' );
$lists = ckbx_yt_playlists( 10, 12 );
$top = $hl[0] ?? ( $news[0] ?? null );
get_header();
?>
<div class="ckbx-wrap page">
	<?php echo ckbx_breadcrumb( [ [ 'Video', '' ] ] ); ?>
	<div class="ckbx-phead"><div>
		<span class="ckbx-eyebrow">Highlights · Bản tin · Playlist</span>
		<h1>Video bóng đá <span class="ckbx-grad">mới nhất</span></h1>
		<p>Highlights, bàn thắng đẹp và bản tin thể thao cập nhật liên tục.</p>
	</div></div>

	<?php if ( $top ) : ?>
	<div class="ckbx-vhero">
		<button type="button" class="ckbx-vhero-main" data-yt="<?php echo esc_attr( $top['id'] ); ?>" data-title="<?php echo esc_attr( $top['title'] ); ?>">
			<img src="<?php echo esc_url( $top['thumb_hq'] ); ?>" data-ytfb="<?php echo esc_url( $top['thumb'] ); ?>" alt="<?php echo esc_attr( $top['title'] ); ?>" width="1280" height="720" fetchpriority="high">
			<span class="ckbx-vhero-ov">
				<span class="ckbx-vcard-play ckbx-big"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
				<span class="ckbx-vhero-t"><em>Mới nhất · <?php echo esc_html( ckbx_ago( $top['pub'] ) ); ?></em><b><?php echo esc_html( $top['title'] ); ?></b></span>
			</span>
		</button>
		<div class="ckbx-vhero-side">
			<?php
			foreach ( array_slice( $hl, 1, 4 ) as $v ) {
				echo ckbx_video_card( $v );
			}
			?>
		</div>
	</div>
	<?php endif; ?>

	<div class="ckbx-card" data-tabs>
		<div class="ckbx-tabs ckbx-line" role="tablist">
			<button type="button" class="ckbx-on" data-tab="hl">Highlights <span><?php echo count( $hl ); ?></span></button>
			<button type="button" data-tab="news">Bản tin <span><?php echo count( $news ); ?></span></button>
			<button type="button" data-tab="pl">Playlist <span><?php echo count( $lists ); ?></span></button>
		</div>
		<div data-pane="hl"><div class="ckbx-vgrid"><?php
		foreach ( $hl as $v ) {
			echo ckbx_video_card( $v );
		}
		?></div></div>
		<div data-pane="news" hidden><div class="ckbx-vgrid"><?php
		foreach ( $news as $v ) {
			echo ckbx_video_card( $v );
		}
		?></div></div>
		<div data-pane="pl" hidden>
			<?php foreach ( $lists as $p ) : ?>
				<div class="ckbx-vpl">
					<h3><?php echo esc_html( $p['title'] ); ?> <small><?php echo (int) $p['count']; ?> video</small></h3>
					<div class="ckbx-rail" data-rail>
						<button class="ckbx-rail-btn ckbx-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
						<div class="ckbx-rail-track ckbx-vrail" data-rail-track><?php
						foreach ( $p['videos'] as $v ) {
							echo ckbx_video_card( $v );
						}
						?></div>
						<button class="ckbx-rail-btn ckbx-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
