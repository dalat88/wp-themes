<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kni-plinth">
    <div class="kni-plinth-within">
        <div class="kni-plinth-emblem"><?php echo kni_logo( 'kni-plinth-trademark' ); ?><p><?php echo esc_html( kni_design( 'footer_about' ) ); ?></p></div>
        <div class="kni-plinth-pillars"><?php echo kni_shell_foot_cols(); ?></div>
        <?php echo kni_shell_social() . kni_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kni_shell_tabbar( array( 'home' => 'Năm ngày', 'odds' => 'Từng ngày', 'fixtures' => 'Lịch', 'live' => 'Tỷ số' ) );
