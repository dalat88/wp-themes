<?php
defined( 'ABSPATH' ) || exit;
get_header();

$live = ck_live_matches();
$feed = ck_live_feed();
$rooms = ck_live_rooms();
$videos = array_slice( ck_yt_items( 'live.json' ), 0, 12 );
$today = wp_date( 'Y-m-d' );
$tomorrow = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
$featured = ck_featured( 14, 72 );
$hero = $feed[0] ?? ( $featured[0] ?? null );
$playlist = $feed ? array_slice( $feed, 0, 30 ) : array_slice( $featured, 0, 12 );
$t_all = ck_hot_on( $today );
$t_ns = array_filter( $t_all, function ( $m ) { return ! ck_is_done( $m ); } );
$t_ft = array_filter( ck_all_matches(), 'ck_is_done' );
$tm_all = ck_hot_on( $tomorrow );
$leagues = [];
foreach ( ck_all_matches() as $m ) {
	$leagues[ $m['league']['id'] ] = true;
}
$tiles = array_slice( $feed ? $feed : $featured, 0, 8 );
$tops = array_filter( array_map( 'ck_league', [ 39, 140, 135, 78, 61 ] ) );
$brand = ck_brand();
?>

<section class="ck-hero">
	<div class="ck-wrap">
		<div class="ck-hero-head">
			<div>
				<span class="ck-eyebrow"><i class="ck-dot"></i> Phát sóng trực tiếp · <?php echo esc_html( ck_date_label( $today, true ) ); ?></span>
				<h1><?php echo esc_html( $brand ); ?> – Trực tiếp bóng đá <span class="ck-grad">hôm nay</span></h1>
			</div>
			<div class="ck-stats">
				<div class="ck-stat ck-live"><b data-live-count><?php echo count( $live ); ?></b><span>Đang live</span></div>
				<div class="ck-stat ck-tv"><b><?php echo count( $rooms ); ?></b><span>Phòng có BLV</span></div>
				<div class="ck-stat"><b><?php echo count( $t_all ); ?></b><span>Trận hôm nay</span></div>
				<div class="ck-stat"><b><?php echo count( $leagues ); ?></b><span>Giải đấu</span></div>
			</div>
		</div>

		<?php if ( $hero ) : ?>
		<div class="ck-hero-grid">
			<div class="ck-hero-main">
				<?php echo ck_player( $hero ); ?>
				<div class="ck-hero-info">
					<div class="ck-hero-title">
						<span class="ck-hero-lg"><?php echo ck_img( $hero['league']['logo'], $hero['league']['name'], 'ck-ll', 18, 'league' ); ?><span data-hi-league><?php echo esc_html( $hero['league']['name'] ); ?></span></span>
						<h2 data-hi-title><?php echo esc_html( $hero['home']['name'] . ' vs ' . $hero['away']['name'] ); ?></h2>
					</div>
					<a class="ck-btn ck-btn-pri" href="<?php echo esc_url( ck_url_match( $hero ) ); ?>" data-hi-link>Vào phòng live <svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
				</div>
			</div>
			<aside class="ck-playlist">
				<div class="ck-playlist-h">
					<b><?php echo $feed ? '<i class="ck-dot"></i> Đang phát sóng' : 'Sắp phát sóng'; ?></b>
					<span><?php echo count( array_filter( $playlist, 'ck_streams_for' ) ); ?> kênh BLV · <?php echo count( $playlist ); ?> trận</span>
				</div>
				<script type="application/json" data-playlist><?php echo wp_json_encode( array_map( 'ck_match_arr', array_values( $playlist ) ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ); ?></script>
				<div class="ck-playlist-b">
					<?php
					foreach ( array_values( $playlist ) as $i => $m ) :
						$sc = ck_has_score( $m );
						?>
						<?php $pblv = ck_streams_for( $m ); ?>
						<a class="ck-pitem <?php echo 0 === $i ? 'ck-on ' : ''; ?>ck-is-<?php echo esc_attr( ck_state( $m ) ); ?><?php echo $pblv ? ' ck-has-tv' : ''; ?>" href="<?php echo esc_url( ck_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" data-play="<?php echo (int) $i; ?>">
							<span class="ck-pitem-eq" aria-hidden="true"><i></i><i></i><i></i></span>
							<span class="ck-pitem-teams">
								<span><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 18 ); ?><em><?php echo esc_html( $m['home']['name'] ); ?></em><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b></span>
								<span><?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 18 ); ?><em><?php echo esc_html( $m['away']['name'] ); ?></em><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></span>
							</span>
							<span class="ck-pitem-meta"><?php echo ck_status_badge( $m, true ); ?><small><?php echo 'ns' === ck_state( $m ) && $m['date'] !== wp_date( 'Y-m-d' ) ? esc_html( wp_date( 'd/m', $m['ts'] ) ) . ' · ' : ''; ?><?php echo $pblv ? '<i class="ck-tv">' . esc_html( preg_replace( '/ · (HD|SD)$/', '', $pblv[0]['label'] ) ) . '</i>' : esc_html( $m['league']['name'] ); ?></small></span>
						</a>
					<?php endforeach; ?>
				</div>
				<a class="ck-playlist-f" href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>">Tất cả trận đang live <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></a>
			</aside>
		</div>
		<?php else : ?>
			<div class="ck-empty ck-big"><p>Hiện chưa có trận đấu nào. Quay lại sau ít phút nhé!</p></div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $featured ) : ?>
