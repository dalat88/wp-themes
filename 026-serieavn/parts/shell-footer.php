<?php
defined('ABSPATH') || exit;
?>
<footer class="s265-till">
    <div class="s265-till-in">
        <div class="s265-till-note">
            <p><?php echo esc_html(S265_SITE['about']); ?></p>
            <p>Quán này không treo biển của ai: trang do người xem bóng đá tự mở, không liên quan tới Lega Serie A hay câu lạc bộ Ý nào.</p>
        </div>
        <?php echo s265_foot_columns(); ?>
        <div class="s265-till-end">
            <?php echo s265_nav('legal', 's265-till-legal', 'Chính sách'); ?>
            <span>© <?php echo esc_html(s265_time('Y') . ' ' . S265_SITE['brand']); ?></span>
        </div>
    </div>
</footer>
