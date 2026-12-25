<?php
defined('ABSPATH') || exit;
GML_API::prefetch(array('video/livestream.json', 'video/all.json', 'leagues.json', 'odds/' . gml_today('Ymd') . '.json'));
$ctx = gml_ctx();
$feed = $ctx['data'];
$count = is_wp_error($feed) ? array() : gml_count_states($feed['matches']);
$today = gml_today('Ymd');
$live = gml_streams_live();
$next = gml_streams_schedule();
$live = is_wp_error($live) ? array() : $live;
$next = is_wp_error($next) ? array() : $next;
$ready = array_values(array_filter($live, fn ($e) => array_filter(array_column($e['streams'], 'url'))));
$stage = $ready[0] ?? $next[0] ?? null;
$stage_live = (bool) $ready;
$order = array_count_values(array_column($live, 'sport'));
$cards = $live;
usort($cards, fn ($a, $b) => array($order[$b['sport']], $a['sport']) <=> array($order[$a['sport']], $b['sport']));
get_header();
?>
<div class="gml-container">
    <?php if ($stage && gml_design('home_banner')) : ?>
        <section class="gml-stage" aria-label="<?php echo $stage_live ? 'Đang phát' : 'Sắp phát'; ?>">
            <a class="gml-stage-prime" href="<?php echo esc_url(gml_stream_url($stage)); ?>">
                <span class="gml-stage-ticket<?php echo $stage_live ? ' gml-at-live' : ''; ?>"><?php echo $stage_live ? 'Trực tiếp' : esc_html(gml_time($stage['ts']) . ' ' . gml_date_label(gml_time($stage['ts'], 'Y-m-d'))); ?></span>
                <span class="gml-stage-rivals">
                    <span><?php echo gml_stream_img($stage['home']['logo'], 'Logo ' . $stage['home']['name'], 88); ?><b><?php echo esc_html($stage['home']['name']); ?></b></span>
                    <i><?php echo $stage_live ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg>' : 'VS'; ?></i>
                    <span><?php echo gml_stream_img($stage['away']['logo'], 'Logo ' . $stage['away']['name'], 88); ?><b><?php echo esc_html($stage['away']['name']); ?></b></span>
                </span>
                <span class="gml-stage-summary"><?php echo esc_html($stage['sport_label'] . ' · ' . $stage['league']['name']); ?><em><?php echo $stage_live ? 'Xem ngay' : 'Xem lịch'; ?></em></span>
            </a>
            <div class="gml-stage-after">
                <h2>Sắp lên sóng</h2>
                <ol>
                    <?php foreach (array_slice($next, $stage_live ? 0 : 1, 6) as $e) : ?>
                        <li><a href="<?php echo esc_url(gml_stream_url($e)); ?>"><time><?php echo esc_html(gml_time($e['ts'])); ?><small><?php echo esc_html(gml_time($e['ts'], 'd/m')); ?></small></time><span><b><?php echo esc_html($e['home']['name'] . ' vs ' . $e['away']['name']); ?></b><small><?php echo esc_html($e['sport_label'] . ' · ' . $e['league']['name']); ?></small></span></a></li>
                    <?php endforeach; ?>
                </ol>
                <?php echo $next ? '' : gml_empty('Chưa có lịch phát mới.'); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php echo gml_card('Đang phát', $cards ? gml_live_grid(array_slice($cards, 0, 12)) : gml_empty('Hiện chưa có trận nào đang phát.'), gml_url('stream')); ?>

    <?php if ($next) : ?>
        <section class="gml-pane gml-primer">
            <header class="gml-pane-heading"><h2>Lịch phát sóng</h2><a href="<?php echo esc_url(gml_url('stream')); ?>">Toàn bộ lịch <span aria-hidden="true">→</span></a></header>
            <?php echo gml_guide_list(array_slice($next, 0, 15)); ?>
        </section>
    <?php endif; ?>

    <div class="gml-matrix">
        <div class="gml-listfeed">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo gml_card('Tỷ số hôm nay', gml_empty($feed->get_error_message())); ?>
            <?php else : ?>
                <section class="gml-pane" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                    <header class="gml-pane-heading"><h2>Tỷ số hôm nay <small><?php echo esc_html(gml_date_label($ctx['date'])); ?></small></h2><a href="<?php echo esc_url(gml_url('live')); ?>"><span data-count-live><?php echo (int) $count['live']; ?></span> trận đang đá <span aria-hidden="true">→</span></a></header>
                    <?php echo gml_filters($count); ?>
                    <div class="gml-pane-middle gml-bunches"><?php echo gml_match_groups(gml_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'home', 'empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
                </section>
            <?php endif; ?>
            <?php
            $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
            update_post_thumbnail_cache($news);
            if ($news->have_posts()) {
                ob_start();
                echo '<div class="gml-records">';
                while ($news->have_posts()) {
                    $news->the_post();
                    get_template_part('parts/post-card');
                }
                echo '</div>';
                wp_reset_postdata();
                echo gml_card('Bài mới', ob_get_clean(), gml_url('news'));
            }
            echo gml_intro('home');
            ?>
        </div>
        <aside class="gml-column gml-flank">
            <?php
            $region = 'mb';
            foreach (array('mn', 'mt') as $id) {
                if (gml_lot_region_phase($id) === 'live') {
                    $region = $id;
                }
            }
            $draw = gml_lot_region_draws($region, 1)[0] ?? null;
            echo $draw ? gml_lot_card($draw) : '';
            echo gml_card('Xổ số hôm nay', gml_lot_today_stations(), gml_url('lottery'));
            get_template_part('parts/football-sidebar');
            ?>
        </aside>
    </div>
</div>
<?php
get_footer();
