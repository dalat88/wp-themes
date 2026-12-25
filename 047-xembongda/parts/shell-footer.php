<?php
defined('ABSPATH') || exit;
?>
<footer class="s242-counter">
    <div class="s242-counter-in">
        <?php echo s242_brand(); ?>
        <p class="s242-counter-say"><?php echo esc_html(S242_SITE['about']); ?></p>
        <div class="s242-counter-doors"><?php echo s242_foot_columns(); ?></div>
        <p class="s242-counter-rule">Quầy này không bán vé vào sân và không phát sóng. Trang làm riêng, không thuộc ban tổ chức giải hay câu lạc bộ nào. <?php echo esc_html(s242_time('Y')); ?></p>
        <?php echo s242_nav('legal', 's242-counter-legal', 'Chính sách'); ?>
    </div>
</footer>
