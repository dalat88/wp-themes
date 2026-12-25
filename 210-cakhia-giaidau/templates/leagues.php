<?php
defined( 'ABSPATH' ) || exit;
$count = [];
$info  = [];
foreach ( ckgd_all_matches() as $m ) {
	$lid = $m['league']['id'];
	$count[ $lid ] = ( $count[ $lid ] ?? 0 ) + 1;
	$info[ $lid ]  = $m['league'];
}
uasort( $info, function ( $a, $b ) { return $a['prio'] <=> $b['prio']; } );
$by = [];
foreach ( $info as $lid => $l ) {
	$by[ $l['country'] ?: 'Quốc tế' ][ $lid ] = $l;
}
get_header();
?>
<div class="ckgd-wrap page">
	<?php echo ckgd_breadcrumb( [ [ 'Giải đấu', '' ] ] ); ?>
	<div class="ckgd-phead"><div>
		<span class="ckgd-eyebrow"><?php echo count( $info ); ?> giải đấu đang có trận</span>
		<h1>Tất cả <span class="ckgd-grad">giải đấu</span></h1>
		<p>Chọn giải đấu để xem lịch thi đấu, kết quả, bảng xếp hạng và phòng live.</p>
	</div></div>
	<label class="ckgd-filter ckgd-wide"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Tìm giải đấu hoặc quốc gia…" data-filter-cards></label>
	<div class="ckgd-lgrid">
		<?php foreach ( $info as $lid => $l ) : ?>
			<a class="ckgd-lcard" href="<?php echo esc_url( ckgd_url_league( $l ) ); ?>" data-search="<?php echo esc_attr( strtolower( remove_accents( $l['name'] . ' ' . $l['name_en'] . ' ' . $l['country'] ) ) ); ?>">
				<?php echo ckgd_img( $l['logo'], $l['name'], 'ckgd-ll', 40, 'league' ); ?>
				<span><b><?php echo esc_html( $l['name'] ); ?></b><small><?php if ( $l['flag'] ) : ?><img src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="14" height="10" loading="lazy"><?php endif; ?><?php echo esc_html( $l['country'] ); ?></small></span>
				<em><?php echo (int) $count[ $lid ]; ?> trận</em>
			</a>
		<?php endforeach; ?>
	</div>
</div>
<?php
get_footer();
