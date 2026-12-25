<?php
defined('ABSPATH') || exit;

$today = s185_es_day(s185_day());
$n = s185_event_counts($today['items']);
$soon = s185_es_next(14, 8);
$past = s185_es_past(600);
$live = s185_event_pick($today['items'], 'live');
$pool = $live ?: ($soon['items'] ?: $past['items']);
usort($pool, fn ($a, $b) => array($b['hot'], $a['ts']) <=> array($a['hot'], $b['ts']));
$main = $pool[0] ?? null;
$done = array_slice($past['items'], 0, 5);
$flow = array_slice(array_values(array_filter($soon['items'], fn ($e) => $main === null || $e['id'] !== $main['id'])), 0, 10);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s185-clash s185-onlive-zone" id="s185-clash" data-live>
    <svg class="s185-clash-ground" viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true"><path class="s185-clash-green" d="M0 0H960C900 140 800 190 720 300S560 480 480 600H0z"/><path class="s185-clash-red" d="M1440 0H960C900 140 800 190 720 300S560 480 480 600H1440z"/><path class="s185-clash-river" d="M960 -10C900 140 800 190 720 300S560 480 480 610"/><path class="s185-clash-foam" d="M930 -10C870 130 770 180 690 290S530 470 450 610M990 -10C930 150 830 200 750 310S590 490 510 610"/></svg>
    <h1>Dota 2 <?php echo $n['all'] ? 'hôm nay: ' . $n['all'] . ' trận' : 'hôm nay không có trận'; ?><small><?php echo $n['live'] . ' đang đấu, ' . $n['ns'] . ' sắp đấu, ' . $n['ft'] . ' đã xong'; ?></small></h1>
    <?php if ($main) : ?>
        <?php echo s185_event_open($main, 's185-faceoff-big'); ?>
        <span class="s185-faceoff-one"><?php echo esc_html(trim($main['home']['name'])); ?></span>
        <span class="s185-faceoff-mid"><strong><?php echo esc_html($main['state'] === 'ns' ? s185_time('H:i', $main['ts']) : s185_event_score($main)); ?></strong><small><?php echo esc_html($main['state'] === 'live' ? 'đang đấu' : s185_day_label(s185_time('Y-m-d', $main['ts']))); ?></small></span>
        <span class="s185-faceoff-two"><?php echo esc_html(trim($main['away']['name'])); ?></span>
        <?php echo s185_event_close($main); ?>
        <p class="s185-clash-cup"><?php echo esc_html(implode(', ', array_filter(array($main['league']['name'], s185_words_vi($main['round'] !== '' ? $main['round'] : $main['stage']), $main['format'])))); ?></p>
    <?php else : ?>
        <?php echo s185_none($today, 'Nguồn chưa xếp trận Dota 2 nào quanh hôm nay.'); ?>
    <?php endif; ?>
</section>
<section class="s185-course">
    <header class="s185-course-head"><h2>Xuôi dòng: trận sắp vào</h2><a href="<?php echo esc_url(s185_url('es-day')); ?>">Đủ lịch hôm nay</a></header>
    <div class="s185-river-run"><?php echo $flow ? implode('', array_map('s185_ui_event', $flow)) : s185_gap('Dòng đang lặng', 'Nguồn chưa công bố trận nào trong tám ngày tới.'); ?></div>
    <?php if ($done) : ?>
        <header class="s185-course-head"><h2>Đã trôi qua</h2><a href="<?php echo esc_url(s185_url('es-results')); ?>">Kết quả 45 ngày</a></header>
        <div class="s185-river-run"><?php echo implode('', array_map('s185_ui_event', $done)); ?></div>
    <?php endif; ?>
</section>
<section class="s185-weigh">
    <header><h2>Thắng một bên, thua một bên</h2><p>Mười hai đội thắng nhiều loạt nhất trong <?php echo (int) ($past['days'] ?? 0); ?> ngày. <a href="<?php echo esc_url(s185_url('es-teams')); ?>">Xem hiệu số ván</a></p></header>
    <?php echo s185_scales(s185_es_rank($past['items'], 12)); ?>
</section>
<section class="s185-fork">
    <div class="s185-fork-green">
        <h2>Giải đang đánh và sắp mở</h2>
        <?php echo s185_cups(s185_es_leagues(), 7) ?: '<p>Chưa có giải nào còn trận phía trước.</p>'; ?>
        <a href="<?php echo esc_url(s185_url('es-leagues')); ?>">Mọi giải Dota 2</a>
    </div>
    <?php if ($reads = s185_posts(6)) : ?>
        <div class="s185-fork-red">
            <h2>Cơ chế cần biết khi xem</h2>
            <?php echo s185_post_grid($reads, 's185-shores-one'); ?>
            <a href="<?php echo esc_url($read); ?>">Mở tất cả bài viết</a>
        </div>
    <?php endif; ?>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s185-prose s185-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
