<?php
defined( 'ABSPATH' ) || exit;
$hl = ckvd_yt_items( 'live.json' );
$news = ckvd_yt_items( 'news.json' );
$lists = ckvd_yt_playlists( 10, 12 );
$top = $hl[0] ?? ( $news[0] ?? null );
get_header();
?>
<div class="ckvd-wrap page">
	<?php echo ckvd_breadcrumb( [ [ 'Video', '' ] ] ); ?>
	<div class="ckvd-phead"><div>
		<span class="ckvd-eyebrow">Highlights · Bản tin · Playlist</span>
		<h1>Video bóng đá <span class="ckvd-grad">mới nhất</span></h1>
		<p>Highlights, bàn thắng đẹp và bản tin thể thao cập nhật liên tục.</p>
	</div></div>

	<?php if ( $top ) : ?>
	<div class="ckvd-vhero">
		<button type="button" class="ckvd-vhero-main" data-yt="<?php echo esc_attr( $top['id'] ); ?>" data-title="<?php echo esc_attr( $top['title'] ); ?>">
			<img src="<?php echo esc_url( $top['thumb_hq'] ); ?>" data-ytfb="<?php echo esc_url( $top['thumb'] ); ?>" alt="<?php echo esc_attr( $top['title'] ); ?>" width="1280" height="720" fetchpriority="high">
			<span class="ckvd-vhero-ov">
				<span class="ckvd-vcard-play ckvd-big"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
				<span class="ckvd-vhero-t"><em>Mới nhất · <?php echo esc_html( ckvd_ago( $top['pub'] ) ); ?></em><b><?php echo esc_html( $top['title'] ); ?></b></span>
			</span>
		</button>
		<div class="ckvd-vhero-side">
			<?php
			foreach ( array_slice( $hl, 1, 4 ) as $v ) {
				echo ckvd_video_card( $v );
			}
			?>
		</div>
	</div>
	<?php endif; ?>

	<div class="ckvd-card" data-tabs>
		<div class="ckvd-tabs ckvd-line" role="tablist">
			<button type="button" class="ckvd-on" data-tab="hl">Highlights <span><?php echo count( $hl ); ?></span></button>
			<button type="button" data-tab="news">Bản tin <span><?php echo count( $news ); ?></span></button>
			<button type="button" data-tab="pl">Playlist <span><?php echo count( $lists ); ?></span></button>
		</div>
		<div data-pane="hl"><div class="ckvd-vgrid"><?php
		foreach ( $hl as $v ) {
			echo ckvd_video_card( $v );
		}
		?></div></div>
		<div data-pane="news" hidden><div class="ckvd-vgrid"><?php
		foreach ( $news as $v ) {
			echo ckvd_video_card( $v );
		}
		?></div></div>
		<div data-pane="pl" hidden>
			<?php foreach ( $lists as $p ) : ?>
				<div class="ckvd-vpl">
					<h3><?php echo esc_html( $p['title'] ); ?> <small><?php echo (int) $p['count']; ?> video</small></h3>
					<div class="ckvd-rail" data-rail>
						<button class="ckvd-rail-btn ckvd-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
						<div class="ckvd-rail-track ckvd-vrail" data-rail-track><?php
						foreach ( $p['videos'] as $v ) {
							echo ckvd_video_card( $v );
						}
						?></div>
						<button class="ckvd-rail-btn ckvd-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
