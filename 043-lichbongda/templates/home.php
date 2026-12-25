<?php
defined('ABSPATH') || exit;

$list = s211_pool(0, 6, array('leagues' => S211_SITE['top_leagues']));
$past = s211_fb_day(s211_day(-1));
$done = array();
foreach (s211_event_groups(s211_event_pick($past['items'], 'ft')) as $group) {
    $done = array_merge($done, $group['items']);
}
$prices = s211_od_next(6, 0);
?>
<div class="s211-owner">
    <div class="s211-owner-top">
        <h1>Lịch bóng đá từ <?php echo s211_time('d/m'); ?> tới <?php echo s211_time('d/m', s211_day_ts(s211_day(6))); ?></h1>
        <?php echo $list['items'] ? s211_wall_cups($list['items']) : ''; ?>
    </div>
    <?php echo s211_live('wall', s211_state($list, 'Tám giải lớn không có trận nào trong bảy ngày tới.') . s211_wall(s211_event_days($list['items'])), true, s211_day()); ?>
    <div class="s211-under">
        <section class="s211-torn">
            <h2>Tờ đã bóc: <?php echo esc_html(s211_weekday(s211_day(-1)) . ' ' . s211_time('d/m', s211_day_ts(s211_day(-1)))); ?></h2>
            <?php if ($done) : ?>
                <div class="s211-torn-list"><?php echo implode('', array_map('s211_ui_event', array_slice($done, 0, 9))); ?></div>
            <?php else : ?>
                <?php echo s211_state(s211_list(array(), $past), 'Hôm qua chưa có trận nào được chốt tỷ số.'); ?>
            <?php endif; ?>
            <?php if (s211_url('results') !== '') : ?>
                <a class="s211-button" href="<?php echo esc_url(s211_url('results')); ?>">Kết quả từng ngày</a>
            <?php endif; ?>
        </section>
        <section class="s211-prices">
            <h2>Giá trước trận</h2>
            <?php echo $prices['items'] ? '<div class="s211-value-slips">' . implode('', array_map(fn ($e) => s211_od_row($e, array('mw')), $prices['items'])) . '</div>' : s211_state($prices, 'Nguồn chưa có giá cho hôm nay và ngày mai.'); ?>
            <?php echo s211_od_note(); ?>
        </section>
    </div>
    <?php echo s211_posts_zone('Ghi chú mới', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s211-prose s211-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
