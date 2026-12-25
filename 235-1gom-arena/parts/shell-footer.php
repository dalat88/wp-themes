<?php
defined('ABSPATH') || exit;
?>
<footer class="goar-bedrock">
    <div class="goar-bedrock-inward">
        <div class="goar-bedrock-columns"><?php echo goar_shell_foot_cols(); ?></div>
        <div class="goar-bedrock-identity"><?php echo goar_logo('goar-bedrock-emblem'); ?><p><?php echo esc_html(goar_design('footer_about')); ?></p><?php echo goar_shell_social(); ?></div>
        <?php echo goar_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo goar_shell_tabbar(array('live' => 'Tỷ số', 'lottery' => 'Xổ số', 'esports' => 'Esports', 'stream' => 'Trực tiếp'));
