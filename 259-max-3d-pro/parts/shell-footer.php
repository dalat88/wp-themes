<?php
defined('ABSPATH') || exit;
?>
<footer class="s165-shut">
    <div class="s165-container s165-shut-in">
        <div class="s165-shut-mid">
            <?php echo s165_brand(); ?>
            <p><?php echo esc_html(S165_SITE['about']); ?></p>
            <?php echo s165_nav('legal', 's165-terms', 'Chính sách'); ?>
            <small><?php echo esc_html(S165_SITE['brand'] . ' ' . s165_time('Y')); ?>. Vietlott là bên công bố kết quả chính thức và không liên quan tới trang này.</small>
        </div>
        <?php echo s165_foot_columns(); ?>
    </div>
</footer>
