<?php
defined('ABSPATH') || exit;

$centre = s208_centre(1);
$live = $centre['all'];
$day = s208_fb_day(s208_day());
$done = s208_event_pick($day['items'], 'ft');
$next = s208_event_pick($day['items'], 'ns');
$star = $done;
usort($star, fn ($a, $b) => $b['hot'] <=> $a['hot']);
usort($next, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$threads = array_slice(array_merge($live, $star), 0, 9);
$threads = array_merge($threads, array_slice($next, 0, 9 - count($threads)));
$open = $centre['items'][0] ?? null;
if (!$open && $star) {
    $open = s208_fb_match((int) $star[0]['league']['id'], (int) $star[0]['id']);
}
$table = s208_fb_table(S208_SITE['top_leagues'][0]);
$prices = s208_od_next(4, 4);
$clips = s208_videos('live', 4);
ob_start();
?>
<section class="s208-app">
    <div class="s208-inbox">
        <header class="s208-inbox-head">
            <h1>Tỷ số online</h1>
            <p><?php echo $day['items'] ? esc_html(count($live) . ' trận đang đá, ' . count($done) . ' trận đã xong hôm nay') : 'Nguồn lịch hôm nay chưa trả lời'; ?></p>
        </header>
        <?php echo $threads ? implode('', array_map('s208_thread', $threads)) : s208_none($day, 'Hôm nay chưa có trận nào.'); ?>
    </div>
    <div class="s208-chat">
        <?php echo $open && $open['event'] ? s208_chat($open) : s208_none($day, 'Chưa có trận nào để mở.'); ?>
    </div>
    <aside class="s208-later">
        <h2>Tin hẹn giờ</h2>
        <?php if ($next) : ?>
            <ul>
                <?php foreach (array_slice($next, 0, 7) as $e) : ?>
                    <li><?php echo s208_event_open($e, 's208-later-row'); ?><time><?php echo esc_html(s208_time('H:i', $e['ts'])); ?></time><span><?php echo esc_html($e['home']['name']); ?><br><?php echo esc_html($e['away']['name']); ?></span><?php echo s208_event_close($e); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="s208-clue">Hôm nay không còn trận nào chờ đá.</p>
        <?php endif; ?>
        <a class="s208-section-link" href="<?php echo esc_url(s208_url('fixtures')); ?>">Cả lịch bóng đá<?php echo s208_icon('go', 18); ?></a>
    </aside>
</section>
<?php
echo s208_live('hop-tin', (string) ob_get_clean());
?>
<div class="s208-casing s208-flow">
    <?php echo s208_section('Nhóm chat theo giải', $done ? '<div class="s208-rooms">' . s208_groups($done, 8) . '</div>' : s208_none($day, 'Hôm nay chưa có trận nào kết thúc.'), s208_url('results'), $done ? count($done) . ' kết quả' : 'Kết quả'); ?>
    <div class="s208-two">
        <div><?php echo s208_section('Kèo sắp tới', $prices['items'] ? '<div class="s208-ratesbox-list">' . implode('', array_map(fn ($e) => s208_od_row($e, array('mw', 'ou')), $prices['items'])) . '</div>' . s208_od_note() : s208_state($prices, 'Nguồn chưa có giá cho trận nào.'), s208_url('odds'), 'Bảng đầy đủ'); ?></div>
        <div><?php echo s208_section($table['league']['name'], $table['items'] ? s208_rank_table($table['items'][0], 0, 10, false) : s208_state($table, 'Giải chưa có bảng điểm.'), s208_url('standings'), 'Giải khác'); ?></div>
    </div>
    <?php
    echo $clips['items'] ? s208_section('Video được chuyển tiếp', s208_video_grid($clips)) : '';
    echo s208_posts_zone('Bài mới gửi', 4);
    ?>
    <?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
        <div class="s208-prose"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
</div>
