<?php
defined('ABSPATH') || exit;
?>
<header class="s145-globe">
    <div class="s145-globe-in">
        <?php echo s145_brand(); ?>
        <nav class="s145-globe-lands" aria-label="Châu lục">
            <?php foreach (s145_lands() as $key => $name) : ?>
                <a class="s145-hue-<?php echo esc_attr($key); ?>" href="<?php echo esc_url(home_url('/#chau-' . $key)); ?>"><?php echo esc_html($name); ?></a>
            <?php endforeach; ?>
        </nav>
        <?php echo s145_menu_button('s145-menubox'); ?>
    </div>
    <div class="s145-worldmap" id="s145-menubox">
        <?php echo s145_nav('main', 's145-worldmap-main', 'Mục chính'); ?>
        <div class="s145-worldmap-side">
            <?php echo s145_nav('top', 's145-worldmap-small', 'Về trang'); ?>
            <?php echo s145_search_form('Tìm bài về bóng đá quốc tế'); ?>
        </div>
    </div>
</header>
