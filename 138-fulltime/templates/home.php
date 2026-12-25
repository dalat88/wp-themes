<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$feed = $ctx['data'];
$today = ft_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : ft_count_states($feed['matches']);
?>
<?php if (ft_design('home_banner')) :
    $day = new DateTimeImmutable('now', new DateTimeZone(FT_TZ)); ?>
<section class="ft-today" aria-label="Tổng quan hôm nay">
    <div class="ft-today-date"><small><?php echo esc_html(explode(',', ft_date_label($today))[0]); ?></small><b><?php echo esc_html($day->format('d')); ?></b><span>Tháng <?php echo esc_html($day->format('n')); ?></span></div>
    <div class="ft-today-phrase">
        <h2>Tỷ số bóng đá trực tuyến</h2>
        <p><?php echo esc_html(ft_seo_text('home', 'short')); ?></p>
    </div>
    <ul class="ft-today-digits">
        <li class="ft-may-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
        <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        <li><b><?php echo is_wp_error($feed) ? 0 : count($feed['leagues']); ?></b><span>Giải đấu</span></li>
    </ul>
    <div class="ft-today-cta">
        <a class="ft-press ft-may-live" href="<?php echo esc_url(ft_url('stream')); ?>"><i class="ft-speck"></i>Xem trực tiếp</a>
        <a class="ft-press ft-may-ghost" href="<?php echo esc_url(ft_url('fixtures')); ?>">Lịch thi đấu</a>
    </div>
</section>
<?php endif; ?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo ft_card('Trận đấu hôm nay', ft_empty($feed->get_error_message())); ?>
        <?php else :
            $pin = array_flip(array_keys(FT::FEATURED));
            $spot = array_filter($feed['matches'], fn ($m) => $m['hot'] && $m['detail'] && ft_state($m) !== 'unk');
            usort($spot, function ($a, $b) use ($pin) {
                $rank = fn ($m) => array($pin[$m['league']] ?? 99, in_array(ft_state($m), array('live', 'ht'), true) ? 0 : (ft_state($m) === 'ns' ? 1 : 2), $m['ts']);
                return $rank($a) <=> $rank($b);
            });
            echo ft_design('home_slider') ? ft_spotlight(array_slice($spot, 0, 9), $feed['leagues'], $today) : '';
            ?>
            <section class="ft-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="ft-sheet-masthead">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(ft_date_label($ctx['date'])); ?></small></h2>
                    <nav class="ft-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(ft_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(ft_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo ft_filters($count); ?>
                <div class="ft-sheet-content ft-groupset"><?php echo ft_match_groups(ft_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="ft-articles">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo ft_card('Tin bóng đá mới', ob_get_clean(), ft_url('news'));
        endif;
        echo ft_intro('home');
        ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
