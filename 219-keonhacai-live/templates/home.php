<?php
defined('ABSPATH') || exit;
KNL_API::prefetch(array('odds/live.json', 'leagues.json', 'odds/' . knl_today('Ymd') . '.json', 'odds/' . knl_today('Ymd', 1) . '.json', 'video/livestream.json', 'video/all.json', 'sidebar.json'));
$rows = knl_mk_next(48);
$inplay = knl_mk_inplay();
$groups = array();
foreach (array_slice($rows, 0, 30) as $m) {
    $groups[$m['league']][] = $m;
}
$lines = array_slice(knl_mk_line_moves(knl_mk_followed($rows)), 0, 10);
get_header();
?>
<div class="knl-shellbox knl-panes">
    <section class="knl-unit knl-pane knl-pane-catalog">
        <header class="knl-unit-heading"><h2>Trận sắp đá <small><?php echo count($rows); ?></small></h2><a href="<?php echo esc_url(knl_url('fixtures')); ?>">Lịch <span aria-hidden="true">→</span></a></header>
        <?php echo knl_pane_matches(array_slice($rows, 0, 70)); ?>
    </section>
    <div class="knl-channel">
        <section class="knl-unit knl-now">
            <header class="knl-unit-heading"><h2><i class="knl-point"></i>Kèo live <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(knl_url('inplay')); ?>">Tất cả <span aria-hidden="true">→</span></a></header>
            <div data-inplay="12"><?php echo knl_mk_inplay_html(12); ?></div>
        </section>
        <section class="knl-unit knl-scoreboard">
            <header class="knl-unit-heading"><h2>Bảng kèo 48 giờ tới</h2><a href="<?php echo esc_url(knl_url('odds')); ?>">Theo ngày <span aria-hidden="true">→</span></a></header>
            <?php echo $groups ? implode('', array_map(fn ($list) => knl_strips($list[0]['league_rec'], $list), $groups)) : knl_empty('Chưa có kèo cho 48 giờ tới.'); ?>
        </section>
        <?php echo knl_mk_posts('Soi kèo và bài mới'); ?>
        <?php echo knl_intro('home'); ?>
    </div>
    <aside class="knl-pane knl-pane-lateral">
        <?php echo knl_card(KNL_SEO_PAGES['moves']['label'], knl_mk_moves_list(array_slice(knl_mk_moves(knl_mk_followed($rows)), 0, 12)), knl_url('moves')); ?>
        <?php if ($lines) : ?>
            <section class="knl-unit">
                <header class="knl-unit-heading"><h2>Mức kèo đã đổi</h2></header>
                <ul class="knl-threads"><?php foreach ($lines as [$m, $mk, $was, $now]) : ?><li><a href="<?php echo esc_url(knl_match_url($m)); ?>"><span><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?><small><?php echo esc_html(KNL_MK_MARKETS[$mk][0]); ?></small></span><b><s><?php echo esc_html($was); ?></s> <?php echo esc_html($now); ?></b></a></li><?php endforeach; ?></ul>
            </section>
        <?php endif; ?>
        <?php echo knl_mk_on_air(8); ?>
        <?php get_template_part('parts/football-sidebar'); ?>
        <?php echo knl_mk_scorers_list(6); ?>
    </aside>
</div>
<?php
get_footer();
