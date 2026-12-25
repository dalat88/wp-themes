<?php
defined('ABSPATH') || exit;
?>
<footer class="s169-sole">
    <div class="s169-slip-paper">
        <?php echo s169_brand(); ?>
        <p class="s169-sole-about"><?php echo esc_html(S169_SITE['about']); ?></p>
        <div class="s169-sole-cols"><?php echo s169_foot_columns(); ?></div>
        <?php echo s169_nav('legal', 's169-rules', 'Chính sách'); ?>
        <p class="s169-sole-end">Quầy tra cứu này độc lập với các công ty xổ số kiến thiết, không bán vé và không trả thưởng. <?php echo esc_html(S169_SITE['brand'] . ', ' . s169_time('Y')); ?>.</p>
    </div>
</footer>
