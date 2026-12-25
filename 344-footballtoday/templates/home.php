<?php
defined('ABSPATH') || exit;

$list = s218_pool(-1, 1, array('match' => '.'));
$from = s218_day_ts(s218_day());
$past = array_values(array_filter($list['items'], fn ($e) => $e['ts'] >= $from && in_array($e['state'], array('ft', 'live'), true)));
$next = array_values(array_filter($list['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] < $from + 30 * HOUR_IN_SECONDS));
$left = s218_best($past ?: array_filter($list['items'], fn ($e) => $e['state'] === 'ft'), 6);
$right = s218_best($next, 6);
$today = array_filter($list['items'], fn ($e) => s218_time('Y-m-d', $e['ts']) === s218_day());
$hours = array_fill(0, 24, 0);
foreach ($today as $e) {
    $hours[(int) s218_time('G', $e['ts'])]++;
}
$most = max(1, ...$hours);
$big = fn ($e) => in_array((int) $e['league']['id'], S218_SITE['top_leagues'], true) || $e['hot'] >= 60;
$halves = s218_halves(array_values(array_filter($past, $big)), array_values(array_filter($next, $big)));
ob_start();
?>
<div class="s218-span">
    <section class="s218-span-day">
        <header>
            <h1>Trận đấu hôm nay</h1>
            <p><?php echo $past ? count($past) . ' trận đã đá hoặc đang đá' : 'Hôm nay chưa trận nào đá, đây là các trận hôm qua'; ?></p>
        </header>
        <?php echo $left ? '<ol class="s218-pins">' . implode('', array_map('s218_pin', $left)) . '</ol>' : '<p class="s218-span-none">Nguồn chưa có trận nào kết thúc.</p>'; ?>
    </section>
    <p class="s218-needle"><b data-clock><?php echo s218_time('H:i'); ?></b><span>bây giờ</span></p>
    <section class="s218-span-night">
        <header>
            <h2>Sắp đá</h2>
            <p><?php echo $next ? count($next) . ' trận từ giờ tới 6 giờ sáng mai' : 'Không còn trận nào tới 6 giờ sáng mai'; ?></p>
        </header>
        <?php echo $right ? '<ol class="s218-pins">' . implode('', array_map('s218_pin', $right)) . '</ol>' : '<p class="s218-span-none">Lịch ngày mai có ở trang Lịch đấu.</p>'; ?>
    </section>
</div>
<?php
$html = (string) ob_get_clean();
echo s218_live('today', $html, true, s218_day());
?>
<section class="s218-holder s218-hours">
    <h2>Giờ thi đấu dồn vào lúc nào</h2>
    <div class="s218-hours-roll" data-scroll>
        <svg viewBox="0 0 1200 190" role="img" aria-label="Số trận bắt đầu theo từng giờ trong ngày hôm nay">
            <?php foreach ($hours as $h => $n) : ?>
                <?php $tall = round(120 * $n / $most, 1); ?>
                <rect class="<?php echo $h >= 6 && $h < 18 ? 's218-hour-day' : 's218-hour-night'; ?>" x="<?php echo 50 * $h + 6; ?>" y="<?php echo 150 - $tall; ?>" width="38" height="<?php echo max(2, $tall); ?>" rx="4"/>
                <?php if ($n) : ?>
                    <text class="s218-hour-n" x="<?php echo 50 * $h + 25; ?>" y="<?php echo 142 - $tall; ?>"><?php echo $n; ?></text>
                <?php endif; ?>
                <text class="s218-hour-h"<?php echo $h === (int) s218_time('G') ? ' aria-current="time"' : ''; ?> x="<?php echo 50 * $h + 25; ?>" y="178"><?php echo $h; ?>h</text>
            <?php endforeach; ?>
        </svg>
    </div>
    <p>Cột là số trận bắt đầu trong giờ đó. <a href="<?php echo esc_url(s218_url('fixtures')); ?>">Xem đủ <?php echo count($today); ?> trận của hôm nay</a></p>
</section>
<?php if ($halves !== '') : ?>
    <section class="s218-halves">
        <h2 class="s218-halves-title"><span>Các giải</span> <span>đáng xem</span></h2>
        <?php echo $halves; ?>
    </section>
<?php endif; ?>
<?php echo s218_posts_zone('Đọc khi chờ', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s218-prose s218-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
