<?php
defined('ABSPATH') || exit;
$ctx = ps_ctx();
$feed = $ctx['data'];
$today = ps_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : ps_count_states($feed['matches']);
?>
<?php if (ps_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(PS_TZ)); ?>
<section class="ps-today" aria-label="Tổng quan hôm nay">
    <div class="ps-today-thisday"><small><?php echo esc_html(explode(',', ps_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="ps-today-script">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(ps_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="ps-today-digits">
        <li class="ps-may-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="ps-today-cta">
        <a class="ps-control ps-may-live" href="<?php echo esc_url(ps_url('stream')); ?>"><i class="ps-pin"></i>Xem trực tiếp</a>
        <a class="ps-control ps-may-ghost" href="<?php echo esc_url(ps_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo ps_card('Trận đấu hôm nay', ps_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(PS::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && ps_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(ps_state($m), array('live', 'ht'), true) ? 0 : (ps_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo ps_design('home_slider') ? ps_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="ps-slab" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="ps-slab-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(ps_date_label($ctx['date'])); ?></small></h2>
                    <nav class="ps-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(ps_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(ps_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo ps_filters($count); ?>
                <div class="ps-slab-inner ps-bunches"><?php echo ps_match_groups(ps_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="ps-records">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo ps_card('Tin bóng đá mới', ob_get_clean(), ps_url('news'));
        endif;
        echo ps_intro('home');
        ?>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
