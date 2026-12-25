<?php
defined('ABSPATH') || exit;
?>
<footer class="s134-base">
    <div class="s134-base-in">
        <div class="s134-base-say">
            <p><?php echo esc_html(S134_SITE['about']); ?></p>
            <small>Không câu lạc bộ, giải đấu hay công ty dữ liệu nào đứng sau trang này. © <?php echo esc_html(s134_time('Y') . ' ' . S134_SITE['brand']); ?></small>
        </div>
        <div class="s134-base-links">
            <?php echo s134_foot_columns(); ?>
            <?php echo s134_nav('legal', 's134-base-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
