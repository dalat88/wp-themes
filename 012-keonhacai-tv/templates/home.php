<?php
defined('ABSPATH') || exit;
KNT_API::prefetch(array('video/livestream.json', 'video/all.json', 'leagues.json', 'odds/' . knt_today('Ymd') . '.json', 'odds/' . knt_today('Ymd', 1) . '.json', 'odds/live.json', 'video/news.json', 'sidebar.json'));
$live = knt_streams_live();
$live = is_wp_error($live) ? array() : $live;
$next = knt_streams_schedule();
$next = is_wp_error($next) ? array() : $next;
$football = fn (array $events) => array_values(array_filter($events, fn ($e) => $e['sport'] === 'football'))[0] ?? null;
$main = $football($live) ?? $live[0] ?? $football($next) ?? $next[0] ?? null;
$groups = array();
foreach (knt_mk_next(48, 24) as $m) {
    $groups[$m['league']][] = $m;
}
$inplay = knt_mk_inplay();
$videos = knt_mk_videos()['news'];
get_header();
?>
<div class="knt-shellbox knt-flow">
    <?php if ($main) : ?>
        <section class="knt-studio" aria-label="Chương trình hôm nay">
            <?php echo knt_big_screen($main, (bool) $live); ?>
            <div class="knt-studio-lesson"><h2>Chương trình <a href="<?php echo esc_url(knt_url('stream')); ?>">Cả ngày <span aria-hidden="true">→</span></a></h2><?php echo knt_guide($live, $next, 30); ?></div>
        </section>
    <?php endif; ?>
    <div class="knt-layout">
        <div class="knt-flow">
            <?php if ($inplay) : ?>
                <section class="knt-bay"><header class="knt-bay-masthead"><h2><?php echo esc_html(KNT_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận</small></h2><a href="<?php echo esc_url(knt_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo knt_mk_inplay_html(5); ?></div></section>
            <?php endif; ?>
            <section class="knt-bay knt-matchboard">
                <header class="knt-bay-masthead"><h2>Trận hay sắp đá</h2><a href="<?php echo esc_url(knt_url('odds')); ?>">Kèo theo ngày <span aria-hidden="true">→</span></a></header>
                <?php echo $groups ? implode('', array_map(fn ($list) => knt_tickets($list[0]['league_rec'], $list), $groups)) : knt_empty('Chưa có kèo cho 48 giờ tới.'); ?>
            </section>
            <?php echo $videos ? knt_card(KNT_SEO_PAGES['videos']['label'], knt_mk_video_grid(array_slice($videos, 0, 8)), knt_url('videos')) : ''; ?>
            <?php echo knt_mk_posts('Góc bình luận'); ?>
            <?php echo knt_intro('home'); ?>
        </div>
        <aside class="knt-pillar">
            <?php echo knt_card(KNT_SEO_PAGES['moves']['label'], knt_mk_moves_list(array_slice(knt_mk_moves(knt_mk_followed(knt_mk_next(48))), 0, 7)), knt_url('moves')); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
            <?php echo knt_mk_scorers_list(8); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
