<?php
defined( 'ABSPATH' ) || exit;
TNU_API::prefetch( array(
	'leagues.json',
	'odds/' . tnu_today( 'Ymd' ) . '.json',
	'odds/' . tnu_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = tnu_mk_next( 48 );
$inplay = tnu_mk_inplay();
get_header();
?>
<div class="tnu-container tnu-flow">
    <section class="tnu-creed">
        <div class="tnu-creed-say"><h2>Mười tiêu chí hàng đầu</h2><p>Trang này xếp thứ tự <strong>điều cần kiểm tra</strong>, không xếp thứ tự nhà cái. Bạn cầm danh sách này và tự soi bất kỳ trang nào.</p><p><a class="tnu-creed-proceed" href="<?php echo esc_url( home_url( '/cach-tu-cham-diem/' ) ); ?>">Tự chấm điểm</a><a href="<?php echo esc_url( home_url( '/vi-sao-khong-xep-hang/' ) ); ?>">Vì sao không xếp hạng</a></p></div>
        <?php echo tnu_criteria(); ?>
    </section>
    <div class="tnu-matrix">
        <div class="tnu-flow">
            <?php if ( $rows ) : ?>
                <section class="tnu-shelf tnu-table"><header class="tnu-shelf-toprow"><h2>Bảng giá tham khảo <small>48 giờ tới</small></h2><a href="<?php echo esc_url( tnu_url( 'odds' ) ); ?>">Đủ các giải <span aria-hidden="true">→</span></a></header><?php echo tnu_price_table( array_slice( $rows, 0, 18 ) ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="tnu-shelf"><header class="tnu-shelf-toprow"><h2><?php echo esc_html( TNU_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( tnu_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo tnu_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo tnu_mk_posts( 'Bài hướng dẫn', 6 ); ?>
            <?php echo tnu_intro( 'home' ); ?>
        </div>
        <aside class="tnu-colbox">
            <?php echo tnu_card( TNU_SEO_PAGES['compare']['label'], tnu_margin_table( $rows ), tnu_url( 'compare' ) ); ?>
            <?php echo tnu_card( TNU_SEO_PAGES['moves']['label'], tnu_mk_moves_list( array_slice( tnu_mk_moves( tnu_mk_followed( tnu_mk_next( 48 ) ) ), 0, 6 ) ), tnu_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
