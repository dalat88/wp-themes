<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s272_stories_fresh(6) : array('items' => array());
?>
<div class="s272-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s272_search_form(); ?>
</div>
<?php echo s272_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s272-stories">' . implode('', array_map('s272_story', $stories['items'])) . '</div>' : ''); ?>
