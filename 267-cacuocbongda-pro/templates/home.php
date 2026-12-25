<?php
defined( 'ABSPATH' ) || exit;
CCP_API::prefetch( array(
	'leagues.json',
	'odds/' . ccp_today( 'Ymd' ) . '.json',
	'odds/' . ccp_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = array_values( array_filter( ccp_mk_next( 48 ), 'ccp_win_prices' ) );
$shown = array_slice( $rows, 0, 18 );
$tight = $level = array_slice( $rows, 0, 80 );
usort( $tight, fn ( $a, $b ) => ccp_mk_margin( ccp_win_prices( $a ) ) <=> ccp_mk_margin( ccp_win_prices( $b ) ) );
$gap = fn ( array $m ) => abs( ccp_fair( ccp_win_prices( $m ) )[0] - ccp_fair( ccp_win_prices( $m ) )[2] ) * 100;
usort( $level, fn ( $a, $b ) => $gap( $a ) <=> $gap( $b ) );
$inplay = ccp_mk_inplay();
get_header();
?>
<div class="ccp-holder ccp-listfeed">
    <?php echo ccp_chalkboard( $rows[0] ?? array() ); ?>
    <div class="ccp-matrix">
        <div class="ccp-listfeed">
            <?php if ( $shown ) : ?>
                <section class="ccp-section"><header class="ccp-section-lintel"><h2>Đọc giá thành xác suất <small>48 giờ tới</small></h2><a href="<?php echo esc_url( ccp_url( 'odds' ) ); ?>">Đủ các trận <span aria-hidden="true">→</span></a></header><?php echo ccp_odds_to_chance( $shown ); ?></section>
                <div class="ccp-two-lists">
                    <?php echo ccp_short_list( 'Biên lời mỏng nhất', 'Phần nhà cái giữ lại trong giá 1X2, càng thấp giá càng sát xác suất.', array_slice( $tight, 0, 6 ), fn ( $m ) => number_format( ccp_mk_margin( ccp_win_prices( $m ) ), 1, ',', '' ) . '%' ); ?>
                    <?php echo ccp_short_list( 'Hai đội ngang nhau nhất', 'Chênh lệch khả năng thắng giữa chủ và khách, tính theo điểm phần trăm.', array_slice( $level, 0, 6 ), fn ( $m ) => number_format( $gap( $m ), 1, ',', '' ) ); ?>
                </div>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="ccp-section"><header class="ccp-section-lintel"><h2><?php echo esc_html( CCP_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( ccp_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo ccp_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo ccp_mk_posts( 'Phòng phân tích', 6 ); ?>
            <?php echo ccp_intro( 'home' ); ?>
        </div>
        <aside class="ccp-vertical">
            <?php echo ccp_card( CCP_SEO_PAGES['moves']['label'], ccp_mk_moves_list( array_slice( ccp_mk_moves( ccp_mk_followed( ccp_mk_next( 48 ) ) ), 0, 6 ) ), ccp_url( 'moves' ) ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo ccp_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
