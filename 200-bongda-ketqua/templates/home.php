<?php
defined('ABSPATH') || exit;
$ctx = bdkq_ctx();
$feed = $ctx['data'];
$today = bdkq_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdkq_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdkq_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDKQ_TZ));
$rank = function ($m) {
    $state = bdkq_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdkq_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
$mini = function ($m) {
    $score = bdkq_score($m);
    $label = $score ? $score[0] . ' – ' . $score[1] : bdkq_time($m['ts']);
    return '<a data-mid="' . (int)$m['id'] . '" data-state="' . esc_attr(bdkq_state($m)) . '" data-ts="' . (int)$m['ts'] . '" class="bdkq-pairing" href="' . esc_url(bdkq_match_url($m)) . '"><span>' . esc_html($m['home']['name']) . '</span><b data-score>' . esc_html($label) . '</b><span>' . esc_html($m['away']['name']) . '</span></a>';
};
?>

<div class="bdkq-casing bdkq-desk">
<?php if (bdkq_design('home_banner')) : ?>
<section class="bdkq-finish"><div><small><?php echo esc_html($day->format('d.m.Y')); ?></small><h2>Kết quả hôm nay</h2><a href="<?php echo esc_url(bdkq_url('results')); ?>">Tra kết quả hôm qua →</a></div>
<div><?php $ended=array_filter($picks,fn($m)=>bdkq_state($m)==='done');
if (!$ended) echo '<p>Chưa có kết quả chung cuộc.</p>';
foreach(array_slice($ended,0,4) as $m) echo $mini($m); ?></div></section>
<?php endif; ?>
<nav class="bdkq-fast" aria-label="Kết quả theo giải"><?php foreach ($featured as $l) : ?><a href="<?php echo esc_url(bdkq_league_url($l,'ket-qua')); ?>"><?php echo esc_html($l['name']); ?></a><?php endforeach; ?></nav>

        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdkq_card('Trận đấu hôm nay', bdkq_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdkq-shelf" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdkq-shelf-titlebar">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdkq_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdkq-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdkq_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdkq_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdkq_filters($count); ?>
                <div class="bdkq-shelf-bulk bdkq-sets"><?php echo bdkq_match_groups(bdkq_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


<div class="bdkq-boardgrid">
<div class="bdkq-stackbox">
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdkq-pieces">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdkq_card('Tin bóng đá mới', ob_get_clean(), bdkq_url('news'));
        endif;
        ?>
</div>
<div class="bdkq-stackbox">
<div class="bdkq-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
</div>
</div>
<?php echo bdkq_intro('home'); ?>
</div>
<?php get_footer();
