<?php
defined('ABSPATH') || exit;
?>
<div class="s200-nothing">
    <h2>Chưa có bài nào ở đây</h2>
    <p><?php echo is_search() ? 'Thử từ khoá ngắn hơn hoặc không dấu.' : 'Bài mới của chuyên mục sẽ hiện tại đây.'; ?></p>
    <?php echo s200_search_form(); ?>
</div>
