<?php
defined('ABSPATH') || exit;

$shelves = s245_shelves();
$tags = s245_stories_fresh(6);
?>
<div class="s245-shop">
    <div class="s245-shop-head">
        <h1>Video bóng đá</h1>
        <p>Kéo một gáy băng ra để xem clip bên trong. Băng là clip sau trận và bản tin của kênh YouTube chính chủ, <b>không phải hình trực tiếp</b>.</p>
    </div>
    <?php foreach ($shelves as $i => $shelf) : ?>
        <?php echo s245_shelf($shelf, $i); ?>
    <?php endforeach; ?>
    <?php echo $shelves ? '' : s245_gap('Kệ đang trống', 'Nguồn video chưa trả về clip nào. Kết quả các trận vẫn xem được ở bên dưới.'); ?>
    <?php echo s245_section('Nhãn vừa dán xong', $tags['items'] ? '<div class="s245-pool-list">' . implode('', array_map(fn ($s) => s245_ui_event($s['event']), $tags['items'])) . '</div>' : '', s245_url('results'), 'Kết quả từng ngày'); ?>
    <?php echo s245_posts_zone('Giấy ghi nhớ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s245-prose s245-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
