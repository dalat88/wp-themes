<?php
defined('ABSPATH') || exit;
TLL_API::prefetch(array('odds/live.json', 'leagues.json', 'odds/' . tll_today('Ymd') . '.json', 'odds/' . tll_today('Ymd', 1) . '.json', 'video/news.json'));
$rows = tll_mk_next(48);
$inplay = tll_mk_inplay();
$lines = array_slice(tll_mk_line_moves(tll_mk_followed($rows)), 0, 12);
$videos = tll_mk_videos()['news'];
get_header();
?>
<div class="tll-holder tll-listfeed">
    <div class="tll-desk<?php echo $inplay ? '' : ' tll-desk-quiet'; ?>">
        <section class="tll-slab tll-running">
            <header class="tll-slab-upperbar"><h2><i class="tll-point"></i>Kèo đang chạy <small><span data-count-live><?php echo count($inplay); ?></span> trận</small></h2><a href="<?php echo esc_url(tll_url('inplay')); ?>">Tất cả <span aria-hidden="true">→</span></a></header>
            <div data-inplay="10"><?php echo tll_mk_inplay_html(10); ?></div>
        </section>
        <?php echo tll_card('Dòng giá vừa đổi', tll_mk_moves_list(array_slice(tll_mk_moves(tll_mk_followed($rows)), 0, 12)), tll_url('moves')); ?>
    </div>
    <?php if ($lines) : ?>
        <section class="tll-ticks" aria-label="Mức kèo đã đổi">
            <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                <a href="<?php echo esc_url(tll_match_url($m)); ?>"><small><?php echo esc_html(TLL_MK_MARKETS[$mk][0] . ' · ' . $m['league_rec']['short']); ?></small><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><span><s><?php echo esc_html($was); ?></s> → <em class="tll-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></em></span></a>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <div class="tll-mesh">
        <div class="tll-listfeed">
            <header class="tll-boardhead"><h2>Bảng kèo hôm nay</h2><a href="<?php echo esc_url(tll_url('odds')); ?>">Ngày khác <span aria-hidden="true">→</span></a></header>
            <?php echo tll_odds_card(tll_today('Y-m-d')); ?>
            <?php echo $videos ? tll_card('Video mới', tll_mk_video_grid(array_slice($videos, 0, 8)), tll_url('videos')) : ''; ?>
            <?php echo tll_mk_posts('Bài viết mới'); ?>
            <?php echo tll_intro('home'); ?>
        </div>
        <aside class="tll-stackcol">
            <?php echo tll_mk_on_air(8); ?>
            <?php echo tll_mk_scorers_list(6); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
