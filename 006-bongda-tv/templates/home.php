<?php
defined('ABSPATH') || exit;
$ctx = bdtv_ctx();
$feed = $ctx['data'];
$today = bdtv_today('Ymd');
BDTV_API::prefetch(array('video/livestream.json', 'video/all.json'));
$soccer = fn ($list) => is_wp_error($list) ? array() : array_values(array_filter($list, fn ($e) => $e['sport'] === 'football'));
$airing = array_slice(array_values(array_filter($soccer(bdtv_streams_live()), fn ($e) => array_filter(array_column($e['streams'], 'url')))), 0, 6);
$airing = count($airing) > 3 && count($airing) < 6 ? array_slice($airing, 0, 3) : $airing;
$slots = array_slice(array_values(array_filter($soccer(bdtv_streams_schedule()), fn ($e) => $e['ts'] >= time() - 900)), 0, 4);
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdtv_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$day = new DateTimeImmutable('today', new DateTimeZone(BDTV_TZ));
$rank = function ($m) {
    $state = bdtv_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdtv_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
$mini = function ($m) {
    $score = bdtv_score($m);
    $label = $score ? $score[0] . ' – ' . $score[1] : bdtv_time($m['ts']);
    return '<a data-mid="' . (int)$m['id'] . '" data-state="' . esc_attr(bdtv_state($m)) . '" data-ts="' . (int)$m['ts'] . '" class="bdtv-pairing" href="' . esc_url(bdtv_match_url($m)) . '"><span>' . esc_html($m['home']['name']) . '</span><b data-score>' . esc_html($label) . '</b><span>' . esc_html($m['away']['name']) . '</span></a>';
};
?>

<div class="bdtv-container bdtv-desk">
<?php if (bdtv_design('home_banner')) : ?>
<section class="bdtv-studio"><div><small>TRỰC TIẾP · <?php echo esc_html($day->format('d/m')); ?></small><h2>Lịch phát sóng</h2><a class="bdtv-jump" href="<?php echo esc_url(bdtv_url('stream')); ?>">▶ &nbsp; Xem lịch trực tiếp</a></div>
<nav data-live-date="<?php echo esc_attr($today); ?>" aria-label="Giờ phát sóng sắp tới"><?php if ($slots) :
    foreach ($slots as $e) : ?>
<a class="bdtv-pairing" href="<?php echo esc_url(bdtv_stream_url($e)); ?>"><b><?php echo esc_html(bdtv_time($e['ts'])); ?></b><span><?php echo esc_html($e['home']['name'] . ' – ' . $e['away']['name']); ?></span><small><?php echo esc_html($e['league']['name']); ?></small></a>
<?php endforeach;
else :
    foreach (array_slice($picks, 0, 3) as $m) {
        echo $mini($m);
    }
endif; ?></nav></section>
<?php endif; ?>
<?php if ($airing) echo bdtv_card('Bóng đá đang phát', '<div class="bdtv-nowair">' . implode('', array_map('bdtv_stream_card', $airing)) . '</div>', bdtv_url('stream')); ?>
<?php if (bdtv_design('home_slider') && $picks) echo bdtv_spotlight(array_slice($picks, 0, 8), $feed['leagues'], $today); ?>

<div class="bdtv-boardgrid">
<div class="bdtv-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdtv_card('Trận đấu hôm nay', bdtv_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdtv-frame" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdtv-frame-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdtv_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdtv-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdtv_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdtv_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdtv_filters($count); ?>
                <div class="bdtv-frame-middle bdtv-batches"><?php echo bdtv_match_groups(bdtv_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
<div class="bdtv-stackbox">
<div class="bdtv-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdtv-newsitems">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdtv_card('Tin bóng đá mới', ob_get_clean(), bdtv_url('news'));
        endif;
        ?>
<?php echo bdtv_intro('home'); ?>
</div>
<?php get_footer();
