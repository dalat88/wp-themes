<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$feed = $ctx['data'];
$today = bdhn_today('Ymd');
get_header();

$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : bdhn_count_states($feed['matches']);
$games = is_wp_error($feed) ? array() : $feed['matches'];
$featured = bdhn_featured();
$day = new DateTimeImmutable('today', new DateTimeZone(BDHN_TZ));
$rank = function ($m) {
    $state = bdhn_state($m);
    return array(in_array($state, array('live','ht'), true) ? 0 : ($state === 'ns' ? 1 : 2), $m['hot'] ? 0 : 1, $state === 'done' ? -$m['ts'] : $m['ts']);
};
$picks = array_filter($games, fn ($m) => $m['detail'] && bdhn_state($m) !== 'unk');
usort($picks, fn ($a, $b) => $rank($a) <=> $rank($b));
$mini = function ($m) {
    $score = bdhn_score($m);
    $label = $score ? $score[0] . ' – ' . $score[1] : bdhn_time($m['ts']);
    return '<a data-mid="' . (int)$m['id'] . '" data-state="' . esc_attr(bdhn_state($m)) . '" data-ts="' . (int)$m['ts'] . '" class="bdhn-pairing" href="' . esc_url(bdhn_match_url($m)) . '"><span>' . esc_html($m['home']['name']) . '</span><b data-score>' . esc_html($label) . '</b><span>' . esc_html($m['away']['name']) . '</span></a>';
};
?>

<div class="bdhn-shellbox bdhn-desk">
<?php if (bdhn_design('home_banner')) : ?>
<section class="bdhn-tickets"><?php foreach([-1=>'Kết quả hôm qua',0=>'Trận hôm nay',1=>'Lịch ngày mai'] as $offset=>$label) : ?>
<a href="<?php echo esc_url($offset ? bdhn_url($offset<0?'results':'fixtures',bdhn_today('Y-m-d',$offset)) : '#main'); ?>"><b><?php echo esc_html(bdhn_today('d',$offset)); ?></b><span><?php echo esc_html($label); ?><small>Tháng <?php echo esc_html(bdhn_today('m / Y',$offset)); ?></small></span><i>↗</i></a>
<?php endforeach; ?></section>
<div class="bdhn-fixtickets" data-live-date="<?php echo esc_attr($today); ?>"><?php foreach(array_slice($picks,0,3) as $m) echo $mini($m); ?></div>
<?php endif; ?>
<div class="bdhn-boardgrid">
<div class="bdhn-stackbox">
        <?php if (is_wp_error($feed)) : ?>
            <?php echo bdhn_card('Trận đấu hôm nay', bdhn_empty($feed->get_error_message())); ?>
        <?php else :
            ?>
            <section id="today-games" class="bdhn-sheet" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="bdhn-sheet-header">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(bdhn_date_label($ctx['date'])); ?></small></h2>
                    <nav class="bdhn-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(bdhn_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(bdhn_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo bdhn_filters($count); ?>
                <div class="bdhn-sheet-core bdhn-sets"><?php echo bdhn_match_groups(bdhn_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>


</div>
<div class="bdhn-stackbox">
<section class="bdhn-agenda"><h2>Giờ bóng lăn</h2>
<?php $soon=array_filter($picks,fn($m)=>bdhn_state($m)==='ns');
if (!$soon) echo '<p>Chưa có trận sắp đá trong ngày.</p>';
foreach (array_slice($soon,0,6) as $m) : ?>
<a href="<?php echo esc_url(bdhn_match_url($m)); ?>"><time><?php echo esc_html(bdhn_time($m['ts'])); ?></time><span><?php echo esc_html($m['home']['name']); ?><br><?php echo esc_html($m['away']['name']); ?></span></a>
<?php endforeach; ?><a href="<?php echo esc_url(bdhn_url('fixtures')); ?>">Lịch đầy đủ →</a></section>

<nav class="bdhn-catalog" aria-label="Các giải nổi bật">
<h2>Giải nổi bật</h2>
<?php foreach ($featured as $l) : ?>
<a href="<?php echo esc_url(bdhn_league_url($l)); ?>"><?php echo bdhn_img('leagues', $l['id'], '', 22); ?><span><?php echo esc_html($l['name']); ?></span><i>›</i></a>
<?php endforeach; ?>
</nav>

</div>
</div>
        <?php
        $news = new WP_Query(array('posts_per_page' => 6, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
        update_post_thumbnail_cache($news);
        if ($news->have_posts()) :
            ob_start();
            echo '<div class="bdhn-items">';
            while ($news->have_posts()) {
                $news->the_post();
                get_template_part('parts/post-card');
            }
            echo '</div>';
            wp_reset_postdata();
            echo bdhn_card('Tin bóng đá mới', ob_get_clean(), bdhn_url('news'));
        endif;
        ?>
<div class="bdhn-stackbox"><?php get_template_part('parts/football-sidebar', null, array('side'=>'all')); ?></div>
<?php echo bdhn_intro('home'); ?>
</div>
<?php get_footer();
