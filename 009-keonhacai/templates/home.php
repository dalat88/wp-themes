<?php
defined('ABSPATH') || exit;

$next = s222_od_next(400, 8);
$live = s222_od_live();
$moves = s222_od_moves($next['items'], 8);
$news = s222_stories_fresh(6);
$clips = s222_videos('latest', 4);
$board = array('items' => array_slice($next['items'], 0, 26)) + $next;
?>
<div class="s222-floor">
    <div class="s222-floor-main">
        <header class="s222-spread">
            <h1>Kèo nhà cái hôm nay</h1>
            <p><?php echo esc_html(s222_weekday(s222_day()) . ' ' . s222_time('d/m')); ?> · <b><?php echo count($next['items']); ?></b> trận có giá</p>
        </header>
        <?php echo s222_live('floor', s222_od_board($board, array('ah', 'ou', 'mw'), 'Nguồn chưa mở bảng giá cho hôm nay và ngày mai.', 12)); ?>
        <?php if ($next['items']) : ?>
            <p class="s222-extra"><a class="s222-button" href="<?php echo esc_url(s222_url('odds')); ?>">Mở đủ bảng giá trong ngày</a></p>
        <?php endif; ?>
    </div>
    <aside class="s222-column" aria-label="Biến động và giá trong trận">
        <?php
        echo s222_home_live($live, $next['items'][0] ?? array());
        echo s222_section('Kéo giá mạnh nhất', $moves ? '<ol class="s222-gains">' . implode('', array_map('s222_gain', $moves)) . '</ol>' : '<p class="s222-clue">Chưa có cửa nào lệch đáng kể so với lúc mở bảng.</p>', s222_url('odds-moves'), 'Tất cả');
        echo s222_section('Phiên đã đóng', $news['items'] ? '<ul class="s222-wire">' . implode('', array_map('s222_wire', $news['items'])) . '</ul>' : '', s222_url('results'), 'Kết quả');
        ?>
    </aside>
</div>
<div class="s222-under">
    <?php
    echo s222_od_note();
    echo s222_section('Bản tin hình', $clips['items'] ? s222_video_grid($clips) : '');
    echo s222_posts_zone('Đọc thêm về bảng giá', 4);
    ?>
    <?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
        <div class="s222-prose"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
</div>
