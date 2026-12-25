<?php
defined('ABSPATH') || exit;
?>
<header class="s112-crest">
    <div class="s112-crest-first">
        <?php echo s112_brand(); ?>
        <p class="s112-clock"><span><?php echo esc_html(s112_weekday(s112_day()) . ', ' . s112_time('d/m/Y')); ?></span></p>
        <?php echo s112_menu_button(); ?>
    </div>
    <div class="s112-ruler" id="s112-menulist">
        <?php echo s112_nav('main', 's112-ruler-main', 'Menu chính'); ?>
        <?php echo s112_nav('top', 's112-ruler-side', 'Liên kết phụ'); ?>
    </div>
</header>
