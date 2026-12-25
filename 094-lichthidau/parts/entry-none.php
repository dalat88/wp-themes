<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s212_stories_fresh(6) : array('items' => array());
?>
<div class="s212-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s212_search_form(); ?>
</div>
<?php echo s212_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s212-stories">' . implode('', array_map('s212_story', $stories['items'])) . '</div>' : ''); ?>
