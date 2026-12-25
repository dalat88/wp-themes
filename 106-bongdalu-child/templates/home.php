<?php
defined('ABSPATH') || exit;
$ctx = bdl_ctx();
$feed = $ctx['data'];
$today = bdl_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdl_count_states($feed['matches']);
?>
<?php if (bdl_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(BDL_TZ)); ?>
<section class="bdl-today" aria-label="Tổng quan hôm nay">
    <div class="bdl-today-thisday"><small><?php echo esc_html(explode(',', bdl_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="bdl-today-words">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(bdl_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="bdl-today-counts">
        <li class="bdl-has-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="bdl-today-cta">
        <a class="bdl-control bdl-has-live" href="<?php echo esc_url(bdl_url('stream')); ?>"><i class="bdl-point"></i>Xem trực tiếp</a>
        <a class="bdl-control bdl-has-ghost" href="<?php echo esc_url(bdl_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdl_card('Trận đấu hôm nay', bdl_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(BDL::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && bdl_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(bdl_state($m), array('live', 'ht'), true) ? 0 : (bdl_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo bdl_design('home_slider') ? bdl_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="bdl-shelf" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdl-shelf-heading">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdl_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdl-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdl_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdl_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdl_filters($count); ?>
                <div class="bdl-shelf-inner bdl-bundles"><?php echo bdl_match_groups(bdl_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdl-articles">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdl_card('Tin bóng đá mới', ob_get_clean(), bdl_url('news'));
        endif;
        echo bdl_intro('home');
        ?>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
