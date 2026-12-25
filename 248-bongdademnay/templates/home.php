<?php
defined('ABSPATH') || exit;

$night = s214_tonight();
$last = s214_tonight((int) s214_time('G') < 6 ? -2 : -1);
$start = s214_time('Y-m-d', $night['from']);
$priced = s214_od_day($start, 0)['items'];
if ($start === s214_day()) {
    $priced = array_merge($priced, s214_od_day(s214_day(1), 0)['items']);
}
$wake = array_values(array_filter($priced, fn ($e) => $e['ts'] >= max(time(), $night['from']) && $e['ts'] < $night['to']));
$done = s214_event_pick($last['items'], 'ft');
usort($done, 's214_bright');
?>
<div class="s214-night">
    <header class="s214-night-head">
        <h1>Bóng đá đêm nay</h1>
        <p><?php echo count($night['items']); ?> trận từ 18 giờ <?php echo esc_html(s214_small_first(s214_weekday($start))); ?> tới 6 giờ sáng <?php echo esc_html(s214_small_first(s214_weekday(s214_time('Y-m-d', $night['to'])))); ?></p>
    </header>
    <?php echo s214_live('sky', s214_state($night, 'Từ 18 giờ tới 6 giờ sáng chưa có trận nào được xếp.') . s214_sky($night) . '<p class="s214-sky-key">Mỗi chòm sao là một giờ. Sao to là trận được chú ý hơn.</p>' . s214_night_list($night), true, $start); ?>
    <p class="s214-night-all"><a class="s214-button" href="<?php echo esc_url(s214_url('tonight')); ?>">Đủ mọi trận trong đêm</a></p>
    <?php if ($wake) : ?>
        <section class="s214-awake">
            <h2>Ba trận đáng thức</h2>
            <div class="s214-awake-set"><?php echo implode('', array_map('s214_wake', array_slice($wake, 0, 3))); ?></div>
            <p class="s214-pointer">Chọn theo giải và độ chú ý của nguồn. Phần trăm quy đổi từ giá 1X2 tham khảo, không phải lời khuyên đặt cược.</p>
        </section>
    <?php endif; ?>
    <?php if ($done) : ?>
        <section class="s214-dawn">
            <header>
                <h2>Đêm qua, lúc bạn ngủ</h2>
                <a class="s214-section-link" href="<?php echo esc_url(s214_url('results')); ?>">Mọi kết quả<?php echo s214_icon('go', 16); ?></a>
            </header>
            <div class="s214-dawn-set"><?php echo implode('', array_map('s214_ui_event', array_slice($done, 0, 10))); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s214_posts_zone('Đọc lúc chờ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s214-prose s214-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
