<?php
defined('ABSPATH') || exit;
?>
<footer class="s119-underside">
    <div class="s119-teeth" aria-hidden="true"></div>
    <div class="s119-underside-in">
        <div class="s119-underside-say">
            <p><?php echo esc_html(S119_SITE['about']); ?></p>
            <p>Người làm trang đứng ngoài giải đấu: không thuộc ban tổ chức bóng đá Đức, không thuộc câu lạc bộ nào.</p>
        </div>
        <?php echo s119_foot_columns(); ?>
        <div class="s119-underside-end">
            <p><?php echo esc_html(S119_SITE['brand'] . ', ' . s119_time('Y')); ?></p>
            <?php echo s119_nav('legal', 's119-lawful', 'Chính sách'); ?>
        </div>
    </div>
</footer>
