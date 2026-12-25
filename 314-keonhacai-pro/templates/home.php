<?php
defined('ABSPATH') || exit;
KNP_API::prefetch(array('leagues.json', 'odds/' . knp_today('Ymd') . '.json', 'odds/' . knp_today('Ymd', 1) . '.json', 'odds/live.json', 'video/livestream.json', 'video/all.json', 'video/news.json'));
$rows = knp_mk_next(48);
$groups = array();
foreach (array_slice($rows, 0, 24) as $m) {
    $groups[$m['league']][] = $m;
}
$inplay = knp_mk_inplay();
$videos = knp_mk_videos()['news'];
get_header();
?>
<div class="knp-holder knp-portal">
    <aside class="knp-stackcol knp-portal-left"><?php echo knp_league_column($rows); ?></aside>
    <div class="knp-newsline">
        <?php if ($inplay) : ?>
            <section class="knp-section"><header class="knp-section-capline"><h2>Kèo trong trận <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(knp_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo knp_mk_inplay_html(5); ?></div></section>
        <?php endif; ?>
        <section class="knp-section knp-scoreboard">
            <header class="knp-section-capline"><h2>Kèo nổi bật 48 giờ tới</h2><a href="<?php echo esc_url(knp_url('odds')); ?>">Kèo theo ngày <span aria-hidden="true">→</span></a></header>
            <?php echo $groups ? implode('', array_map(fn ($list) => knp_deals($list[0]['league_rec'], $list), $groups)) : knp_empty('Chưa có tỷ lệ cho 48 giờ tới.'); ?>
        </section>
        <?php echo $videos ? knp_card('Video bóng đá', knp_mk_video_grid(array_slice($videos, 0, 6)), knp_url('videos')) : ''; ?>
        <?php echo knp_mk_posts('Nhận định và bài mới'); ?>
        <?php echo knp_intro('home'); ?>
    </div>
    <aside class="knp-stackcol">
        <?php echo knp_mk_on_air(8); ?>
        <?php echo knp_card(KNP_SEO_PAGES['moves']['label'], knp_mk_moves_list(array_slice(knp_mk_moves(knp_mk_followed($rows)), 0, 8)), knp_url('moves')); ?>
        <?php get_template_part('parts/football-sidebar'); ?>
        <?php echo knp_mk_scorers_list(8); ?>
    </aside>
</div>
<?php
get_footer();
