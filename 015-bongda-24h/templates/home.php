<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$feed = $ctx['data'];
$today = bdhh_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdhh_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$groups = $games ? bdhh_group_by_league($games, $feed['leagues']) : array();
$featured = bdhh_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDHH_TZ));
?>

<div class="bdhh-shellbox bdhh-desk">
<?php if (bdhh_design('home_banner')) : ?>
<?php $bins=array_fill(0,24,0);foreach($games as $m) $bins[(int)bdhh_time($m['ts'],'G')]++; ?>
<section class="bdhh-hours"><div><small>Giờ Việt Nam · <?php echo esc_html($day->format('d/m')); ?></small><h2>Nhịp bóng đá 24 giờ</h2><a href="<?php echo esc_url(bdhh_url('fixtures')); ?>"><?php echo count($games); ?> trận trong ngày →</a></div>
<figure><figcaption>Số trận bắt đầu mỗi giờ</figcaption>
<div><?php foreach($bins as $hour=>$total) : ?><span title="<?php echo (int)$hour; ?>h · <?php echo (int)$total; ?> trận"><b><?php echo $total ?: ''; ?></b><i style="height:<?php echo 3+(int)(52*$total/max(1,max($bins))); ?>px"></i><small><?php echo $hour%3===0 ? sprintf('%02d',$hour) : ''; ?></small></span><?php endforeach; ?></div></figure></section>
<?php endif; ?>
<div class="bdhh-boardgrid">
<div class="bdhh-stackbox">
<nav class="bdhh-catalog" aria-label="Các giải nổi bật">
<h2>Giải nổi bật</h2>
<?php foreach ($featured as $l) : ?>
<a href="<?php echo esc_url(bdhh_league_url($l)); ?>"><?php echo bdhh_img('leagues', $l['id'], '', 22); ?><span><?php echo esc_html($l['name']); ?></span><i>›</i></a>
<?php endforeach; ?>
</nav>

</div>
<div class="bdhh-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdhh_card('Trận đấu hôm nay', bdhh_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdhh-block" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdhh-block-upperbar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdhh_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdhh-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdhh_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdhh_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdhh_filters($count); ?>
                <div class="bdhh-block-inner bdhh-batches"><?php echo bdhh_match_groups($groups, array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
<div class="bdhh-stackbox">
<div class="bdhh-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdhh-articles">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdhh_card('Tin bóng đá mới', ob_get_clean(), bdhh_url('news'));
        endif;
        ?>
<?php echo bdhh_intro('home'); ?>
</div>
<?php get_footer();
