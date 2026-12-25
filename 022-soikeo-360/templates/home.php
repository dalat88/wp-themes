<?php
defined( 'ABSPATH' ) || exit;
$rows = skts_mk_next( 48 );
$lanes = array(
	'mw' => '1X2',
	'ou' => 'Tài xỉu',
	'ah' => 'Châu Á'
);

get_header();
?>
<div class="skts-casing skts-desk">
    <header class="skts-cap">
        <div>
            <small>Soi Kèo 360 &nbsp; / &nbsp; <?php echo esc_html( skts_date_label( skts_today( 'Ymd' ) ) ); ?></small>
            <h2>Ba thị trường chính</h2>
        </div>
        <a href="<?php echo esc_url( skts_url( 'compare' ) ); ?>">So sánh nguồn giá ↗</a>
    </header>
    <p class="skts-memo"><b>18+</b> Giá theo giờ Việt Nam, chỉ để tham khảo.</p>
    <?php
	skts_metrics( array(
		'Trận có tỷ lệ' => count( $rows ),
		'Nguồn 1X2' => count( skts_mk_sources( $rows ) ),
		'Giải đấu' => count( array_unique( array_column( $rows, 'league' ) ) )
	) );
	?>
    <div class="skts-lanes">
        <?php foreach ( $lanes as $mk => $name ) : ?>
            <section>
                <h3><?php echo esc_html( $name ); ?><small><?php echo count( skts_valid_quotes( $rows, $mk ) ); ?> trận</small></h3>
                <div class="skts-lane"><?php skts_tiles( $rows, $mk, 4 ); ?></div>
            </section>
        <?php endforeach; ?>
    </div>
    <section class="skts-slab skts-boardbox">
        <header class="skts-slab-frontline">
            <h2>Bảng giá trước trận · 48 giờ tới</h2>
            <a href="<?php echo esc_url( skts_url( 'odds' ) ); ?>">Xem theo ngày →</a>
        </header>
        <?php echo $rows ? skts_price_table( array_slice( $rows, 0, 12 ) ) : skts_empty( 'Chưa có tỷ lệ trước trận.' ); ?>
    </section>
<?php echo skts_intro('home'); ?>
</div>
<?php
get_footer();
