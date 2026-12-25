<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$feed = $ctx['data'];
$today = gom_today('Ymd');
$yesterday = gom_today('Ymd', -1);
GOM_API::prefetch(array('fixtures/' . $today . '.json', 'fixtures/' . $yesterday . '.json', 'odds/' . $today . '.json'));
$soon = $over = $leagues = array();
foreach (array($today, $yesterday) as $ymd) {
    $day = gom_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($day)) {
        continue;
    }
    $leagues += $day['leagues'];
    foreach ($day['matches'] as $m) {
        $state = gom_state($m);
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
<div class="gom-outer gom-matrix">
    <div class="gom-listfeed">
        <?php echo gom_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', gom_seo_text('live', 'short')); ?>
        <section class="gom-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo gom_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo gom_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="gom-centred"><a class="gom-press" href="<?php echo esc_url(gom_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="gom-module-middle gom-bunches"><?php echo gom_match_groups(gom_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live')); ?></div>
            <?php endif; ?>
        </section>
        <?php foreach (array(array('Sắp đá', array_slice($soon, 0, 16), 'fixtures', 'Lịch thi đấu', 'live'), array('Vừa kết thúc', array_slice($over, 0, 16), 'results', 'Kết quả', 'results')) as [$title, $matches, $link, $more, $list]) :
            if (!$matches) {
                continue;
            } ?>
            <section class="gom-module" data-live-date="<?php echo esc_attr($today); ?>">
                <header class="gom-module-caption"><h2><?php echo esc_html($title); ?></h2><a href="<?php echo esc_url(gom_url($link)); ?>"><?php echo esc_html($more); ?> <span aria-hidden="true">→</span></a></header>
                <div class="gom-module-middle gom-bunches"><?php echo gom_match_groups(gom_group_by_league($matches, $leagues), array('view' => $list)); ?></div>
            </section>
        <?php endforeach; ?>
        <?php echo gom_intro('live'); ?>
    </div>
    <aside class="gom-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
