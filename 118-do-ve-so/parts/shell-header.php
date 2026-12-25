<?php
defined('ABSPATH') || exit;
?>
<header class="s169-counter">
    <div class="s169-casing s169-counter-in">
        <?php echo s169_nav('top', 's169-counter-links', 'Liên kết phụ'); ?>
        <?php echo s169_brand(); ?>
        <form class="s169-counter-find" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label><span class="s169-sr">Tìm bài hướng dẫn</span><input type="search" name="s" placeholder="Tìm bài hướng dẫn" required></label>
            <button type="submit" aria-label="Tìm"><?php echo s169_icon('search', 18); ?></button>
        </form>
        <?php echo s169_menu_button('s169-menulist'); ?>
    </div>
    <div class="s169-counter-panel" id="s169-menulist">
        <?php echo s169_nav('main', 's169-counter-menu', 'Menu chính'); ?>
    </div>
</header>
