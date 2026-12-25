<?php
defined('ABSPATH') || exit;

$next = s223_od_next(400, 8);
$live = s223_od_live();
$show = array('items' => array_slice($next['items'], 0, 24)) + $next;
$moves = s223_od_moves($next['items'], 7);
$news = s223_stories_fresh(7);
$clips = s223_videos('latest', 4);
?>
<div class="s223-work">
    <header class="s223-caption-row">
        <h1>Tỷ lệ kèo hôm nay</h1>
        <p><?php echo esc_html(s223_weekday(s223_day()) . ' ' . s223_time('d/m/Y')); ?>, giờ Việt Nam. Bấm vào một dòng để đọc trên thanh công thức.</p>
    </header>
    <?php
    echo s223_formula($next['items'][0] ?? array());
    echo s223_home_live($live);
    echo s223_od_board($show, array('ah', 'ou', 'mw'), 'Nguồn chưa mở giá cho hôm nay và ngày mai.', 14);
    echo s223_status($next['items']);
    echo s223_od_note();
    ?>
    <div class="s223-sheets">
        <?php
        echo s223_section('Giá đổi nhiều nhất', $moves ? s223_table(array('Cửa', 'Trận', 'Lúc mở', 'Lúc này', 'Đổi'), array_map('s223_move_cells', $moves), 's223-cells') : '<p class="s223-pointer">Chưa có cửa nào đổi đáng kể.</p>', s223_url('odds-moves'), 'Mở trang tính');
        echo s223_section('Kết quả vừa ghi', $news['items'] ? s223_table(array('Ngày', 'Trận', 'Tỷ số', 'Ghi chú'), array_map('s223_story_cells', $news['items']), 's223-cells') : s223_state($news, 'Chưa có trận nào kết thúc.'), s223_url('results'), 'Mở trang tính');
        ?>
    </div>
    <?php
    echo s223_section('Video mới', $clips['items'] ? s223_video_grid($clips) : '');
    echo s223_posts_zone('Bài viết', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s223-prose s223-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
