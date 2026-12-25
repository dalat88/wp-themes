<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$feed = $ctx['data'];
$today = gocu_today('Ymd');
$yesterday = gocu_today('Ymd', -1);
GOCU_API::prefetch(array('fixtures/' . $today . '.json', 'fixtures/' . $yesterday . '.json', 'odds/' . $today . '.json'));
$soon = $over = $leagues = array();
foreach (array($today, $yesterday) as $ymd) {
    $day = gocu_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($day)) {
        continue;
    }
    $leagues += $day['leagues'];
    foreach ($day['matches'] as $m) {
        $state = gocu_state($m);
        if ($state === 'ns' && $ymd === $today) {
            $soon[] = $m;
        } elseif ($state === 'done') {
            $over[] = $m;
        }
    }
}
usort($soon, fn ($a, $b) => $a['ts'] <=> $b['ts']);
usort($over, fn ($a, $b) => $b['ts'] <=> $a['ts']);
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', gocu_seo_text('live', 'short')); ?>
        <section class="gocu-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo gocu_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo gocu_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="gocu-medial"><a class="gocu-trigger" href="<?php echo esc_url(gocu_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="gocu-block-content gocu-clusters"><?php echo gocu_match_groups(gocu_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live')); ?></div>
            <?php endif; ?>
        </section>
        <?php foreach (array(array('Sắp đá', array_slice($soon, 0, 16), 'fixtures', 'Lịch thi đấu', 'live'), array('Vừa kết thúc', array_slice($over, 0, 16), 'results', 'Kết quả', 'results')) as [$title, $matches, $link, $more, $list]) :
            if (!$matches) {
                continue;
            } ?>
            <section class="gocu-block" data-live-date="<?php echo esc_attr($today); ?>">
                <header class="gocu-block-heading"><h2><?php echo esc_html($title); ?></h2><a href="<?php echo esc_url(gocu_url($link)); ?>"><?php echo esc_html($more); ?> <span aria-hidden="true">→</span></a></header>
                <div class="gocu-block-content gocu-clusters"><?php echo gocu_match_groups(gocu_group_by_league($matches, $leagues), array('view' => $list)); ?></div>
            </section>
        <?php endforeach; ?>
        <?php echo gocu_intro('live'); ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
