<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="ccb-ending">
    <p class="ccb-ending-stripe">Trang không nhận cược và không dẫn tới nơi nhận cược · 18+</p>
    <div class="ccb-ending-inlay">
        <div class="ccb-ending-strand">
            <div class="ccb-ending-emblem"><?php echo ccb_logo( 'ccb-ending-crestmark' ); ?><p><?php echo esc_html( ccb_design( 'footer_about' ) ); ?></p><?php echo ccb_shell_social(); ?></div>
            <div class="ccb-ending-stacks"><?php echo ccb_shell_foot_cols(); ?></div>
        </div>
        <?php echo ccb_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ccb_shell_tabbar( array( 'home' => 'Sổ tay', 'odds' => 'Tỷ lệ', 'live' => 'Tỷ số', 'news' => 'Bài học' ) );
