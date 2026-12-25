<?php
defined('ABSPATH') || exit;

$stories = is_home() ? s245_stories_fresh(6) : array('items' => array());
?>
<div class="s245-nothing">
    <h2><?php echo is_search() ? 'Không có bài nào khớp' : 'Chưa có bài nào ở đây'; ?></h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới sẽ hiện tại đây khi được đăng.'; ?></p>
    <?php echo s245_search_form(); ?>
</div>
<?php echo s245_section('Trong lúc chờ, tin từ các trận vừa xong', $stories['items'] ? '<div class="s245-stories">' . implode('', array_map('s245_story', $stories['items'])) . '</div>' : ''); ?>
