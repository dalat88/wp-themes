<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$feed = $ctx['data'];
$today = kf_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : kf_count_states($feed['matches']);
?>
<?php if (kf_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(KF_TZ)); ?>
<section class="kf-marquee" aria-label="Tổng quan hôm nay">
    <div class="kf-marquee-dayone"><small><?php echo esc_html(explode(',', kf_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="kf-marquee-writing">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(kf_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="kf-marquee-digits">
        <li class="kf-be-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="kf-marquee-cta">
        <a class="kf-press kf-be-live" href="<?php echo esc_url(kf_url('stream')); ?>"><i class="kf-bullet"></i>Xem trực tiếp</a>
        <a class="kf-press kf-be-ghost" href="<?php echo esc_url(kf_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo kf_card('Trận đấu hôm nay', kf_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(KF::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && kf_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(kf_state($m), array('live', 'ht'), true) ? 0 : (kf_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo kf_design('home_slider') ? kf_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="kf-container" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="kf-container-masthead">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(kf_date_label($ctx['date'])); ?></small></h2>
                    <nav class="kf-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(kf_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(kf_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo kf_filters($count); ?>
                <div class="kf-container-bulk kf-banks"><?php echo kf_match_groups(kf_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="kf-writings">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo kf_card('Tin bóng đá mới', ob_get_clean(), kf_url('news'));
        endif;
        echo kf_intro('home');
        ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
