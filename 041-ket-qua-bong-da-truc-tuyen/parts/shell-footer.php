<?php
defined('ABSPATH') || exit;
?>
<footer class="s103-fillin-end">
    <div class="s103-signs"><?php echo s103_foot_columns(); ?></div>
    <div class="s103-fillin-note">
        <p><strong><?php echo esc_html(S103_SITE['brand']); ?>.</strong> <?php echo esc_html(S103_SITE['about']); ?></p>
        <p>Đây là trang tra cứu độc lập, không phải văn bản của ban tổ chức giải, trọng tài hay câu lạc bộ nào.</p>
    </div>
    <div class="s103-fillin-law">
        <?php echo s103_nav('legal', 's103-law', 'Chính sách'); ?>
        <span><?php echo esc_html(S103_SITE['brand'] . ', ' . s103_time('Y')); ?></span>
    </div>
</footer>
