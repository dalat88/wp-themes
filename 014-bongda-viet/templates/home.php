<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$feed = $ctx['data'];
$today = bdvn_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdvn_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$groups = $games ? bdvn_group_by_league($games, $feed['leagues']) : array();
$featured = bdvn_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDVN_TZ));
?>

<div class="bdvn-shellbox bdvn-desk">
<?php if (bdvn_design('home_banner')) : ?>
<section class="bdvn-viet"><div><small>V.LEAGUE 1</small><h2>Bóng đá Việt Nam</h2>
<nav><?php foreach(array('lich-thi-dau'=>'Lịch đấu','ket-qua'=>'Kết quả','bang-xep-hang'=>'Bảng điểm') as $tab=>$label) : ?><a href="<?php echo esc_url(bdvn_league_url($featured[340],$tab)); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav></div>
<div class="bdvn-star" aria-hidden="true">★</div>
</section>
<?php echo bdvn_viet_rounds(); ?>
<?php endif; ?>
<div class="bdvn-boardgrid">
<div class="bdvn-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdvn_card('Trận đấu hôm nay', bdvn_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdvn-slab" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdvn-slab-capline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdvn_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdvn-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdvn_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdvn_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdvn_filters($count); ?>
                <div class="bdvn-slab-content bdvn-bunches"><?php echo bdvn_match_groups($groups, array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdvn-writeups">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdvn_card('Tin bóng đá mới', ob_get_clean(), bdvn_url('news'));
        endif;
        ?>
</div>
<div class="bdvn-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
<?php echo bdvn_intro('home'); ?>
</div>
<?php get_footer();
