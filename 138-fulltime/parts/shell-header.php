<?php
defined('ABSPATH') || exit;
?>
<header class="ft-summit"><?php echo ft_shell_toggle() . ft_logo('ft-summit-logotype') . ft_shell_nav() . ft_shell_find() . ft_shell_tools(); ?></header>
<div class="ft-second">
    <?php echo ft_shell_leagues(); ?>
    <nav class="ft-second-refs" aria-label="Liên kết nhanh"><?php echo ft_menu_links('top'); ?></nav>
</div>
<?php
echo ft_shell_rail();
