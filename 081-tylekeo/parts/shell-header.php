<?php
defined('ABSPATH') || exit;
?>
<header class="tlk-summit">
    <div class="tlk-summit-inner">
        <?php echo tlk_shell_toggle(); ?>
        <div class="tlk-summit-left"><span><?php echo esc_html(tlk_date_label(tlk_today())); ?></span><nav class="tlk-summit-shortcuts" aria-label="Liên kết nhanh"><?php echo tlk_menu_links('top'); ?></nav></div>
        <?php echo tlk_logo('tlk-summit-crestmark'); ?>
        <div class="tlk-summit-right"><?php echo tlk_shell_find() . tlk_shell_tools(); ?></div>
    </div>
</header>
<div class="tlk-rule"><?php echo tlk_shell_nav(); ?></div>
<?php
echo tlk_shell_rail();
