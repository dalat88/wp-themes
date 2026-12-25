<?php
defined('ABSPATH') || exit;

$path = strtok(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'] ?? '/')), '?');
$tabs = array(array(home_url('/'), 'Đầu trang', 'phone'), array(s107_url('fixtures'), 'Lịch', 'calendar'), array(s107_url('live'), 'Đang đá', 'bolt'), array(s107_url('standings'), 'Bảng', 'table'));
?>
<header class="s107-deck">
    <div class="s107-deck-top">
        <?php echo s107_brand(); ?>
        <p><?php echo esc_html(get_bloginfo('description')); ?></p>
        <a class="s107-deck-read" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>" aria-label="Bài đọc"><?php echo s107_icon('news', 22); ?></a>
    </div>
    <div class="s107-sheet" id="s107-menulist">
        <?php echo s107_nav('main', 's107-sheet-main', 'Menu chính'); ?>
        <?php echo s107_nav('top', 's107-sheet-more', 'Liên kết phụ'); ?>
    </div>
</header>
<i class="s107-case" aria-hidden="true"></i>
<nav class="s107-dock" aria-label="Thanh tab">
    <?php foreach ($tabs as [$url, $name, $icon]) : ?>
        <a class="s107-dock-tab<?php echo $icon === 'bolt' ? ' s107-dock-hot' : ''; ?>" href="<?php echo esc_url($url); ?>"<?php echo wp_parse_url($url, PHP_URL_PATH) === $path ? ' aria-current="page"' : ''; ?>><span><?php echo $icon === 'phone' ? s107_glyph() : s107_icon($icon, 24); ?></span><?php echo esc_html($name); ?></a>
    <?php endforeach; ?>
    <a class="s107-dock-tab s107-dock-read" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>"><span><?php echo s107_icon('news', 24); ?></span>Bài đọc</a>
    <div class="s107-dock-tab s107-dock-menu"><?php echo s107_menu_button('s107-menulist'); ?><b aria-hidden="true">Menu</b></div>
</nav>
