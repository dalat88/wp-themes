<?php
defined('ABSPATH') || exit;
NWG_API::prefetch(array('leagues.json', 'odds/' . nwg_today('Ymd') . '.json', 'odds/' . nwg_today('Ymd', 1) . '.json', 'odds/live.json', 'video/news.json'));
$ctx = nwg_ctx();
$feed = $ctx['data'];
$moves = nwg_mk_moves(nwg_mk_followed(nwg_mk_next(24)));
$videos = nwg_mk_videos()['news'];
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo nwg_card('Bảng tỷ số', nwg_empty($feed->get_error_message())); ?>
        <?php else : ?>
            <section class="nwg-shelf nwg-clock" data-live-date="<?php echo esc_attr(nwg_today('Ymd')); ?>" data-filterable>
                <header class="nwg-shelf-upperbar"><h2>Bảng tỷ số <small><?php echo esc_html(nwg_date_label($ctx['date'])); ?> · <span data-count-live><?php echo (int) nwg_count_states($feed['matches'])['live']; ?></span> trận đang đá</small></h2><?php echo nwg_filters(nwg_count_states($feed['matches'])); ?></header>
                <div class="nwg-shelf-middle nwg-sets"><?php echo nwg_clock_list($feed['matches']); ?></div>
            </section>
        <?php endif; ?>
        <?php echo nwg_card(NWG_SEO_PAGES['trends']['label'], nwg_mk_trends_table(8), nwg_url('trends')); ?>
        <?php echo $videos ? nwg_card(NWG_SEO_PAGES['videos']['label'], nwg_mk_video_grid(array_slice($videos, 0, 4)), nwg_url('videos')) : ''; ?>
        <?php echo nwg_mk_posts('Bài mới'); ?>
        <?php echo nwg_intro('home'); ?>
    </div>
    <aside class="nwg-column">
        <?php echo nwg_card(NWG_SEO_PAGES['moves']['label'], nwg_mk_moves_list(array_slice($moves, 0, 8)), nwg_url('moves')); ?>
        <?php echo nwg_mk_on_air(5); ?>
        <?php echo nwg_mk_scorers_list(8); ?>
        <?php get_template_part('parts/football-sidebar'); ?>
    </aside>
</div>
<?php
get_footer();
