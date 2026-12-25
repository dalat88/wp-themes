<?php
defined('ABSPATH') || exit;
?>
<footer class="s256-plinth">
    <div class="s256-plinth-in">
        <div class="s256-plinth-own">
            <?php echo s256_brand(); ?>
            <p><?php echo esc_html(S256_SITE['about']); ?></p>
            <p>Xưởng tranh do người xem bóng đá tự dựng, không trực thuộc VFF, VPF, đội bóng hay đơn vị truyền hình nào.</p>
        </div>
        <?php echo s256_foot_columns(); ?>
    </div>
    <?php echo s256_nav('legal', 's256-plinth-legal', 'Chính sách'); ?>
</footer>
