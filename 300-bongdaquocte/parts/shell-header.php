<?php
defined('ABSPATH') || exit;
?>
<header class="s258-desk">
    <div class="s258-desk-in">
        <?php echo s258_brand(); ?>
        <?php echo s258_menu_button('s258-dropdown'); ?>
        <div class="s258-desk-menu" id="s258-dropdown">
            <?php echo s258_nav('main', 's258-desk-main', 'Menu chính'); ?>
            <?php echo s258_nav('top', 's258-desk-more', 'Liên kết phụ'); ?>
        </div>
    </div>
    <div class="s258-ruler" aria-hidden="true">
        <svg viewBox="0 0 1200 16" preserveAspectRatio="none"><path vector-effect="non-scaling-stroke" d="M25 0v16M75 0v9M125 0v9M175 0v9M225 0v9M275 0v9M325 0v16M375 0v9M425 0v9M475 0v9M525 0v9M575 0v9M625 0v16M675 0v9M725 0v9M775 0v9M825 0v9M875 0v9M925 0v16M975 0v9M1025 0v9M1075 0v9M1125 0v9M1175 0v9"/><path class="s258-ruler-now" data-ruler vector-effect="non-scaling-stroke" transform="translate(<?php echo esc_attr((string) round(25 + 50 * (s258_time('G') + s258_time('i') / 60))); ?> 0)" d="M0 0v16"/></svg>
        <ol><?php echo '<li>' . implode('</li><li>', range(0, 23)) . '</li>'; ?></ol>
    </div>
</header>
