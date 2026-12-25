<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="ccp-closing">
    <div class="ccp-closing-within">
        <div class="ccp-closing-identity"><?php echo ccp_logo( 'ccp-closing-logotype' ); ?><p><?php echo esc_html( ccp_design( 'footer_about' ) ); ?></p></div>
        <div class="ccp-closing-verticals"><?php echo ccp_shell_foot_cols(); ?></div>
        <?php echo ccp_shell_social() . ccp_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ccp_shell_tabbar( array( 'home' => 'Xác suất', 'odds' => 'Tỷ lệ', 'compare' => 'Biên', 'news' => 'Phân tích' ) );
