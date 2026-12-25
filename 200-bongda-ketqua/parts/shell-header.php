<?php
defined('ABSPATH') || exit;

?>
<header class="bdkq-upper"><?php echo bdkq_shell_toggle() . bdkq_logo('bdkq-upper-symbol') . '<span class="bdkq-edition">Kết quả hôm nay</span>' . bdkq_shell_find() . bdkq_shell_tools(); ?></header>
<div class="bdkq-navbar"><?php echo bdkq_shell_nav(true); ?></div>
<?php
echo bdkq_shell_rail();
