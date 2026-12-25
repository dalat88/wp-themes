<?php
defined('ABSPATH') || exit;
$ctx = md_ctx();
$feed = $ctx['data'];
$today = md_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : md_count_states($feed['matches']);
?>
<?php if (md_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(MD_TZ)); ?>
<section class="md-today" aria-label="Tổng quan hôm nay">
    <div class="md-today-thisday"><small><?php echo esc_html(explode(',', md_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="md-today-prose">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(md_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="md-today-counts">
        <li class="md-at-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="md-today-cta">
        <a class="md-control md-at-live" href="<?php echo esc_url(md_url('stream')); ?>"><i class="md-spot"></i>Xem trực tiếp</a>
        <a class="md-control md-at-ghost" href="<?php echo esc_url(md_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo md_card('Trận đấu hôm nay', md_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(MD::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && md_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(md_state($m), array('live', 'ht'), true) ? 0 : (md_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo md_design('home_slider') ? md_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="md-frame" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="md-frame-masthead">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(md_date_label($ctx['date'])); ?></small></h2>
                    <nav class="md-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(md_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(md_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo md_filters($count); ?>
                <div class="md-frame-middle md-clusters"><?php echo md_match_groups(md_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="md-records">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo md_card('Tin bóng đá mới', ob_get_clean(), md_url('news'));
        endif;
        echo md_intro('home');
        ?>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
