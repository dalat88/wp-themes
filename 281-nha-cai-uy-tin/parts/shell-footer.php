<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="nct-bottomline">
    <div class="nct-bottomline-inset">
        <div class="nct-bottomline-strand">
            <div class="nct-bottomline-maker"><?php echo nct_logo( 'nct-bottomline-symbol' ); ?><p><?php echo esc_html( nct_design( 'footer_about' ) ); ?></p><nav class="nct-bottomline-quick" aria-label="Liên kết nhanh"><?php echo nct_menu_links( 'top' ); ?></nav><?php echo nct_shell_social(); ?></div>
            <div class="nct-bottomline-pillars"><?php echo nct_shell_foot_cols(); ?></div>
        </div>
        <?php echo nct_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo nct_shell_tabbar( array( 'home' => 'Hỏi đáp', 'news' => 'Câu hỏi', 'odds' => 'Giá', 'live' => 'Tỷ số' ) );
