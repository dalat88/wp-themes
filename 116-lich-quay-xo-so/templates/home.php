<?php
defined('ABSPATH') || exit;

$next = array();
foreach (array_keys(S168_REGIONS) as $region) {
    $next[] = array(s168_region_next($region), S168_REGIONS[$region][0]);
}
foreach (array('power655', 'mega645', 'lotto535', 'max3d', 'max3dpro') as $game) {
    $list = s168_vl($game, 1);
    $next[] = array($list['next'], $list['name']);
}
$next = array_values(array_filter($next, fn ($x) => $x[0] > 0));
sort($next);
$same = $next ? implode(', ', array_column(array_filter($next, fn ($x) => $x[0] === $next[0][0]), 1)) : '';
$plan = s168_plan();
$places = s168_place_days();
?>
<section class="s168-holder s168-desk">
    <header class="s168-desk-head">
        <div>
            <h1>Lịch quay xổ số hôm nay</h1>
            <p>Cột nổi là <?php echo esc_html(mb_strtolower(s168_weekday(s168_day())) . ' ' . s168_time('d/m')); ?>. Bấm tên ngày đã qua để xem kết quả ngày đó.</p>
        </div>
        <?php echo $next ? s168_countdown($next[0][0], $same . ' quay lúc') : ''; ?>
    </header>
    <?php echo $plan !== '' ? $plan : s168_state(S168_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có dữ liệu để lập lịch tuần.'); ?>
</section>
<div class="s168-holder s168-today">
    <section>
        <h2>Hôm nay theo từng giờ</h2>
        <?php echo s168_live('agenda', s168_agenda(), s168_draw_zone()); ?>
        <a class="s168-button" href="<?php echo esc_url(s168_url('lot-day')); ?>">Đủ các giải của ba miền</a>
    </section>
    <section>
        <h2>Đài nào quay thứ mấy</h2>
        <?php echo $places !== '' ? $places : s168_state(S168_Feed::get('lottery/region/mn.json'), 'Nguồn chưa có danh sách đài.'); ?>
    </section>
</div>
<?php if ($reads = s168_posts(8)) : ?>
    <div class="s168-holder s168-leaves">
        <?php echo s168_section('Đọc kèm bảng lịch', s168_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Tất cả bài viết'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s168-prose s168-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
