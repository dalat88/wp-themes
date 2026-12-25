<?php
defined('ABSPATH') || exit;

$near = s179_sp_span(-2, 1);
$items = $near['items'];
$rank = array('live' => 0, 'ns' => 1, 'ft' => 2);
usort($items, fn ($a, $b) => array($rank[$a['state']] ?? 3, abs($a['ts'] - time())) <=> array($rank[$b['state']] ?? 3, abs($b['ts'] - time())));
$cats = s179_post_cats();
$posts = array_merge(...array_map(fn ($c) => s179_posts(1, $c['slug']), $cats), ...array(s179_posts(1, '', 1)));
$games = $items
    ? '<div class="s179-drives">' . implode('', array_map('s179_ui_event', array_slice($items, 0, 5))) . '</div>'
    : s179_none($near, 'Mấy ngày này nguồn không có trận NFL, rugby hay bóng đá Úc.');
?>
<section class="s179-uprights">
    <div>
        <h1>Bóng bầu dục</h1>
        <p>Ba môn hay bị gọi chung một tên: bóng bầu dục Mỹ, rugby và bóng đá Úc. Trang này tách từng môn ra, rồi xếp tỷ số lên mặt sân.</p>
    </div>
</section>
<?php echo s179_live('drives', s179_yard(10, 'Trận quanh hôm nay', $games . s179_stamp($near) . '<p class="s179-yard-more"><a href="' . esc_url(s179_view_link('sport-day')) . '">Lịch theo ngày</a><a href="' . esc_url(s179_view_link('sport-done')) . '">Kết quả</a><a href="' . esc_url(s179_view_link('sport-stats')) . '">Số liệu</a></p>', 'Mỗi phần tư mặt sân là một hiệp đấu, đội chủ nhà đứng ở đầu trái.')); ?>
<?php echo s179_yard(20, 'Ba sân vẽ cùng tỷ lệ', s179_pitches(), 'Đặt cạnh nhau mới thấy sân bóng đá Úc rộng cỡ nào.'); ?>
<?php echo s179_yard(30, 'Một lần ghi bàn được mấy điểm', s179_points()); ?>
<?php echo s179_yard(40, 'Bốn lần để đi mười yard', s179_downs(), 'Luật cốt lõi của bóng bầu dục Mỹ, cũng là lý do trang có tên này.'); ?>
<?php if ($posts) : ?>
    <?php echo s179_yard(50, 'Sổ chiến thuật', s179_post_grid($posts) . '<p class="s179-yard-more"><a href="' . esc_url((string) get_permalink((int) get_option('page_for_posts'))) . '">Mở cả cuốn sổ</a></p>', 'Đến giữa sân rồi, nghỉ chân đọc vài bài.'); ?>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s179-prose s179-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
