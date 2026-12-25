<?php
defined('ABSPATH') || exit;
GOM_API::prefetch(array('video/livestream.json', 'video/all.json', 'leagues.json', 'odds/' . gom_today('Ymd') . '.json'));
$ctx = gom_ctx();
$feed = $ctx['data'];
$today = gom_today('Ymd');
$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : gom_count_states($feed['matches']);
$on_air = gom_streams_live();
$on_air = is_wp_error($on_air) ? array() : $on_air;
$esports = gom_esports_events();
$draws = array();
foreach (array_keys(gom_lot_regions()) as $region) {
    $draws[$region] = gom_lot_region_draws($region, 1)[0] ?? null;
}
$draws = array_filter($draws);
$next = null;
foreach (array('mn', 'mt', 'mb') as $region) {
    if (gom_lot_region_phase($region) !== 'after') {
        $next = $region;
        break;
    }
}
get_header();
?>
<div class="gom-outer">
    <?php if (gom_design('home_banner')) : ?>
        <ul class="gom-now" aria-label="Đang diễn ra">
            <li><a href="<?php echo esc_url(gom_url('live')); ?>"><?php echo gom_icon('ball'); ?><span>Bóng đá</span><b><i data-count-live><?php echo (int) $count['live']; ?></i> trận đang đá</b><small><?php echo (int) $count['all']; ?> trận hôm nay</small></a></li>
            <li><a href="<?php echo esc_url($next ? gom_lottery_url($next) : gom_url('lottery')); ?>"><?php echo gom_icon('ticket'); ?><span>Xổ số</span>
                <?php if ($next) : ?>
                    <b><?php echo esc_html(gom_lottery_name($next)); ?> <?php echo gom_lot_region_phase($next) === 'live' ? 'đang quay' : 'quay ' . esc_html(gom_lot_regions()[$next]['start']); ?></b><small>Kết quả hiện ngay khi quay</small>
                <?php else : ?>
                    <b>Đã đủ ba miền</b><small>Kết quả hôm nay</small>
                <?php endif; ?></a></li>
            <li><a href="<?php echo esc_url(gom_url('esports')); ?>"><?php echo gom_icon('pad'); ?><span>Esports</span><b><?php echo count($esports['live']); ?> trận đang phát</b><small><?php echo count($esports['next']); ?> trận sắp tới</small></a></li>
            <li><a href="<?php echo esc_url(gom_url('stream')); ?>"><?php echo gom_icon('play'); ?><span>Trực tiếp</span><b><?php echo count($on_air); ?> kênh đang phát</b><small>Nhiều môn, có bình luận</small></a></li>
        </ul>
    <?php endif; ?>
    <div class="gom-owner">
        <div class="gom-listfeed">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo gom_card('Trận đấu hôm nay', gom_empty($feed->get_error_message())); ?>
            <?php else : ?>
                <section class="gom-module" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                    <header class="gom-module-caption">
                        <h2>Bóng đá hôm nay <small><?php echo esc_html(gom_date_label($ctx['date'])); ?></small></h2>
                        <nav class="gom-dayjump" aria-label="Ngày khác"><a href="<?php echo esc_url(gom_url('results')); ?>">← Kết quả</a><a href="<?php echo esc_url(gom_url('fixtures')); ?>">Lịch thi đấu →</a></nav>
                    </header>
                    <?php echo gom_filters($count); ?>
                    <div class="gom-module-middle gom-bunches"><?php echo gom_match_groups(gom_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'home', 'empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
                </section>
            <?php endif; ?>
            <?php
            if ($on_air) {
                echo gom_card('Đang phát trực tiếp', gom_live_grid(array_slice($on_air, 0, 4)), gom_url('stream'));
            }
            echo gom_esports_card(0, 6);
            $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
            update_post_thumbnail_cache($news);
            if ($news->have_posts()) {
                ob_start();
                echo '<div class="gom-items">';
                while ($news->have_posts()) {
                    $news->the_post();
                    get_template_part('parts/post-card');
                }
                echo '</div>';
                wp_reset_postdata();
                echo gom_card('Bài mới', ob_get_clean(), gom_url('news'));
            }
            echo gom_intro('home');
            ?>
        </div>
        <aside class="gom-wing">
            <?php
            foreach ($draws as $draw) {
                echo gom_lot_card($draw);
            }
            foreach (array_keys(gom_lot_vietlott_games()) as $game) {
                $newest = gom_lot_vl_draws($game, 1)[0] ?? null;
                echo $newest ? gom_lot_vl_card($newest) : '';
            }
            get_template_part('parts/football-sidebar');
            ?>
        </aside>
    </div>
</div>
<?php
get_footer();
