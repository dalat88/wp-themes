<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$feed = $ctx['data'];
$today = bdso_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdso_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$groups = $games ? bdso_group_by_league($games, $feed['leagues']) : array();
$featured = bdso_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDSO_TZ));
?>

<div class="bdso-envelope bdso-desk">
<?php if (bdso_design('home_banner')) : ?>
<?php $finished=array_filter($games,fn($m)=>bdso_state($m)==='done');$goals=array_sum(array_map(fn($m)=>array_sum(bdso_score($m)??array()),$finished)); ?>
<section class="bdso-metrics"><h2>Dữ liệu trận đấu <small><?php echo esc_html($day->format('d/m')); ?></small></h2>
<?php foreach(['Giải có trận'=>count($groups),'Đã kết thúc'=>count($finished),'Bàn chung cuộc'=>$goals,'Bàn / trận đã đá'=>$finished?number_format_i18n($goals/count($finished),2):'—'] as $key=>$value) : ?><div><span><?php echo esc_html($key); ?></span><b><?php echo esc_html((string)$value); ?></b></div><?php endforeach; ?></section>
<?php endif; ?>
<div class="bdso-boardgrid">
<div class="bdso-stackbox">
<section class="bdso-compare"><h2>Số trận theo giải</h2>
<?php $ordered=array_values($groups);usort($ordered,fn($a,$b)=>count($b['matches'])<=>count($a['matches']));
foreach(array_slice($ordered,0,10) as $g) : ?>
<a href="<?php echo esc_url(bdso_league_url($g['league'])); ?>"><span><?php echo esc_html($g['league']['name']); ?></span><b><?php echo count($g['matches']); ?></b><meter max="<?php echo count($ordered[0]['matches']); ?>" value="<?php echo count($g['matches']); ?>"></meter></a>
<?php endforeach; ?></section>

</div>
<div class="bdso-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdso_card('Trận đấu hôm nay', bdso_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdso-section" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdso-section-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdso_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdso-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdso_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdso_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdso_filters($count); ?>
                <div class="bdso-section-content bdso-batches"><?php echo bdso_match_groups($groups, array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdso-newsitems">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdso_card('Tin bóng đá mới', ob_get_clean(), bdso_url('news'));
        endif;
        ?>
<div class="bdso-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
<?php echo bdso_intro('home'); ?>
</div>
<?php get_footer();
