<?php
defined('ABSPATH') || exit;

$centre = s210_centre(2);
$day = s210_fb_day(s210_day());
$done = s210_event_pick($day['items'], 'ft');
$next = s210_event_pick($day['items'], 'ns');
$star = $done;
$top = array_flip(S210_SITE['top_leagues']);
$order = fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']);
usort($star, $order);
usort($next, $order);
$screens = $centre['items'];
foreach (array_slice($star, 0, 3 - count($screens)) as $e) {
    $m = s210_fb_match((int) $e['league']['id'], (int) $e['id']);
    if ($m['event']) {
        $m['event']['home']['win'] = $e['home']['win'];
        $m['event']['away']['win'] = $e['away']['win'];
        $screens[] = $m;
    }
}
usort($screens, fn ($a, $b) => (int) (bool) $b['stats'] <=> (int) (bool) $a['stats']);
$shown = array_map(fn ($m) => (string) $m['event']['id'], $screens);
$rest = array_values(array_filter(array_merge($centre['all'], $next), fn ($e) => !in_array((string) $e['id'], $shown, true)));
$table = s210_fb_table(S210_SITE['top_leagues'][0]);
$prices = s210_od_next(3, 3);
ob_start();
?>
<section class="s210-control">
    <div class="s210-control-main">
        <header class="s210-control-head">
            <h1>Thông tin trận đấu</h1>
            <p><?php echo $day['items'] ? esc_html(count($centre['all']) . ' trận đang đá, ' . count($done) . ' trận đã có đủ kết quả, ' . count($next) . ' trận chờ bóng lăn.') : 'Tỷ số, vạch thời gian và số liệu hai đội.'; ?></p>
        </header>
        <?php
        foreach ($screens as $i => $m) {
            echo s210_screen($m, $i === 0);
        }
        echo $screens ? '' : s210_none($day, 'Hôm nay chưa có trận nào có số liệu.');
        ?>
    </div>
    <aside class="s210-control-side">
        <?php if ($screens) : ?>
            <h2>Đổi màn hình</h2>
            <div class="s210-channel-tiles">
                <?php
                foreach ($screens as $i => $m) {
                    echo s210_feed_tile($m['event'], $i === 0);
                }
                ?>
            </div>
        <?php endif; ?>
        <?php if ($rest) : ?>
            <h2>Sắp lên hình</h2>
            <?php echo implode('', array_map('s210_feed_row', array_slice($rest, 0, 7))); ?>
        <?php endif; ?>
    </aside>
</section>
<?php
echo s210_live('phong-dieu-khien', (string) ob_get_clean());
?>
<div class="s210-outer s210-archive">
    <?php echo s210_section('Các trận đã xong', $done ? s210_groups($done, 8) : s210_none($day, 'Hôm nay chưa có trận nào kết thúc.'), s210_url('results'), $done ? count($done) . ' kết quả' : 'Kết quả'); ?>
    <div class="s210-two">
        <div><?php echo s210_section($table['league']['name'], $table['items'] ? s210_rank_table($table['items'][0], 0, 10, false) : s210_state($table, 'Giải chưa có bảng điểm.'), s210_url('standings'), 'Giải khác'); ?></div>
        <div><?php echo s210_section('Giá trước trận', $prices['items'] ? '<div class="s210-prices-list">' . implode('', array_map(fn ($e) => s210_od_row($e, array('mw')), $prices['items'])) . '</div>' . s210_od_note() : s210_state($prices, 'Nguồn chưa có giá cho trận nào.')); ?></div>
    </div>
    <?php echo s210_posts_zone('Ghi chép phòng máy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s210-prose s210-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
