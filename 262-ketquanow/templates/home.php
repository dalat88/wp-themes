<?php
defined('ABSPATH') || exit;

$day = s205_day();
$feed = s205_fb_day($day);
$done = s205_event_pick($feed['items'], 'ft');
if (count($done) < 12) {
    $before = s205_fb_day(s205_day(-1));
    $late = s205_event_pick($before['items'], 'ft');
    if (count($late) > count($done)) {
        $day = s205_day(-1);
        $feed = $before;
        $done = $late;
    }
}
$live = s205_fb_live();
$next = array_slice(s205_event_pick(s205_fb_hot(30)['items'], 'ns'), 0, 6);
$table = s205_fb_table(S205_SITE['top_leagues'][0]);
$news = s205_stories_fresh(5);
$clips = s205_clip_list('highlights?', 3);
ob_start();
?>
<div class="s205-desk">
    <?php
    echo s205_first_bill(s205_fb_totals($done), $day, 'Kết quả bóng đá');
    echo $live['items'] ? '<section class="s205-family s205-bill-live"><header class="s205-family-head"><h2 class="s205-family-name">Đang in dở</h2><p class="s205-family-count">' . count($live['items']) . ' trận đang đá</p></header><div class="s205-family-list">' . implode('', array_map('s205_ui_event', array_slice($live['items'], 0, 8))) . '</div></section>' : '';
    echo $done ? s205_groups($done, 11) : s205_none($feed, 'Nguồn chưa chốt kết quả trận nào.');
    ?>
</div>
<p class="s205-desk-more"><a class="s205-button" href="<?php echo esc_url(s205_view_link(s205_view_key('results'), $day === s205_day() ? '' : $day)); ?>">In đủ <?php echo count($done); ?> kết quả</a><a class="s205-button s205-button-plain" href="<?php echo esc_url(s205_view_link(s205_view_key('results'), s205_day($day === s205_day() ? -1 : -2))); ?>">Bill của ngày trước đó</a></p>
<?php
echo s205_live('bill', (string) ob_get_clean());
?>
<div class="s205-counter">
    <?php
    echo s205_section('Bảng điểm ' . $table['league']['name'], $table['items'] ? s205_rank_table($table['items'][0], 0, 10, false) : s205_state($table, 'Giải chưa có bảng điểm.'), s205_url('standings'), 'Giải khác');
    echo $news['items'] ? s205_section('Ghi chú trên bill', implode('', array_map('s205_story', $news['items'])), s205_url('stories'), 'Thêm tin') : '';
    ?>
    <section class="s205-section">
        <header class="s205-section-head">
            <h2 class="s205-section-title">Chưa tính tiền</h2>
            <a class="s205-section-link" href="<?php echo esc_url(s205_url('fixtures')); ?>">Lịch đấu<?php echo s205_icon('go', 16); ?></a>
        </header>
        <?php echo $next ? implode('', array_map('s205_ui_event', $next)) : '<p class="s205-clue">Nguồn chưa xếp trận nào sắp tới.</p>'; ?>
    </section>
</div>
<div class="s205-holder">
    <?php
    echo $clips['items'] ? s205_section('Xem lại bàn thắng', s205_video_grid($clips), s205_url('replay'), 'Theo từng trận') : '';
    echo s205_posts_zone('Góc đọc', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s205-prose s205-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
