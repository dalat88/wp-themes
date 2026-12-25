<?php
defined('ABSPATH') || exit;
TLH_API::prefetch(array('leagues.json', 'odds/' . tlh_today('Ymd') . '.json', 'odds/' . tlh_today('Ymd', 1) . '.json', 'odds/live.json', 'sidebar.json', 'video/livestream.json', 'video/all.json'));
$hours = tlh_by_hour(array_slice(tlh_mk_followed(tlh_mk_next(23)), 0, 60));
$inplay = tlh_mk_inplay();
get_header();
?>
<div class="tlh-casing tlh-flow">
    <section class="tlh-daybox">
        <header><h2>24 giờ tới</h2><p>Cột cao là giờ có nhiều trận. Bấm vào một giờ để tới các trận của giờ đó.</p></header>
        <?php echo tlh_day_clock($hours); ?>
    </section>
    <div class="tlh-lattice">
        <div class="tlh-flow">
            <?php if ($inplay) : ?>
                <section class="tlh-section tlh-running"><header class="tlh-section-masthead"><h2><i class="tlh-speck"></i><?php echo esc_html(TLH_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận</small></h2><a href="<?php echo esc_url(tlh_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo tlh_mk_inplay_html(6); ?></div></section>
            <?php endif; ?>
            <section class="tlh-section tlh-boardbox">
                <header class="tlh-section-masthead"><h2>Tỷ lệ kèo theo giờ bóng lăn</h2><a href="<?php echo esc_url(tlh_url('odds')); ?>">Đủ các giải <span aria-hidden="true">→</span></a></header>
                <?php echo $hours ? implode('', array_map('tlh_hour', $hours)) : tlh_empty('Chưa có tỷ lệ cho 24 giờ tới.'); ?>
            </section>
            <?php echo tlh_mk_posts('Đọc trước trận'); ?>
            <?php echo tlh_intro('home'); ?>
        </div>
        <aside class="tlh-vertical">
            <?php echo tlh_card(TLH_SEO_PAGES['moves']['label'], tlh_mk_moves_list(array_slice(tlh_mk_moves(tlh_mk_followed(tlh_mk_next(24))), 0, 8)), tlh_url('moves')); ?>
            <?php echo tlh_mk_on_air(8); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
            <?php echo tlh_mk_scorers_list(6); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
