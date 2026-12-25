<?php
defined('ABSPATH') || exit;
?>
<footer class="s196-base">
    <div class="s196-base-in">
        <div class="s196-base-cols">
            <?php echo s196_foot_columns(); ?>
        </div>
        <div class="s196-base-say">
            <?php echo s196_brand(); ?>
            <p><?php echo esc_html(S196_SITE['about']); ?></p>
            <p>Đây là trang độc lập. Chúng tôi không thuộc giải đấu, câu lạc bộ hay đơn vị vận hành API nào.</p>
        </div>
    </div>
    <?php echo s196_nav('legal', 's196-base-legal', 'Chính sách'); ?>
</footer>
