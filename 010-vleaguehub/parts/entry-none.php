<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s270_stories_fresh(6) : array('items' => array());
?>
<div class="s270-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s270_search_form(); ?>
</div>
<?php echo s270_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s270-stories">' . implode('', array_map('s270_story', $stories['items'])) . '</div>' : ''); ?>
