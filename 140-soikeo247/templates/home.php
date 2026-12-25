<?php
defined('ABSPATH') || exit;

$next = s221_od_next(400, 4);
$live = s221_od_live();
$lead = array_slice($next['items'], 0, 3);
$rest = array('items' => array_slice($next['items'], 3, 9)) + $next;
$days = s221_event_days($next['items']);
$news = s221_stories_fresh(3);
$clips = s221_videos('latest', 3);
?>
<div class="s221-booker">
    <div class="s221-spread s221-spread-open">
        <div class="s221-leaf">
            <h1 class="s221-opened-title">Soi kèo bóng đá hôm nay</h1>
            <p>Trang trái chép phong độ và đối đầu. Trang phải chép giá. Đọc lý do trước, rồi xem giá đã phản ánh tới đâu.</p>
        </div>
        <div class="s221-leaf">
            <ul class="s221-tally">
                <?php foreach ($days as $day => $items) : ?>
                    <li><span><?php echo esc_html(s221_day_label($day)); ?></span><b><?php echo count($items); ?> trận có giá</b></li>
                <?php endforeach; ?>
                <li><span>Đang đá, giá còn chạy</span><b><?php echo $live['items'] ? count($live['items']) . ' trận' : 'chưa có trận nào'; ?></b></li>
            </ul>
        </div>
    </div>
    <?php
    foreach ($lead as $e) {
        echo s221_tip(s221_fb_match((int) $e['league']['id'], (int) $e['id']));
    }
    echo $lead ? '' : '<div class="s221-leaf">' . s221_state($next, 'Nguồn chưa mở giá cho trận nào hôm nay và ngày mai.') . '</div>';
    ?>
</div>
<?php echo s221_home_live($live); ?>
<div class="s221-sheet">
    <?php
    echo s221_section('Mục lục các trận còn lại', $rest['items'] ? s221_od_board($rest, array('ah', 'ou', 'mw'), '', 6) : '', s221_url('odds'), 'Đủ bảng tỷ lệ');
    echo s221_od_note();
    ?>
</div>
<div class="s221-booker s221-after">
    <div class="s221-spread">
        <div class="s221-leaf"><?php echo s221_section('Ghi sau trận', $news['items'] ? '<div class="s221-notes">' . implode('', array_map('s221_after_note', $news['items'])) . '</div>' : s221_state($news, 'Chưa có trận nào kết thúc để ghi lại.'), s221_url('results'), 'Kết quả'); ?></div>
        <div class="s221-leaf"><?php echo s221_section('Xem lại bằng hình', $clips['items'] ? s221_video_grid($clips) : s221_state($clips, 'Kho video chưa có mục mới.')); ?></div>
    </div>
    <?php echo s221_posts_zone('Bài viết trong sổ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s221-prose s221-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
