<?php
defined( 'ABSPATH' ) || exit;
NCT_API::prefetch( array(
	'leagues.json',
	'odds/' . nct_today( 'Ymd' ) . '.json',
	'odds/' . nct_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$rows = nct_mk_next( 36, 14 );
$inplay = nct_mk_inplay();
get_header();
?>
<div class="nct-ask">
    <div class="nct-envelope">
        <h2>Bạn muốn hỏi gì về độ uy tín?</h2>
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><input type="search" name="s" aria-label="Từ khoá câu hỏi" placeholder="Ví dụ: giấy phép, rút tiền, khoá tài khoản" required><button type="submit">Tìm câu trả lời</button></form>
        <p>Trang không quảng cáo, không xếp hạng và không giới thiệu nhà cái nào. 18+.</p>
    </div>
</div>
<div class="nct-envelope nct-channel">
    <div class="nct-faqs">
        <?php echo nct_questions( 'hoi-ve-uy-tin', 6 ); ?>
        <?php echo nct_questions( 'hoi-ve-tien-va-tai-khoan', 6 ); ?>
    </div>
    <div class="nct-mesh">
        <div class="nct-channel">
            <?php if ( $rows ) : ?>
                <section class="nct-module nct-panelboard"><header class="nct-module-caption"><h2>Tỷ lệ tham khảo</h2><a href="<?php echo esc_url( nct_url( 'odds' ) ); ?>">Xem theo ngày <span aria-hidden="true">→</span></a></header><?php echo nct_price_table( $rows ); ?></section>
            <?php endif; ?>
            <?php if ( $inplay ) : ?>
                <section class="nct-module"><header class="nct-module-caption"><h2><?php echo esc_html( NCT_SEO_PAGES['inplay']['label'] ); ?> <small><span data-count-live><?php echo count( $inplay ); ?></span> trận</small></h2><a href="<?php echo esc_url( nct_url( 'inplay' ) ); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo nct_mk_inplay_html( 5 ); ?></div></section>
            <?php endif; ?>
            <?php echo nct_mk_posts( 'Bài mới', 6 ); ?>
            <?php echo nct_intro( 'home' ); ?>
        </div>
        <aside class="nct-vertical">
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo nct_card( NCT_SEO_PAGES['moves']['label'], nct_mk_moves_list( array_slice( nct_mk_moves( nct_mk_followed( nct_mk_next( 48 ) ) ), 0, 6 ) ), nct_url( 'moves' ) ); ?>
            <?php echo nct_mk_on_air( 5 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
