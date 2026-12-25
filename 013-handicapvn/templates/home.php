<?php
defined('ABSPATH') || exit;

$next = s224_od_next(400, 8);
$live = s224_od_live();
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['ah']) && $e['ts'] > time()));
$first = $set[0] ?? null;
$shelves = array(
    array('Gần như cân bằng', 'Đồng banh hoặc chấp một phần tư bàn. Một trận hoà đã đủ làm đổi kết quả tính.', 0, 0.25),
    array('Nghiêng nửa bàn', 'Chấp nửa bàn tới ba phần tư. Cửa trên phải thắng.', 0.5, 0.75),
    array('Nghiêng hẳn một bên', 'Chấp từ một bàn trở lên. Thắng sát nút chưa chắc đã đủ.', 1, 99),
);
$clips = s224_videos('latest', 3);
?>
<section class="s224-hall">
    <div class="s224-hall-say">
        <h1>Kèo châu Á hôm nay</h1>
        <p>Bên nào trĩu xuống là bên được đánh giá cao. Quả cân đặt ở bên kia là số bàn chấp để hai bên ngang nhau.</p>
    </div>
    <?php echo $first ? s224_grand($first) : s224_none($next, 'Nguồn chưa mở mức chấp cho trận nào hôm nay và ngày mai.'); ?>
</section>
<?php echo s224_home_live($live); ?>
<div class="s224-shelves">
    <?php
    foreach ($shelves as [$title, $text, $from, $to]) {
        $on = array_slice(array_values(array_filter(array_slice($set, 1), fn ($e) => abs((float) $e['od']['ah'][0]) >= $from && abs((float) $e['od']['ah'][0]) <= $to)), 0, 8);
        if ($on) {
            echo '<section class="s224-shelf"><header class="s224-shelf-head"><h2>' . esc_html($title) . '</h2><p>' . esc_html($text) . '</p></header><div class="s224-shelf-row">' . implode('', array_map('s224_small_scale', $on)) . '</div></section>';
        }
    }
    ?>
    <p class="s224-shelf-more"><a class="s224-button" href="<?php echo esc_url(s224_url('odds')); ?>">Xem mức chấp của cả ngày</a></p>
    <?php echo s224_od_note(); ?>
</div>
<section class="s224-weights">
    <h2>Mỗi quả cân nặng bao nhiêu</h2>
    <?php echo s224_weights(); ?>
    <?php if (s224_url('terms') !== '') : ?>
        <p><a class="s224-section-link" href="<?php echo esc_url(s224_url('terms')); ?>">Các thuật ngữ khác<?php echo s224_icon('go', 16); ?></a></p>
    <?php endif; ?>
</section>
<div class="s224-shelves">
    <?php
    echo s224_section('Video bóng đá mới', $clips['items'] ? s224_video_grid($clips) : '');
    echo s224_posts_zone('Bài đọc về mức chấp', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s224-prose s224-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
