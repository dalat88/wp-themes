<?php
defined('ABSPATH') || exit;

$set = s213_season_days();
$today = s213_fb_day(s213_day());
foreach ($today['items'] as $e) {
    if (in_array((int) $e['league']['id'], S213_SITE['top_leagues'], true)) {
        $set['days'][s213_day()][$e['id']] = $e;
    }
}
$month = s213_time('Y-m');
$after = (new DateTimeImmutable($month . '-01', s213_zone()))->modify('+1 month');
$busy = array_filter($set['days'], fn ($day) => $day > s213_day() && $day < s213_day(45), ARRAY_FILTER_USE_KEY);
uasort($busy, fn ($a, $b) => count($b) <=> count($a));
$here = array_filter($set['days'], fn ($day) => str_starts_with($day, $month), ARRAY_FILTER_USE_KEY);
?>
<div class="s213-desk">
    <header class="s213-desk-head">
        <h1>Lịch trận đấu tháng <?php echo s213_time('n'); ?></h1>
        <p><b><?php echo array_sum(array_map('count', $here)); ?></b> trận của tám giải lớn trong <b><?php echo count($here); ?></b> ngày có bóng lăn. Chọn một ngày để mở danh sách.</p>
    </header>
    <?php echo $set['days'] ? s213_month_sheet($set['days'], $month) : s213_state(s213_list(array(), $set), 'Nguồn chưa trả lịch mùa giải nên tờ lịch đang trống.'); ?>
    <div class="s213-desk-two">
        <section>
            <header class="s213-section-head">
                <h2 class="s213-section-title">Tháng <?php echo $after->format('n'); ?> nhìn trước</h2>
                <a class="s213-section-link" href="<?php echo esc_url(s213_view_link('month', $after->format('Y-m'))); ?>">Mở tháng <?php echo $after->format('n') . s213_icon('go', 16); ?></a>
            </header>
            <?php echo s213_month_peek($set['days'], $after->format('Y-m')); ?>
        </section>
        <section>
            <h2 class="s213-section-title">Những ngày dày trận nhất sắp tới</h2>
            <ol class="s213-busy">
                <?php foreach (array_slice($busy, 0, 5, true) as $day => $items) : ?>
                    <?php $big = s213_event_groups(array_values($items)); ?>
                    <li>
                        <b><?php echo count($items); ?></b>
                        <div>
                            <h3><?php echo esc_html(s213_weekday($day) . ', ' . s213_time('d/m', s213_day_ts($day))); ?></h3>
                            <p><?php echo esc_html(implode(', ', array_map(fn ($g) => count($g['items']) . ' trận ' . $g['league']['name'], array_slice($big, 0, 3)))); ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>
    <?php echo s213_posts_zone('Đọc thêm', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s213-prose s213-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
