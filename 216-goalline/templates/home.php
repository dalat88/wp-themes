<?php
defined('ABSPATH') || exit;
$ctx = gl_ctx();
$feed = $ctx['data'];
$today = gl_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : gl_count_states($feed['matches']);
?>
<?php if (gl_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(GL_TZ)); ?>
<section class="gl-today" aria-label="Tổng quan hôm nay">
    <div class="gl-today-thisday"><small><?php echo esc_html(explode(',', gl_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="gl-today-phrase">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(gl_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="gl-today-digits">
        <li class="gl-can-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="gl-today-cta">
        <a class="gl-push gl-can-live" href="<?php echo esc_url(gl_url('stream')); ?>"><i class="gl-bullet"></i>Xem trực tiếp</a>
        <a class="gl-push gl-can-ghost" href="<?php echo esc_url(gl_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo gl_card('Trận đấu hôm nay', gl_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(GL::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && gl_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(gl_state($m), array('live', 'ht'), true) ? 0 : (gl_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo gl_design('home_slider') ? gl_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="gl-module" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="gl-module-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(gl_date_label($ctx['date'])); ?></small></h2>
                    <nav class="gl-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(gl_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(gl_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo gl_filters($count); ?>
                <div class="gl-module-bulk gl-clusters"><?php echo gl_match_groups(gl_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="gl-items">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo gl_card('Tin bóng đá mới', ob_get_clean(), gl_url('news'));
        endif;
        echo gl_intro('home');
        ?>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
