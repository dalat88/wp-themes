<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s285_stories_fresh(6) : array('items' => array());
?>
<div class="s285-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s285_search_form(); ?>
</div>
<?php echo s285_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s285-stories">' . implode('', array_map('s285_story', $stories['items'])) . '</div>' : ''); ?>
