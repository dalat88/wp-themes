<?php
defined('ABSPATH') || exit;

$centre = s206_centre(2);
$more = array_column(array_map(fn ($m) => array('id' => $m['event']['id'], 'm' => $m), $centre['items']), 'm', 'id');
$live = $centre['all'];
$top = array_flip(S206_SITE['top_leagues']);
usort($live, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
$hot = s206_fb_hot(60);
$wait = s206_event_pick($hot['items'], 'ns');
usort($wait, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, $a['ts']) <=> array($top[$b['league']['id']] ?? 99, $b['ts']));
$desk = array_slice($live, 0, 8);
$desk = array_values(array_merge($desk, array_slice($wait, 0, 8 - count($desk))));
$day = s206_fb_day(s206_day());
$done = s206_event_pick($day['items'], 'ft');
$prices = s206_od_next(4, 4);
$table = s206_fb_table(S206_SITE['top_leagues'][0]);
$clips = s206_videos('live', 4);
ob_start();
?>
<section class="s206-mixer">
    <header class="s206-mixer-head">
        <h1>Livescore trực tiếp</h1>
        <p><?php echo $live ? '<b>' . count($live) . ' trận</b> đang có tín hiệu. Cột đo chạy từ 0 tới 90 phút, bấm một kênh để xem diễn biến.' : 'Chưa có trận nào đang đá. Các kênh dưới đây là trận sắp tới giờ.'; ?></p>
    </header>
    <?php if ($desk) : ?>
        <div class="s206-strips" role="group" aria-label="Chọn kênh">
            <?php
            foreach ($desk as $i => $e) {
                echo s206_strip($e, $i + 1);
            }
            ?>
        </div>
        <div class="s206-display">
            <?php
            foreach ($desk as $i => $e) {
                echo s206_face($e, $i + 1, $more);
            }
            ?>
        </div>
    <?php else : ?>
        <?php echo s206_none($hot, 'Nguồn chưa có trận nào đang đá hoặc sắp đá.'); ?>
    <?php endif; ?>
</section>
<?php
echo s206_live('ban-tron', (string) ob_get_clean());
?>
<div class="s206-outer s206-bus">
    <?php
    echo count($live) > 8 ? s206_live('them', s206_section('Các kênh còn lại', '<div class="s206-family-list">' . implode('', array_map('s206_ui_event', array_slice($live, 8, 24))) . '</div>', s206_url('live'), 'Mọi trận')) : '';
    echo s206_section('Đã tắt tiếng còi', $done ? s206_groups($done, 8) : s206_none($day, 'Hôm nay chưa có trận nào kết thúc.'), s206_url('results'), $done ? count($done) . ' kết quả' : 'Kết quả');
    ?>
    <div class="s206-two">
        <div><?php echo s206_section('Giá trước trận', $prices['items'] ? '<div class="s206-pricebox-list">' . implode('', array_map(fn ($e) => s206_od_row($e, array('mw', 'ou')), $prices['items'])) . '</div>' . s206_od_note() : s206_state($prices, 'Nguồn chưa có giá cho trận nào.'), s206_url('odds-live'), 'Giá trong trận'); ?></div>
        <div><?php echo s206_section($table['league']['name'], $table['items'] ? s206_rank_table($table['items'][0], 0, 9, false) : s206_state($table, 'Giải chưa có bảng điểm.')); ?></div>
    </div>
    <?php
    echo $clips['items'] ? s206_section('Băng ghi từ kênh chính chủ', s206_video_grid($clips)) : '';
    echo s206_posts_zone('Bài mới', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s206-prose s206-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
