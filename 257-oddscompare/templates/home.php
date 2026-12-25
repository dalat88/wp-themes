<?php
defined('ABSPATH') || exit;

$next = s229_od_next(400, 8);
$live = s229_od_live();
$many = array_values(array_filter($next['items'], fn ($e) => count(s229_source_sets($e)) > 1));
$picks = array_slice($many, 0, 8);
$wide = s229_widest($many, 8);
$moves = s229_od_moves($next['items'], 8);
$clips = s229_videos('latest', 3);
?>
<div class="s229-table-top" data-picks>
    <section class="s229-tray-left">
        <h1>So sánh tỷ lệ kèo hôm nay</h1>
        <p class="s229-tray-say">Chọn một trận ở khay này, các nguồn giá của trận đó nằm ở khay bên cạnh.</p>
        <?php if ($picks) : ?>
            <ol class="s229-chosenset"><?php echo implode('', array_map('s229_pick', $picks, array_keys($picks))); ?></ol>
        <?php endif; ?>
    </section>
    <section class="s229-tray-right">
        <?php
        echo $picks ? implode('', array_map('s229_tray', $picks, array_keys($picks))) : s229_state(array('state' => $next['items'] ? 'empty' : $next['state'], 'at' => $next['at']), 'Chưa trận nào có từ hai nguồn giá trở lên.');
        echo s229_od_note();
        ?>
    </section>
</div>
<div class="s229-desk">
    <?php
    echo s229_home_live($live);
    echo $wide ? s229_section('Chỗ các nguồn lệch nhau nhất', s229_spread($wide), s229_url('odds-compare'), 'So đủ các trận') : '';
    echo $moves ? s229_section('Lúc mở và bây giờ', s229_then_now($moves), s229_url('odds-moves'), 'Mọi trận đổi giá') : '';
    echo s229_posts_zone('Đọc thêm về chênh lệch giá', 4);
    echo s229_section('Video', $clips['items'] ? s229_video_grid($clips) : '');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s229-prose s229-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
