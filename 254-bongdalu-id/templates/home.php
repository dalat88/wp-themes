<?php
defined('ABSPATH') || exit;
$ctx = blu_ctx();
$feed = $ctx['data'];
$today = blu_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : blu_count_states($feed['matches']);
?>
<?php if (blu_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(BLU_TZ)); ?>
<section class="blu-today" aria-label="Tổng quan hôm nay">
    <div class="blu-today-daycell"><small><?php echo esc_html(explode(',', blu_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="blu-today-words">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(blu_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="blu-today-digits">
        <li class="blu-be-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="blu-today-cta">
        <a class="blu-button blu-be-live" href="<?php echo esc_url(blu_url('stream')); ?>"><i class="blu-bullet"></i>Xem trực tiếp</a>
        <a class="blu-button blu-be-ghost" href="<?php echo esc_url(blu_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo blu_card('Trận đấu hôm nay', blu_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(BLU::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && blu_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(blu_state($m), array('live', 'ht'), true) ? 0 : (blu_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo blu_design('home_slider') ? blu_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="blu-module" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="blu-module-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(blu_date_label($ctx['date'])); ?></small></h2>
                    <nav class="blu-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(blu_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(blu_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo blu_filters($count); ?>
                <div class="blu-module-inner blu-bunches"><?php echo blu_match_groups(blu_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="blu-articles">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo blu_card('Tin bóng đá mới', ob_get_clean(), blu_url('news'));
        endif;
        echo blu_intro('home');
        ?>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