<section class="ck-sec">
	<div class="ck-wrap">
		<?php echo ck_section_head( 'Trận cầu tâm điểm', 'Những trận đấu được chờ đợi nhất 72 giờ tới', home_url( 'lich-thi-dau/' ), 'Lịch thi đấu', '<i class="ck-ico ck-ico-fire"></i>' ); ?>
		<div class="ck-rail" data-rail>
			<button class="ck-rail-btn ck-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
			<div class="ck-rail-track" data-rail-track>
				<?php
				foreach ( $featured as $m ) {
					echo ck_hot_card( $m );
				}
				?>
			</div>
			<button class="ck-rail-btn ck-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $tiles ) : ?>
<section class="ck-sec">
	<div class="ck-wrap">
		<?php echo ck_section_head( $feed ? 'Phòng live đang mở' : 'Phòng live sắp mở', $live ? 'Chọn một phòng để xem ngay – tín hiệu HD, không giật lag' : 'Các phòng sẽ mở trước giờ bóng lăn 15 phút', home_url( 'truc-tiep/' ), 'Tất cả phòng', '<i class="ck-ico ck-ico-live"></i>' ); ?>
		<div class="ck-tiles">
			<?php
			foreach ( $tiles as $i => $m ) {
				echo ck_live_tile( $m, $i );
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $videos ) : ?>
<section class="ck-sec">
	<div class="ck-wrap">
		<?php echo ck_section_head( 'Video highlights mới nhất', 'Bàn thắng, khoảnh khắc đáng chú ý vừa cập nhật', home_url( 'video/' ), 'Kho video', '<i class="ck-ico ck-ico-play"></i>' ); ?>
		<div class="ck-rail" data-rail>
			<button class="ck-rail-btn ck-prev" type="button" data-rail-prev aria-label="Trước"><svg viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg></button>
			<div class="ck-rail-track ck-vrail" data-rail-track><?php
			foreach ( $videos as $v ) {
				echo ck_video_card( $v );
			}
			?></div>
			<button class="ck-rail-btn ck-next" type="button" data-rail-next aria-label="Sau"><svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></button>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="ck-sec">
	<div class="ck-wrap ck-layout">
		<div class="ck-layout-main">
			<div class="ck-mc" data-tabs>
				<div class="ck-mc-h">
					<div class="ck-tabs" role="tablist">
						<button type="button" role="tab" class="ck-on" data-tab="live"><i class="ck-dot"></i>Trực tiếp <span data-live-count><?php echo count( $live ); ?></span></button>
						<button type="button" role="tab" data-tab="today">Hôm nay <span><?php echo count( $t_ns ); ?></span></button>
						<button type="button" role="tab" data-tab="tomorrow">Ngày mai <span><?php echo count( $tm_all ); ?></span></button>
						<button type="button" role="tab" data-tab="ft">Kết quả <span><?php echo count( $t_ft ); ?></span></button>
					</div>
					<label class="ck-filter"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Lọc đội / giải…" data-filter></label>
				</div>
				<div class="ck-mc-b">
					<div data-pane="live"><?php echo ck_groups_html( $live, 'Chưa có trận nào đang diễn ra. Xem lịch thi đấu hôm nay nhé!' ); ?></div>
					<div data-pane="today" hidden><?php echo ck_groups_html( $t_ns ); ?></div>
					<div data-pane="tomorrow" hidden><?php echo ck_groups_html( $tm_all ); ?></div>
					<div data-pane="ft" hidden><?php echo ck_groups_html( $t_ft, 'Chưa có trận nào kết thúc.' ); ?></div>
				</div>
			</div>
		</div>
		<aside class="ck-layout-side">
			<?php get_template_part( 'parts/side-broadcast' ); ?>
			<?php get_template_part( 'parts/side-soikeo' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => $tops ] ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</section>

