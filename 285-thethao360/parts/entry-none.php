<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s257_stories_fresh(6) : array('items' => array());
?>
<div class="s257-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s257_search_form(); ?>
</div>
<?php echo s257_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s257-stories">' . implode('', array_map('s257_story', $stories['items'])) . '</div>' : ''); ?>
