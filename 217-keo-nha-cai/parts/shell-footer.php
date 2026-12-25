<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="knk-basement">
    <div class="knk-basement-inward">
        <div class="knk-basement-sign"><?php echo knk_logo( 'knk-basement-crestmark' ); ?><p><?php echo esc_html( knk_design( 'footer_about' ) ); ?></p><nav class="knk-basement-quick" aria-label="Liên kết nhanh"><?php echo knk_menu_links( 'top' ); ?></nav></div>
        <div class="knk-basement-colset"><?php echo knk_shell_foot_cols(); ?></div>
        <?php echo knk_shell_social() . knk_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo knk_shell_tabbar( array( 'home' => 'Bảng kèo', 'inplay' => 'Đang đá', 'moves' => 'Lên xuống', 'live' => 'Tỷ số' ) );
