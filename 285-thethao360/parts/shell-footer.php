<?php
defined('ABSPATH') || exit;
?>
<footer class="s257-base">
    <div class="s257-base-in">
        <div class="s257-base-own">
            <?php echo s257_brand(); ?>
            <p><?php echo esc_html(S257_SITE['about']); ?></p>
            <p>Trang độc lập. Chúng tôi không đại diện cho giải đấu, câu lạc bộ, đài truyền hình hay đơn vị xổ số nào.</p>
        </div>
        <?php echo s257_foot_columns(); ?>
    </div>
    <?php echo s257_nav('legal', 's257-base-legal', 'Chính sách'); ?>
</footer>
