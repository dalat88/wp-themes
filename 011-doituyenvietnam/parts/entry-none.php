<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s292_stories_fresh(6) : array('items' => array());
?>
<div class="s292-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s292_search_form(); ?>
</div>
<?php echo s292_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s292-stories">' . implode('', array_map('s292_story', $stories['items'])) . '</div>' : ''); ?>
