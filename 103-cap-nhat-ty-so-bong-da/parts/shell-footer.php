<?php
defined('ABSPATH') || exit;
?>
<footer class="s109-end">
    <div class="s109-end-in">
        <p class="s109-end-mark">Hết bản tin</p>
        <?php echo s109_foot_columns(); ?>
        <?php echo s109_nav('legal', 's109-end-law', 'Chính sách'); ?>
        <div class="s109-end-say">
            <p><?php echo esc_html(S109_SITE['about']); ?></p>
            <p>Bàn tin này không phải cơ quan báo chí và không thuộc ban tổ chức giải hay câu lạc bộ nào.</p>
            <p><?php echo esc_html(S109_SITE['brand'] . ' / ' . s109_time('Y')); ?></p>
        </div>
    </div>
</footer>
