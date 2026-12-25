<?php
defined('ABSPATH') || exit;
?>
<footer class="ft-sole">
    <div class="ft-sole-inset">
        <div class="ft-sole-identity"><?php echo ft_logo('ft-sole-logotype'); ?><p><?php echo esc_html(ft_design('footer_about')); ?></p></div>
        <div class="ft-sole-rows"><?php echo ft_shell_foot_cols(); ?></div>
        <?php echo ft_shell_social() . ft_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ft_shell_tabbar(array('live' => 'Tỷ số', 'fixtures' => 'Lịch', 'results' => 'Kết quả', 'standings' => 'BXH'));