<section class="ck-sec ck-intro">
	<div class="ck-wrap">
		<div class="ck-intro-grid">
			<div class="ck-intro-text">
				<span class="ck-eyebrow">Về <?php echo esc_html( $brand ); ?></span>
				<?php $ck_home = is_page() ? get_queried_object() : null; ?>
				<?php if ( $ck_home && '' !== trim( $ck_home->post_content ) ) : ?>
					<div class="ck-prose"><?php echo apply_filters( 'the_content', $ck_home->post_content ); ?></div>
				<?php else : ?>
				<h2>Xem bóng đá trực tuyến <span class="ck-grad">mượt như xem TV</span></h2>
					<p><strong><?php echo esc_html( $brand ); ?></strong> là kênh trực tiếp bóng đá miễn phí dành cho người hâm mộ Việt Nam. Mọi trận đấu từ Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, Cúp C1, Cúp C2 cho tới V-League và các giải trẻ đều được phát sóng với chất lượng Full HD, đường truyền nhiều máy chủ dự phòng, tự động chuyển nguồn khi gặp sự cố.</p>
					<p>Bên cạnh phòng live, <?php echo esc_html( $brand ); ?> cập nhật <a href="<?php echo esc_url( home_url( 'lich-thi-dau/' ) ); ?>">lịch thi đấu</a>, <a href="<?php echo esc_url( home_url( 'ket-qua-bong-da/' ) ); ?>">kết quả bóng đá</a> và <a href="<?php echo esc_url( home_url( 'bang-xep-hang/' ) ); ?>">bảng xếp hạng</a> theo thời gian thực từ hơn 1.000 giải đấu – không cần tải lại trang.</p>
				<?php endif; ?>
			</div>
			<div class="ck-feats">
				<div class="ck-feat"><i class="ck-fi ck-fi-hd"></i><b>Full HD 1080p</b><span>Hình ảnh sắc nét, bitrate thích ứng theo mạng.</span></div>
				<div class="ck-feat"><i class="ck-fi ck-fi-bolt"></i><b>Không giật lag</b><span>Đa máy chủ CDN, tự chuyển nguồn dự phòng.</span></div>
				<div class="ck-feat"><i class="ck-fi ck-fi-mic"></i><b>Bình luận tiếng Việt</b><span>Đội ngũ BLV nhiệt huyết, am hiểu bóng đá.</span></div>
				<div class="ck-feat"><i class="ck-fi ck-fi-live"></i><b>Tỉ số realtime</b><span>Cập nhật bàn thắng, phút thi đấu tức thì.</span></div>
			</div>
		</div>

		<div class="ck-faq">
			<h2>Câu hỏi thường gặp</h2>
			<?php
			$faq = [
				[
					'Xem bóng đá trên ' . $brand . ' có mất phí không?',
					'Hoàn toàn miễn phí. Bạn chỉ cần mở trang, chọn trận đấu và bấm xem – không cần đăng ký tài khoản.'
				],
				[
					'Vì sao trận đấu chưa có link xem?',
					'Phòng live thường mở trước giờ bóng lăn 15–30 phút. Trình phát sẽ tự động kết nối khi tín hiệu sẵn sàng, bạn không cần tải lại trang.'
				],
				[
					'Xem bị giật, lag phải làm sao?',
					'Hãy thử chọn nguồn phát khác ngay dưới trình phát, hoặc chuyển sang mạng Wi-Fi ổn định hơn. Hệ thống cũng tự động thích ứng chất lượng theo tốc độ mạng.'
				],
				[
					'Có xem được trên điện thoại không?',
					'Có. Giao diện được tối ưu cho điện thoại, máy tính bảng và Smart TV, hỗ trợ cả chế độ toàn màn hình và hình-trong-hình.'
				],
			];
			$ld = [];
			foreach ( $faq as $i => $f ) :
				$ld[] = [
					'@type' => 'Question',
					'name' => $f[0],
					'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f[1] ]
				];
				?>
				<details <?php echo 0 === $i ? 'open' : ''; ?>><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details>
			<?php endforeach; ?>
			<?php ck_ld( [ '@type' => 'FAQPage', 'mainEntity' => $ld ] ); ?>
		</div>
	</div>
</section>

<?php
get_footer();
