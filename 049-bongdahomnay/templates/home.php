<?php
defined('ABSPATH') || exit;

$day = s209_fb_day(s209_day());
$n = s209_event_counts($day['items']);
$parts = array('sang' => array(), 'chieu' => array(), 'toi' => array());
foreach ($day['items'] as $e) {
    $hour = (int) s209_time('G', $e['ts']);
    $parts[$hour < 12 ? 'sang' : ($hour < 18 ? 'chieu' : 'toi')][] = $e;
}
$notes = s209_event_pick($day['items'], 'ns');
$top = array_flip(S209_SITE['top_leagues']);
usort($notes, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
$notes = array_slice($notes, 0, 4);
usort($notes, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$table = s209_fb_table(S209_SITE['top_leagues'][0]);
$prices = s209_od_next(3, 3);
$stories = s209_stories_fresh(3);
?>
<section class="s209-todo">
    <header class="s209-todo-head">
        <h1>Bóng đá hôm nay</h1>
        <p><?php echo $n['all'] ? esc_html('Cả ngày có ' . $n['all'] . ' trận: ' . $n['ft'] . ' đã gạch, ' . $n['live'] . ' đang đá, ' . $n['ns'] . ' còn chờ' . ($n['all'] > $n['ft'] + $n['live'] + $n['ns'] ? ', ' . ($n['all'] - $n['ft'] - $n['live'] - $n['ns']) . ' hoãn hoặc chưa chốt tỷ số' : '') . '.') : 'Sổ hôm nay chưa chép được trận nào.'; ?></p>
        <label class="s209-todo-hide"><input type="checkbox"> Giấu trận đã xong</label>
    </header>
    <?php echo s209_live('viec-hom-nay', $n['all'] ? '<div class="s209-parts-row">' . s209_part('Sáng', 'Từ nửa đêm tới trưa', $parts['sang'], 11) . s209_part('Chiều', 'Từ 12 giờ tới 18 giờ', $parts['chieu'], 11) . s209_part('Tối', 'Từ 18 giờ tới hết ngày', $parts['toi'], 11) . '</div>' : s209_none($day, 'Nguồn chưa xếp trận nào cho hôm nay.')); ?>
</section>
<div class="s209-holder s209-rest">
    <?php echo $notes ? s209_section('Nhớ xem', '<div class="s209-notes">' . implode('', array_map('s209_note', $notes)) . '</div>', s209_url('tonight'), 'Trận đêm nay') : ''; ?>
    <?php echo $stories['items'] ? s209_section('Ghi nhanh', '<div class="s209-stories">' . implode('', array_map('s209_story', $stories['items'])) . '</div>', s209_url('stories'), 'Tin khác') : ''; ?>
    <div class="s209-two">
        <div><?php echo s209_section('Giá chép lại', $prices['items'] ? '<div class="s209-quote-list">' . implode('', array_map(fn ($e) => s209_od_row($e, array('mw', 'ou')), $prices['items'])) . '</div>' . s209_od_note() : s209_state($prices, 'Nguồn chưa có giá cho trận nào.'), s209_url('tips'), 'Soi kèo'); ?></div>
        <div><?php echo s209_section($table['league']['name'], $table['items'] ? s209_rank_table($table['items'][0], 0, 8, false) : s209_state($table, 'Giải chưa có bảng điểm.'), s209_url('standings'), 'Giải khác'); ?></div>
    </div>
    <?php echo s209_posts_zone('Bài ghi thêm', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s209-prose s209-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
