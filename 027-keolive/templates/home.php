<?php
defined('ABSPATH') || exit;

s227_warm_home();
$live = s227_od_live();
$next = s227_od_next(400, 8);
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['mw'])));
$soon = array_slice($set, 0, 24);
usort($soon, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$moves = s227_od_moves($set, 8);
$clips = s227_videos('live', 4);
?>
<section class="s227-ward">
    <header class="s227-ward-head">
        <h1>Kèo live hôm nay</h1>
        <p>Xanh là chủ nhà, hồng là đội khách, vàng là hoà. Sóng đi lên nghĩa là khả năng thắng đang tăng.</p>
    </header>
    <?php echo s227_home_live($live); ?>
    <?php if ($soon) : ?>
        <h2 class="s227-ward-title">Kênh chờ, giá trước giờ đá</h2>
        <div class="s227-channels"><?php echo implode('', array_map('s227_channel', array_slice($soon, 0, $live['items'] ? 6 : 9))); ?></div>
    <?php else : ?>
        <?php echo s227_none($next, 'Nguồn chưa mở giá cho các trận sắp tới.'); ?>
    <?php endif; ?>
    <?php echo s227_od_note(); ?>
</section>
<div class="s227-rack">
    <?php
    echo $moves ? s227_section('Nhật ký báo động', s227_alarms($moves), s227_url('odds-moves'), 'Mở nhật ký đủ') : '';
    echo s227_section('Băng ghi hình', $clips['items'] ? s227_video_grid($clips) : '');
    echo s227_posts_zone('Ghi chép bên máy đo', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s227-prose s227-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
