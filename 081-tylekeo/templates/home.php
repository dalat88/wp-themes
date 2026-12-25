<?php
defined('ABSPATH') || exit;
TLK_API::prefetch(array('leagues.json', 'odds/' . tlk_today('Ymd') . '.json', 'odds/' . tlk_today('Ymd', 1) . '.json', 'odds/live.json'));
$today = tlk_today('Y-m-d');
$moves = tlk_mk_moves(tlk_mk_followed(tlk_mk_next(48)));
$inplay = tlk_mk_inplay();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php if ($inplay) : ?>
            <section class="tlk-tray"><header class="tlk-tray-masthead"><h2>Kèo đang đá <small><span data-count-live><?php echo count($inplay); ?></span> trận</small></h2><a href="<?php echo esc_url(tlk_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo tlk_mk_inplay_html(6); ?></div></section>
        <?php endif; ?>
        <header class="tlk-ledger-headtext"><h2>Tỷ lệ kèo <?php echo esc_html(lcfirst(tlk_date_label($today))); ?></h2><p>Số đậm là mức chấp hoặc mức tài xỉu, ghi ở dòng của đội chấp. <b class="tlk-be-up">▲</b> giá tăng, <b class="tlk-be-down">▼</b> giá giảm so với lúc mở.</p></header>
        <?php echo tlk_odds_card($today); ?>
        <div class="tlk-both">
            <?php echo tlk_card('Giá giảm nhiều', tlk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 8)), tlk_url('moves')); ?>
            <?php echo tlk_card('Giá tăng nhiều', tlk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 8)), tlk_url('moves')); ?>
        </div>
        <?php echo tlk_card(TLK_SEO_PAGES['trends']['label'], tlk_mk_trends_table(8), tlk_url('trends')); ?>
        <?php echo tlk_mk_posts('Bài mới trong sổ'); ?>
        <?php echo tlk_intro('home'); ?>
    </div>
    <aside class="tlk-colbox">
        <?php echo tlk_mk_on_air(5); ?>
        <?php get_template_part('parts/football-sidebar'); ?>
        <?php echo tlk_mk_scorers_list(8); ?>
    </aside>
</div>
<?php
get_footer();
