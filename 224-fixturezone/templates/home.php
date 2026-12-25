<?php
defined('ABSPATH') || exit;

$list = s220_pool(0, 6, array('match' => '.'));
$end = s220_day_ts(s220_day()) + 30 * HOUR_IN_SECONDS;
$near = array_values(array_filter($list['items'], fn ($e) => $e['ts'] < $end));
$sets = $all = $tabs = array();
foreach (array_keys(S220_LANES) as $state) {
    $sets[$state] = s220_event_pick($near, $state);
    $all[$state] = count($sets[$state]);
    usort($sets[$state], 's220_rank_events');
    $sets[$state] = array_slice($sets[$state], 0, 8);
    usort($sets[$state], fn ($a, $b) => $state === 'ft' ? $b['ts'] <=> $a['ts'] : $a['ts'] <=> $b['ts']);
    foreach ($sets[$state] as $e) {
        $tabs[$e['league']['id']] = array($e['league']['name'], ($tabs[$e['league']['id']][1] ?? 0) + 1);
    }
}
uasort($tabs, fn ($a, $b) => $b[1] <=> $a[1]);
$load = s220_load_table($list['items']);
?>
<div class="s220-holder">
    <div class="s220-scoreboard-head">
        <h1>Fixtures bóng đá</h1>
        <p>Bảng điều phối từ bây giờ tới 6 giờ sáng mai. Thẻ tự chuyển làn khi trận bắt đầu và kết thúc.</p>
    </div>
    <div class="s220-selections" role="group" aria-label="Lọc theo giải">
        <button type="button" data-pick="" aria-pressed="true">Tất cả</button>
        <?php foreach (array_slice($tabs, 0, 9, true) as $id => [$name, $n]) : ?>
            <button type="button" data-pick="<?php echo esc_attr((string) $id); ?>" aria-pressed="false"><?php echo esc_html($name); ?> <b><?php echo $n; ?></b></button>
        <?php endforeach; ?>
    </div>
    <?php echo s220_live('lanes', '<div class="s220-lanes">' . s220_lanes($sets, $all) . '</div>' . s220_stamp($list), true, s220_day()); ?>
    <?php if ($load !== '') : ?>
        <section class="s220-volume">
            <h2>Khối lượng bảy ngày</h2>
            <p>Số trận của từng giải theo ngày. Bấm vào ngày để mở danh sách thẻ.</p>
            <?php echo $load; ?>
        </section>
    <?php endif; ?>
</div>
<?php echo s220_posts_zone('Ghi chú ca trực', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s220-prose s220-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
