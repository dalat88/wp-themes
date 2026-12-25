<?php
defined('ABSPATH') || exit;
?>
<footer class="s260-tear">
    <div class="s260-tear-in">
        <div class="s260-tear-own">
            <?php echo s260_brand(); ?>
            <p><?php echo esc_html(S260_SITE['about']); ?></p>
            <p>Tờ lịch do một nhóm nhỏ tự in trên mạng. Chúng tôi không thay mặt đội bóng, ban tổ chức, đài phát sóng hay đơn vị phát hành vé số.</p>
        </div>
        <?php echo s260_foot_columns(); ?>
        <?php echo s260_nav('legal', 's260-tear-legal', 'Chính sách'); ?>
    </div>
</footer>
