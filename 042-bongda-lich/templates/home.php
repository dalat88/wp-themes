<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$feed = $ctx['data'];
$today = bdli_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdli_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdli_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDLI_TZ));
$rank = function ($m) {
    $state = bdli_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdli_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
?>

<div class="bdli-shellbox bdli-desk">
<?php if (bdli_design('home_banner')) : ?>
<section class="bdli-week"><h2>Lịch thi đấu tuần này <small><?php echo esc_html($day->format('m / Y')); ?></small></h2>
<nav aria-label="Chọn ngày thi đấu"><?php for ($i=-2; $i<=4; $i++) :
$d=$day->modify($i.' days'); ?>
<a <?php if (!$i) echo 'aria-current="date"'; ?> href="<?php echo esc_url($i ? bdli_url($i<0?'results':'fixtures',$d->format('Y-m-d')) : '#main'); ?>"><span><?php echo esc_html($i ? bdli_weekday($d) : 'Nay'); ?></span><b><?php echo esc_html($d->format('d')); ?></b></a>
<?php endfor; ?></nav></section>
<?php endif; ?>
<div class="bdli-boardgrid">
<div class="bdli-stackbox">
<section class="bdli-agenda"><h2>Giờ bóng lăn</h2>
<?php $soon=array_filter($picks,fn($m)=>bdli_state($m)==='ns');
if (!$soon) echo '<p>Chưa có trận sắp đá trong ngày.</p>';
foreach (array_slice($soon,0,6) as $m) : ?>
<a href="<?php echo esc_url(bdli_match_url($m)); ?>"><time><?php echo esc_html(bdli_time($m['ts'])); ?></time><span><?php echo esc_html($m['home']['name']); ?><br><?php echo esc_html($m['away']['name']); ?></span></a>
<?php endforeach; ?><a href="<?php echo esc_url(bdli_url('fixtures')); ?>">Lịch đầy đủ →</a></section>

<nav class="bdli-catalog" aria-label="Các giải nổi bật">
<h2>Giải nổi bật</h2>
<?php foreach ($featured as $l) : ?>
<a href="<?php echo esc_url(bdli_league_url($l)); ?>"><?php echo bdli_img('leagues', $l['id'], '', 22); ?><span><?php echo esc_html($l['name']); ?></span><i>›</i></a>
<?php endforeach; ?>
</nav>

</div>
<div class="bdli-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdli_card('Trận đấu hôm nay', bdli_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdli-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdli-sheet-masthead">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdli_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdli-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdli_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdli_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdli_filters($count); ?>
                <div class="bdli-sheet-content bdli-bunches"><?php echo bdli_match_groups(bdli_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
</div>
<?php if (bdli_design('home_slider') && $picks) echo bdli_spotlight(array_slice($picks, 0, 8), $feed['leagues'], $today); ?>

<div class="bdli-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdli-pieces">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdli_card('Tin bóng đá mới', ob_get_clean(), bdli_url('news'));
        endif;
        ?>
<?php echo bdli_intro('home'); ?>
</div>
<?php get_footer();
