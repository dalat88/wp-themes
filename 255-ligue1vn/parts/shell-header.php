<?php
defined('ABSPATH') || exit;
?>
<header class="s267-front">
    <div class="s267-front-sign">
        <div class="s267-holder s267-front-in">
            <?php echo s267_brand('s267-baker'); ?>
            <?php echo s267_menu_button('s267-choices'); ?>
            <div class="s267-front-menu" id="s267-choices">
                <?php echo s267_nav('main', 's267-front-main', 'Menu chính'); ?>
                <?php echo s267_nav('top', 's267-front-top', 'Liên kết phụ'); ?>
            </div>
        </div>
    </div>
    <div class="s267-awning"></div>
</header>
