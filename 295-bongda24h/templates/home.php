<?php
defined('ABSPATH') || exit;

$day = s203_fb_day(s203_day());
$n = s203_event_counts($day['items']);
$top = array_flip(S203_SITE['top_leagues']);
$rank = function (array $items) use ($top): array {
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    return $items;
};
$done = array_slice($rank(s203_event_pick($day['items'], 'ft')), 0, 7);
$live = array_slice($rank(s203_event_pick($day['items'], 'live')), 0, 7);
$next = array_slice($rank(s203_event_pick($day['items'], 'ns')), 0, 7 - count($live));
usort($next, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$next = array_merge($live, $next);
$prices = s203_od_next(5, 5);
$table = s203_fb_table(S203_SITE['top_leagues'][0]);
$news = s203_stories_fresh(6);
ob_start();
?>
<section class="s203-wrist">
    <div class="s203-wrist-in">
        <div class="s203-wrist-side">
            <h2>Vừa xong</h2>
            <?php echo $done ? s203_side_list($done) : '<p class="s203-guideline">Hôm nay chưa có trận nào kết thúc.</p>'; ?>
            <a class="s203-section-link" href="<?php echo esc_url(s203_url('results')); ?>">Mọi kết quả<?php echo s203_icon('go', 16); ?></a>
        </div>
        <div class="s203-wrist-mid">
            <h1>Bóng đá hôm nay</h1>
            <p><?php echo esc_html(s203_weekday(s203_day()) . ', ' . s203_time('d/m/Y')); ?>. Bấm ngày trên vành để đổi lịch.</p>
            <?php echo s203_watch($n); ?>
        </div>
        <div class="s203-wrist-side">
            <h2><?php echo $live ? 'Đang đá, sắp đá' : 'Sắp đá'; ?></h2>
            <?php echo $next ? s203_side_list($next) : '<p class="s203-guideline">Hôm nay không còn trận nào.</p>'; ?>
            <a class="s203-section-link" href="<?php echo esc_url(s203_url('tonight')); ?>">Trận đêm nay<?php echo s203_icon('go', 16); ?></a>
        </div>
    </div>
</section>
<?php
echo s203_live('gio', (string) ob_get_clean(), true, s203_day());
?>
<div class="s203-holder s203-thisday">
    <?php
    echo s203_live('ngay', s203_section('Cả ngày theo giải', s203_board($day, 'Nguồn chưa xếp trận nào cho hôm nay.', 10), s203_url('fixtures'), 'Đủ ' . $n['all'] . ' trận'), true, s203_day());
    ?>
</div>
<div class="s203-dark">
    <div class="s203-holder s203-dark-in">
        <?php
        echo s203_section('Giá trước giờ đá', $prices['items'] ? '<div class="s203-oddset-list">' . implode('', array_map(fn ($e) => s203_od_row($e, array('mw', 'ou')), $prices['items'])) . '</div>' . s203_od_note() : s203_state($prices, 'Nguồn chưa có giá cho trận nào sắp đá.'), s203_url('odds'), 'Bảng đầy đủ');
        echo s203_section($table['league']['name'], $table['items'] ? s203_rank_table($table['items'][0], 0, 10, false) : s203_state($table, 'Giải chưa có bảng điểm.'), s203_url('standings'), 'Giải khác');
        ?>
    </div>
</div>
<div class="s203-holder s203-thisday">
    <?php
    echo $news['items'] ? s203_section('Chuyện đáng kể trong 24 giờ', '<div class="s203-stories">' . implode('', array_map('s203_story', $news['items'])) . '</div>', s203_url('stories'), 'Thêm tin') : '';
    echo s203_posts_zone('Bài đọc', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s203-prose s203-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
