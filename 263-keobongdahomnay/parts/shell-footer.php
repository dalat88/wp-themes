<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kbh-bedrock">
    <div class="kbh-bedrock-inlay">
        <div class="kbh-bedrock-house"><?php echo kbh_logo( 'kbh-bedrock-badge' ); ?><p><?php echo esc_html( kbh_design( 'footer_about' ) ); ?></p></div>
        <div class="kbh-bedrock-pillars"><?php echo kbh_shell_foot_cols(); ?></div>
        <?php echo kbh_shell_social() . kbh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kbh_shell_tabbar( array( 'home' => 'Hôm nay', 'odds' => 'Kèo', 'inplay' => 'Lúc này', 'fixtures' => 'Lịch' ) );
