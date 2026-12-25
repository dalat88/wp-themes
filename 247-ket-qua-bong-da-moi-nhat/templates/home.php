<?php
defined('ABSPATH') || exit;

$day = s110_fb_day(s110_day());
$done = s110_latest($day['items']);
$past = $done ? $day : s110_fb_day(s110_day(-1));
$done = $done ?: s110_latest($past['items']);
$live = s110_event_pick($day['items'], 'live');
$next = s110_event_pick($day['items'], 'ns');
$posts = s110_posts(6);
$h1 = '<h1>Kết quả bóng đá mới nhất</h1>';
$front = $done
    ? s110_poster($done[0], $h1, 'Tiếng còi gần nhất', $done[0]['url'] !== '' ? '<a href="' . esc_url($done[0]['url']) . '">Xem trận này' . s110_icon('go', 20) . '</a>' : '')
    : '<section class="s110-artwork s110-artwork-none">' . $h1 . s110_state($past, 'Hai ngày qua chưa trận nào kết thúc.') . '</section>';
$body = '<section class="s110-part"><header><h2>Đã mãn cuộc</h2><p>' . count($done) . ' trận</p><a href="' . esc_url(s110_url('results')) . '">Đọc đủ</a></header>' . s110_directory(array_slice($done, 1), 22, 5) . s110_stamp($past) . '</section>';
$body .= $live ? '<section class="s110-part"><header><h2>Chưa thổi còi</h2><p>' . count($live) . ' trận đang đá</p><a href="' . esc_url(s110_url('live')) . '">Theo dõi</a></header>' . s110_directory($live, 12, 5) . '</section>' : '';
$body .= $next ? '<section class="s110-part"><header><h2>Sắp đá</h2><p>' . count($next) . ' trận còn lại hôm nay</p><a href="' . esc_url(s110_url('fixtures')) . '">Lịch đủ</a></header>' . s110_directory($next, 12, 4) . '</section>' : '';
echo s110_live('cover', $front . '<div class="s110-holder">' . $body . '</div>');
?>
<div class="s110-holder">
    <section class="s110-part s110-part-end">
        <header><h2>Thứ hạng</h2><p>Năm đội đầu mỗi giải</p><a href="<?php echo esc_url(s110_url('standings')); ?>">Bảng đầy đủ</a></header>
        <div class="s110-index"><?php
        foreach (array_slice(S110_SITE['top_leagues'], 0, 6) as $id) {
            echo s110_top_rows(s110_fb_table($id), 5);
        }
        ?></div>
    </section>
</div>
<section class="s110-carousel">
    <div class="s110-holder">
        <header><h2>Xem lại</h2><a href="<?php echo esc_url(s110_url('video')); ?>">Mọi video</a></header>
        <?php echo s110_video_grid(s110_videos('live', 4), 'Nguồn chưa có video mới.'); ?>
    </div>
</section>
<?php if ($posts) : ?>
    <section class="s110-holder s110-read">
        <header><h2>Đọc sau tiếng còi</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài</a></header>
        <?php echo s110_post_grid($posts); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s110-prose s110-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
