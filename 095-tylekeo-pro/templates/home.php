<?php
defined('ABSPATH') || exit;
TLP_API::prefetch(array('leagues.json', 'odds/' . tlp_today('Ymd') . '.json', 'odds/' . tlp_today('Ymd', 1) . '.json', 'odds/live.json', 'sidebar.json', 'video/livestream.json', 'video/all.json'));
$rows = tlp_mk_next(36);
$inplay = tlp_mk_inplay();
get_header();
?>
<div class="tlp-container tlp-newsline">
    <?php if ($inplay) : ?>
        <section class="tlp-pane"><header class="tlp-pane-toprow"><h2><?php echo esc_html(TLP_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(tlp_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="8"><?php echo tlp_mk_inplay_html(8); ?></div></section>
    <?php endif; ?>
    <section class="tlp-pane tlp-table">
        <header class="tlp-pane-toprow"><h2>Bảng chính 36 giờ tới</h2><?php echo tlp_status_line($rows); ?><a href="<?php echo esc_url(tlp_url('odds')); ?>">Theo ngày <span aria-hidden="true">→</span></a></header>
        <?php echo $rows ? tlp_mk_table(array_slice($rows, 0, 26), tlp_sheet_head(), 'tlp_sheet_row', 'tlp-sheet', 21) : tlp_empty('Chưa có tỷ lệ cho 36 giờ tới.'); ?>
    </section>
    <div class="tlp-thirds">
        <?php echo tlp_card(TLP_SEO_PAGES['moves']['label'], tlp_mk_moves_list(array_slice(tlp_mk_moves(tlp_mk_followed($rows)), 0, 10)), tlp_url('moves')); ?>
        <?php echo tlp_mk_on_air(10); ?>
        <?php echo tlp_mk_scorers_list(10); ?>
    </div>
    <div class="tlp-lattice">
        <div class="tlp-newsline">
            <?php echo tlp_card(TLP_SEO_PAGES['trends']['label'], tlp_mk_trends_table(12), tlp_url('trends')); ?>
            <?php echo tlp_mk_posts('Ghi chép mới'); ?>
            <?php echo tlp_intro('home'); ?>
        </div>
        <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar'); ?></aside>
    </div>
</div>
<?php
get_footer();
