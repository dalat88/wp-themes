<?php
defined('ABSPATH') || exit;

$today = s207_fb_day(s207_day());
$date = s207_day();
$done = s207_event_pick($today['items'], 'ft');
if (count(s207_lands($done)) < 6) {
    $date = s207_time('Y-m-d', time() - DAY_IN_SECONDS);
    $past = s207_fb_day($date);
    $done = s207_event_pick($past['items'], 'ft');
}
$lands = s207_lands($done);
$totals = s207_fb_totals($done);
$next = array_merge(s207_event_pick($today['items'], 'live'), s207_event_pick($today['items'], 'ns'));
usort($next, fn ($a, $b) => array($a['state'] !== 'live', $a['ts']) <=> array($b['state'] !== 'live', $b['ts']));
$table = s207_fb_table(S207_SITE['top_leagues'][0]);
$prices = s207_od_next(4, 4);
$clips = s207_clip_list('highlights?', 4);
ob_start();
?>
<section class="s207-album">
    <div class="s207-album-in">
        <header class="s207-album-head">
            <h1>Kết quả bóng đá quốc tế</h1>
            <p><?php echo $lands ? esc_html(s207_day_label($date) . ' có ' . $totals['done'] . ' trận đã xong ở ' . count($lands) . ' nước và khu vực, ' . $totals['goals'] . ' bàn thắng. Mỗi con tem là trận được chú ý nhất của nước đó.') : 'Chưa có kết quả nào để dán vào trang này.'; ?></p>
        </header>
        <?php if ($lands) : ?>
            <div class="s207-sheet"><?php echo implode('', array_map('s207_stamp_card', array_slice($lands, 0, 12))); ?></div>
        <?php else : ?>
            <?php echo s207_none($today, 'Nguồn chưa có trận nào kết thúc.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php
echo s207_live('trang-tem', (string) ob_get_clean());
?>
<div class="s207-casing s207-post">
    <?php
    echo $done ? s207_section('Thư theo từng giải', '<div class="s207-mailbag">' . s207_groups($done, 8) . '</div>', s207_view_link(s207_view_key('results'), $date), $done ? count($done) . ' kết quả' : 'Kết quả') : '';
    ?>
    <div class="s207-two">
        <div><?php echo s207_live('sap-gui', s207_section('Đang trên đường tới', $next ? '<div class="s207-mail-queue">' . implode('', array_map('s207_ui_event', array_slice($next, 0, 10))) . '</div>' : s207_none($today, 'Hôm nay không còn trận nào.'), s207_url('fixtures'), 'Cả lịch')); ?></div>
        <div><?php echo s207_section($table['league']['name'], $table['items'] ? s207_rank_table($table['items'][0], 0, 10, false) : s207_state($table, 'Giải chưa có bảng điểm.'), s207_url('standings'), 'Giải khác'); ?></div>
    </div>
    <?php
    echo s207_section('Giá trước giờ bóng lăn', $prices['items'] ? '<div class="s207-prices-list">' . implode('', array_map(fn ($e) => s207_od_row($e, array('mw', 'ou')), $prices['items'])) . '</div>' . s207_od_note() : s207_state($prices, 'Nguồn chưa có giá cho trận nào.'), s207_url('odds'), 'Các giải khác');
    echo $clips['items'] ? s207_section('Phim gửi kèm', s207_video_grid($clips)) : '';
    echo s207_posts_zone('Thư toà soạn', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s207-prose s207-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
