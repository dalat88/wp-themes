<?php
defined('ABSPATH') || exit;
$ctx = bdtn_ctx();
$feed = $ctx['data'];
$today = bdtn_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdtn_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdtn_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDTN_TZ));
?>

<div class="bdtn-casing bdtn-desk">
<?php if ($stories = get_posts(array('numberposts'=>5,'post_status'=>'publish'))) : ?>
<section class="bdtn-press"><h2>Nhịp sân cỏ <small><?php echo esc_html($day->format('d.m.Y')); ?></small></h2>
<div><?php foreach($stories as $i=>$story) : ?>
<a href="<?php echo esc_url(get_permalink($story)); ?>"><small><?php echo esc_html(get_the_date('d/m/Y',$story)); ?></small><h3><?php echo esc_html(get_the_title($story)); ?></h3>
<?php if (!$i) : ?><p><?php echo esc_html(wp_trim_words(get_the_excerpt($story),28)); ?></p><strong>Đọc bài →</strong><?php endif; ?></a><?php endforeach; ?></div>
<a href="<?php echo esc_url(bdtn_url('news')); ?>">Tất cả tin bóng đá →</a></section>
<?php endif; ?>

<div class="bdtn-boardgrid">
<div class="bdtn-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdtn_card('Trận đấu hôm nay', bdtn_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdtn-frame" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdtn-frame-frontline">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdtn_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdtn-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdtn_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdtn_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdtn_filters($count); ?>
                <div class="bdtn-frame-core bdtn-batches"><?php echo bdtn_match_groups(bdtn_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
<div class="bdtn-stackbox">
<nav class="bdtn-catalog" aria-label="Các giải nổi bật">
<h2>Giải nổi bật</h2>
<?php foreach ($featured as $l) : ?>
<a href="<?php echo esc_url(bdtn_league_url($l)); ?>"><?php echo bdtn_img('leagues', $l['id'], '', 22); ?><span><?php echo esc_html($l['name']); ?></span><i>›</i></a>
<?php endforeach; ?>
</nav>

<div class="bdtn-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
</div>
<?php echo bdtn_intro('home'); ?>
</div>
<?php get_footer();
