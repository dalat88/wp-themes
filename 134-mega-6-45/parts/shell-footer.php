<?php
defined('ABSPATH') || exit;
?>
<footer class="s162-tray">
    <div class="s162-holder s162-tray-in">
        <p class="s162-tray-say"><?php echo esc_html(S162_SITE['about']); ?></p>
        <div class="s162-tray-cols">
            <?php echo s162_foot_columns(); ?>
        </div>
        <div class="s162-tray-end">
            <p><?php echo esc_html('© ' . s162_time('Y') . ' ' . S162_SITE['brand']); ?>. Không thuộc Vietlott, không nhận tiền mua vé. Cần chắc chắn, hãy đối chiếu bản kết quả của Vietlott.</p>
            <?php echo s162_nav('legal', 's162-rules', 'Chính sách'); ?>
        </div>
    </div>
</footer>
