<?php
defined('ABSPATH') || exit;

$span = s200_sp_span(-1, 0);
$today = s200_day();
$events = array_values(array_filter($span['items'], fn ($e) => $e['state'] !== 'off' && (s200_time('Y-m-d', $e['ts']) === $today || $e['state'] === 'ft')));
$lands = s200_lands_now($events);
$count = array_map('count', $lands);
$west = $east = $far = array();
foreach (array_keys($lands) as $land) {
    $lon = s200_spot($land)[1];
    if ($lon < -25) {
        $far[] = $land;
    } elseif ($lon < 32) {
        $west[] = $land;
    } elseif ($lon < 130) {
        $east[] = $land;
    }
}
$west = array_slice($west, 0, 4);
$east = array_slice($east, 0, 4);
$far = array_slice($far, 0, 6);
?>
<section class="s200-casing s200-world">
    <header>
        <h1>Tỷ số thể thao quốc tế quanh quả cầu</h1>
        <p>Từ hôm qua tới hôm nay có trận ở <?php echo count($lands); ?> nước. Chấm càng to, nước đó càng nhiều trận.</p>
    </header>
    <?php if ($lands) : ?>
        <?php echo s200_land_cards($lands, $west, 1); ?>
        <?php echo s200_globe($count, 30, 45, array_merge($west, $east)); ?>
        <?php echo s200_land_cards($lands, $east, 5); ?>
    <?php else : ?>
        <?php echo s200_none($span, 'Nguồn chưa có trận nào trong hai ngày này.'); ?>
    <?php endif; ?>
    <p class="s200-world-go"><a href="<?php echo esc_url(s200_url('sport-day')); ?>">Mọi trận hôm nay</a><a href="<?php echo esc_url(s200_view_link('sport-done')); ?>">Kết quả đã chốt</a></p>
</section>
<?php if ($far) : ?>
    <section class="s200-far">
        <div class="s200-casing s200-far-in">
            <?php echo s200_globe($count, 8, -80, $far); ?>
            <div>
                <h2>Nửa bên kia địa cầu</h2>
                <p>Châu Mỹ thi đấu vào buổi sáng giờ Việt Nam, nên kết quả thường có khi bạn vừa thức dậy.</p>
                <?php echo s200_land_cards($lands, $far, 1); ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if ($lands) : ?>
    <section class="s200-casing s200-zones">
        <h2>Từ bắc xuống nam</h2>
        <p>Các nước xếp theo vĩ độ, con số là lượng trận trong hai ngày.</p>
        <?php echo s200_belts($lands); ?>
    </section>
<?php endif; ?>
<?php if ($reads = s200_posts(6)) : ?>
    <section class="s200-casing s200-mail">
        <header>
            <h2>Bưu thiếp từ phòng biên tập</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a>
        </header>
        <?php echo s200_post_grid($reads); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s200-prose s200-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
