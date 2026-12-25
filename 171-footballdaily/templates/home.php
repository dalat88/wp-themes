<?php
defined('ABSPATH') || exit;

s260_warm(array(0, -1, -2, -3, -4, -7));
$leaves = array();
foreach (range(0, 4) as $i) {
    $leaves[s260_day(-$i)] = s260_stories(s260_day(-$i), 6, S260_DAILY);
}
$front = 0;
foreach (array_values($leaves) as $i => $leaf) {
    if ($leaf['items']) {
        $front = $i;
        break;
    }
}
$hot = s260_fb_hot(40, S260_SITE['top_leagues']);
$next = array_slice(s260_event_pick($hot['items'], 'ns'), 0, 8);
$before = s260_stories(s260_day(-7), 4, S260_DAILY);
$clips = s260_clip_list('highlights?|bản tin|thế giới ngoại hạng', 4);
?>
<section class="s260-pad">
    <header>
        <h1>Tin bóng đá hôm nay</h1>
        <p>Mỗi ngày một tờ. Tờ cũ nằm phía sau, bấm ngày để lật ra.</p>
    </header>
    <div class="s260-pad-body" data-pad>
        <nav class="s260-pad-tabs" aria-label="Chọn tờ lịch">
            <?php foreach (array_keys($leaves) as $i => $day) : ?>
                <a href="<?php echo esc_url(s260_url('stories', array($day))); ?>" data-tab="<?php echo (int) $i; ?>"<?php echo $i === $front ? ' aria-current="true"' : ''; ?>><b><?php echo esc_html(s260_time('d', s260_day_ts($day))); ?></b><span><?php echo esc_html(s260_weekday($day)); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <div class="s260-pad-stack">
            <?php foreach (array_keys($leaves) as $i => $day) : ?>
                <?php echo s260_leaf($day, $leaves[$day], $i, ($i - $front + 5) % 5); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="s260-circled">
    <div class="s260-circled-in">
        <header><h2>Khoanh đỏ trên lịch</h2><a href="<?php echo esc_url(s260_url('fixtures')); ?>">Lịch đấu theo ngày</a></header>
        <?php echo $next ? '<div class="s260-circled-list">' . implode('', array_map('s260_ui_event', $next)) . '</div>' : s260_state(s260_list(array(), $hot), 'Chưa có trận lớn nào được xếp giờ trong mấy ngày tới.'); ?>
    </div>
</section>
<div class="s260-drawer">
    <?php if ($before['items']) : ?>
        <section class="s260-before">
            <header><h2>Ngày này tuần trước</h2><a href="<?php echo esc_url(s260_url('stories', array(s260_day(-7)))); ?>"><?php echo esc_html('Mở lại tờ ' . s260_time('d/m', s260_day_ts(s260_day(-7)))); ?></a></header>
            <div class="s260-stories"><?php echo implode('', array_map('s260_story', $before['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s260_posts_zone('Ghi ở mặt sau tờ lịch', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s260-drawer-clips">
            <header><h2>Xem trong lúc uống cà phê</h2><a href="<?php echo esc_url(s260_url('highlights')); ?>">Thêm bàn thắng</a></header>
            <div class="s260-video-grid"><?php echo implode('', array_map(fn ($v) => s260_video_card(array('title' => s260_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s260-prose s260-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
