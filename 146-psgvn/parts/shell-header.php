<?php
defined('ABSPATH') || exit;
?>
<header class="s279-foyer">
    <?php echo s279_menu_button(); ?>
    <?php echo s279_brand(); ?>
    <a class="s279-foyer-next" href="<?php echo esc_url(s279_url('club-next')); ?>">Lịch diễn</a>
    <div class="s279-curtain" id="s279-navlist">
        <?php echo s279_nav('main', 's279-curtain-nav', 'Menu chính'); ?>
        <?php echo s279_nav('top', 's279-curtain-minor', 'Liên kết phụ'); ?>
    </div>
</header>
