<?php
defined('ABSPATH') || exit;
NCH_API::prefetch(array('leagues.json', 'odds/' . nch_today('Ymd') . '.json', 'odds/' . nch_today('Ymd', 1) . '.json', 'odds/live.json', 'video/livestream.json', 'video/all.json', 'video/news.json', 'sidebar.json'));
$rows = nch_mk_next(24);
$moves = nch_mk_moves(nch_mk_followed(nch_mk_next(48)));
$heads = array_merge(nch_desk_posts('canh-bao', 3), nch_desk_posts('thi-truong', 1), nch_desk_posts('huong-dan', 1));
$inplay = nch_mk_inplay();
$videos = nch_mk_videos()['news'];
get_header();
?>
<div class="nch-container nch-flow">
    <?php echo nch_runner(array_slice($moves, 0, 14)); ?>
    <div class="nch-front">
        <div class="nch-heads"><?php foreach ($heads as $i => $post) { echo nch_headline($post, $i === 0); } ?></div>
        <?php echo nch_wire(14); ?>
    </div>
    <div class="nch-layout">
        <div class="nch-flow">
            <?php if ($inplay) : ?>
                <section class="nch-sheet"><header class="nch-sheet-lintel"><h2>Đang đá <small><span data-count-live><?php echo count($inplay); ?></span> trận có giá</small></h2><a href="<?php echo esc_url(nch_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo nch_mk_inplay_html(6); ?></div></section>
            <?php endif; ?>
            <?php echo $rows ? nch_card('Bảng giá 24 giờ tới', nch_mk_table(array_slice($rows, 0, 20), nch_news_head(), 'nch_news_row'), nch_url('odds')) : ''; ?>
            <?php echo $videos ? nch_card(NCH_SEO_PAGES['videos']['label'], nch_mk_video_grid(array_slice($videos, 0, 8)), nch_url('videos')) : ''; ?>
            <?php echo nch_intro('home'); ?>
        </div>
        <aside class="nch-pillar">
            <?php echo nch_mk_on_air(7); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
            <?php echo nch_mk_scorers_list(7); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
