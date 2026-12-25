<?php
defined('ABSPATH') || exit;
$ctx = bdbh_ctx();
$feed = $ctx['data'];
$today = bdbh_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdbh_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdbh_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDBH_TZ));
$rank = function ($m) {
    $state = bdbh_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdbh_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
?>

<div class="bdbh-outer bdbh-desk">
<?php if (bdbh_design('home_banner')) : ?>
<section class="bdbh-clubs"><h2>Cuộc đua thứ hạng</h2><nav aria-label="Bảng điểm từng giải"><?php foreach ($featured as $l) : ?><a href="<?php echo esc_url(bdbh_standings_url($l)); ?>"><?php echo bdbh_img('leagues',$l['id'],'',34); ?><b><?php echo esc_html($l['name']); ?></b></a><?php endforeach; ?></nav></section>
<?php endif; ?>
<div class="bdbh-boardgrid">
<div class="bdbh-stackbox">
<div class="bdbh-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
<div class="bdbh-stackbox">
<?php if (bdbh_design('home_slider') && $picks) echo bdbh_spotlight(array_slice($picks, 0, 8), $feed['leagues'], $today); ?>

        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdbh_card('Trận đấu hôm nay', bdbh_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdbh-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdbh-section-crown">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdbh_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdbh-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdbh_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdbh_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdbh_filters($count); ?>
                <div class="bdbh-section-core bdbh-groupset"><?php echo bdbh_match_groups(bdbh_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdbh-articles">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdbh_card('Tin bóng đá mới', ob_get_clean(), bdbh_url('news'));
        endif;
        ?>
<?php echo bdbh_intro('home'); ?>
</div>
<?php get_footer();
