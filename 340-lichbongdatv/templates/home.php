<?php
defined('ABSPATH') || exit;

$list = s219_pool(0, 6, array('match' => '.'));
$days = s219_event_days($list['items']);
$open = array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
$gold = array();
$gold_day = '';
foreach (array_keys($days) as $day) {
    $gold = array_values(array_filter($open, fn ($e) => s219_time('Y-m-d', $e['ts']) === $day && (int) s219_time('G', $e['ts']) >= 18));
    if ($gold) {
        $gold_day = (string) $day;
        break;
    }
}
$best = s219_worth($gold, 9) ?: array_slice($gold, 0, 9);
$main = $best[0] ?? null;
$rest = s219_timed(array_slice($best, 1));
$clips = s219_clip_list('highlights?', 4);
$clips['items'] = array_slice($clips['items'], 0, 4);
?>
<div class="s219-holder">
    <div class="s219-front">
        <div class="s219-front-main">
            <h1>Lịch phát sóng bóng đá</h1>
            <p>Tuần từ <?php echo s219_time('d/m'); ?> tới <?php echo s219_time('d/m/Y', s219_day_ts(s219_day(6))); ?>, giờ Việt Nam</p>
            <?php echo $main ? s219_live('cover', s219_feature($main), true, s219_day()) : s219_state(s219_list(array(), $list), 'Tuần này chưa có trận tối nào được xếp.'); ?>
        </div>
        <section class="s219-prime">
            <h2>Khung giờ vàng<?php echo $gold_day !== '' ? ', ' . esc_html(s219_small_first(s219_weekday($gold_day))) : ''; ?></h2>
            <?php echo $rest ? implode('', array_map('s219_show', $rest)) : '<p>Từ 18 giờ tới nửa đêm không còn trận nào khác.</p>'; ?>
        </section>
        <aside class="s219-notice">
            <h2>Vì sao không ghi tên kênh</h2>
            <p>Nguồn dữ liệu chỉ có giờ bóng lăn. Chúng tôi không đoán đài phát.</p>
            <p>Hãy dò lịch chính thức của đơn vị giữ bản quyền trước khi mở tivi.</p>
        </aside>
    </div>
    <section class="s219-week">
        <h2>Chương trình bảy ngày</h2>
        <div class="s219-week-cols">
            <?php
            foreach (range(0, 6) as $i) {
                echo s219_day_column(s219_day($i), $days[s219_day($i)] ?? array());
            }
            ?>
        </div>
    </section>
</div>
<?php echo $clips['items'] ? s219_section('Xem lại', s219_video_grid($clips), s219_url('highlights'), 'Mọi highlight') : ''; ?>
<?php echo s219_posts_zone('Chuyên mục', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s219-prose s219-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
