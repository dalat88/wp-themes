<?php
defined('ABSPATH') || exit;

$days = array();
foreach (range(0, 2) as $n) {
    $list = s237_od_day(s237_day($n));
    $days[$n] = array('state' => $list) + array('items' => array_values(array_filter($list['items'], fn ($e) => $e['chance'] && $e['state'] === 'ns')));
}
$main = array_values(array_merge($days[0]['items'], $days[1]['items']))[0] ?? null;
$match = $main ? s237_fb_match((int) $main['league']['id'], (int) $main['id']) : array('event' => null);
$facts = $match['event'] ? array_slice(s237_facts($match), 0, 4) : array();
$near = array_slice($days[0]['items'] ?: $days[1]['items'], 0, 14);
usort($near, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$back = s237_day(-1);
$kept = s237_kept(s237_fb_chances($back, false)['items']);
?>
<section class="s237-sky">
    <div class="s237-sky-clouds" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="s237-sky-in">
        <div class="s237-sky-say">
            <h1>Dự đoán bóng đá hôm nay như xem thời tiết</h1>
            <p>Trời càng nắng thì cửa càng sáng. Mưa nghĩa là ba khả năng gần bằng nhau, nên mang theo ô.</p>
            <ul class="s237-sky-keys">
                <?php foreach (S237_WEATHER as $kind => [$name, $range]) : ?>
                    <li><?php echo s237_weather_icon($kind); ?><span><b><?php echo esc_html($name); ?></b><?php echo esc_html($range); ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php echo $main ? s237_forecast($main, $facts) : s237_state($days[0]['state'], 'Nguồn chưa có giá cho trận nào hôm nay và ngày mai.'); ?>
    </div>
    <?php if (count($near) > 2) : ?>
        <div class="s237-hours-zone">
            <h2>Diễn biến trong ngày</h2>
            <?php echo s237_hours($near); ?>
        </div>
    <?php endif; ?>
</section>
<div class="s237-outer s237-after">
    <section class="s237-section">
        <div class="s237-section-head"><h2 class="s237-section-title">Dự báo ba ngày</h2><a class="s237-section-link" href="<?php echo esc_url(s237_url('predict')); ?>">Mọi trận theo ngày<?php echo s237_icon('go', 16); ?></a></div>
        <div class="s237-three">
            <?php
            foreach ($days as $n => $day) {
                echo s237_day_card(s237_day($n), $day['items']);
            }
            ?>
        </div>
    </section>
    <?php if ($kept['all'] > 5) : ?>
        <section class="s237-kept">
            <div>
                <h2>Dự báo hôm qua đúng tới đâu</h2>
                <p>Ngày <?php echo esc_html(s237_time('d/m', s237_day_ts($back))); ?> có <?php echo (int) $kept['all']; ?> trận vừa có giá vừa có kết quả. Mỗi dòng cho biết cửa sáng nhất đã xảy ra ở bao nhiêu trận.</p>
                <a class="s237-section-link" href="<?php echo esc_url(s237_url('results')); ?>">Đối chiếu từng kết quả<?php echo s237_icon('go', 16); ?></a>
            </div>
            <ul><?php echo s237_kept_rows($kept['kinds']); ?></ul>
        </section>
    <?php endif; ?>
    <?php echo s237_posts_zone('Bản tin dài', 3); ?>
    <?php echo s237_od_note(); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s237-prose s237-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
