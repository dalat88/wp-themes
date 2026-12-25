<?php
defined('ABSPATH') || exit;
$ctx = bdlv_ctx();
$feed = $ctx['data'];
$today = bdlv_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdlv_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdlv_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDLV_TZ));
$rank = function ($m) {
    $state = bdlv_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdlv_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
?>

<div class="bdlv-holder bdlv-desk">
<?php if (bdlv_design('home_banner')) : ?>
<section class="bdlv-splash">
<div><small><?php echo esc_html(bdlv_date_label($ctx['date'])); ?></small><h2>Trực tiếp hôm nay</h2>
<a class="bdlv-jump" href="<?php echo esc_url(bdlv_url('live')); ?>">Xem tỷ số trực tiếp ↗</a></div>
<div class="bdlv-meters">
<?php foreach (array('live'=>'Đang đá','ns'=>'Sắp đá','all'=>'Tổng trận') as $k=>$name) : ?><div><b<?php if ($k === 'live') echo ' data-count-live'; ?>><?php echo (int)$count[$k]; ?></b><?php echo esc_html($name); ?></div><?php endforeach; ?>
</div></section>
<?php endif; ?>
<?php if (bdlv_design('home_slider') && $picks) echo bdlv_spotlight(array_slice($picks, 0, 8), $feed['leagues'], $today); ?>

<div class="bdlv-boardgrid">
<div class="bdlv-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdlv_card('Trận đấu hôm nay', bdlv_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdlv-tray" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdlv-tray-header">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdlv_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdlv-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdlv_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdlv_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdlv_filters($count); ?>
                <div class="bdlv-tray-middle bdlv-sets"><?php echo bdlv_match_groups(bdlv_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
<div class="bdlv-stackbox">
<nav class="bdlv-catalog" aria-label="Các giải nổi bật">
<h2>Giải nổi bật</h2>
<?php foreach ($featured as $l) : ?>
<a href="<?php echo esc_url(bdlv_league_url($l)); ?>"><?php echo bdlv_img('leagues', $l['id'], '', 22); ?><span><?php echo esc_html($l['name']); ?></span><i>›</i></a>
<?php endforeach; ?>
</nav>

<div class="bdlv-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdlv-newsitems">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdlv_card('Tin bóng đá mới', ob_get_clean(), bdlv_url('news'));
        endif;
        ?>
<?php echo bdlv_intro('home'); ?>
</div>
<?php get_footer();
