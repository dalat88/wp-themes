<?php
defined( 'ABSPATH' ) || exit;
$hl = ckgd_yt_items( 'live.json' );
$news = ckgd_yt_items( 'news.json' );
$lists = ckgd_yt_playlists( 10, 12 );
$top = $hl[0] ?? ( $news[0] ?? null );
get_header();
?>
<div class="ckgd-wrap page">
	<?php echo ckgd_breadcrumb( [ [ 'Video', '' ] ] ); ?>
	<div class="ckgd-phead"><div>
		<span class="ckgd-eyebrow">Highlights · Bản tin · Playlist</span>
		<h1>Video bóng đá <span class="ckgd-grad">mới nhất</span></h1>
		<p>Highlights, bàn thắng đẹp và bản tin thể thao cập nhật liên tục.</p>
	</div></div>

	<?php if ( $top ) : ?>
	<div class="ckgd-vhero">
		<button type="button" class="ckgd-vhero-main" data-yt="<?php echo esc_attr( $top['id'] ); ?>" data-title="<?php echo esc_attr( $top['title'] ); ?>">
			<img src="<?php echo esc_url( $top['thumb_hq'] ); ?>" data-ytfb="<?php echo esc_url( $top['thumb'] ); ?>" alt="<?php echo esc_attr( $top['title'] ); ?>" width="1280" height="720" fetchpriority="high">
			<span class="ckgd-vhero-ov">
				<span class="ckgd-vcard-play ckgd-big"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
				<span class="ckgd-vhero-t"><em>Mới nhất · <?php echo esc_html( ckgd_ago( $top['pub'] ) ); ?></em><b><?php echo esc_html( $top['title'] ); ?></b></span>
			</span>
		</button>
		<div class="ckgd-vhero-side">
			<?php
			foreach ( array_slice( $hl, 1, 4 ) as $v ) {
				echo ckgd_video_card( $v );
			}
			?>
		</div>
	</div>
	<?php endif; ?>

	<div class="ckgd-card" data-tabs>
		<div class="ckgd-tabs ckgd-line" role="tablist">
			<button type="button" class="ckgd-on" data-tab="hl">Highlights <span><?php echo count( $hl ); ?></span></button>
			<button type="button" data-tab="news">Bản tin <span><?php echo count( $news ); ?></span></button>
			<button type="button" data-tab="pl">Playlist <span><?php echo count( $lists ); ?></span></button>
		</div>
		<div data-pane="hl"><div class="ckgd-vgrid"><?php
		foreach ( $hl as $v ) {
			echo ckgd_video_card( $v );
		}
		?></div></div>
		<div data-pane="news" hidden><div class="ckgd-vgrid"><?php
		foreach ( $news as $v ) {
			echo ckgd_video_card( $v );
		}
		?></div></div>
		<div data-pane="pl" hidden>
			<?php foreach ( $lists as $p ) : ?>
				<div class="ckgd-vpl">
					<h3><?php echo esc_html( $p['title'] ); ?> <small><?php echo (int) $p['count']; ?> video</small></h3>
					<div class="ckgd-rail" data-rail>
						<button class="ckgd-rail-btn ckgd-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
						<div class="ckgd-rail-track ckgd-vrail" data-rail-track><?php
						foreach ( $p['videos'] as $v ) {
							echo ckgd_video_card( $v );
						}
						?></div>
						<button class="ckgd-rail-btn ckgd-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
