<?php
defined('ABSPATH') || exit;
$gohu_menu = gohu_menu('main');
$gohu_now = $gohu_menu[0] ?? array('kids' => array());
foreach ($gohu_menu as $gohu_item) {
    if ($gohu_item['here'] || array_filter(array_column($gohu_item['kids'], 'here'))) {
        $gohu_now = $gohu_item;
        break;
    }
}
$gohu_here = array_filter($gohu_now['kids'], fn ($kid) => $kid['here']);
$gohu_path = gohu_menu_path(home_url(gohu_request_path()));
$gohu_exact = array_filter($gohu_here, fn ($kid) => gohu_menu_path($kid['url']) === $gohu_path);
$gohu_lit = key($gohu_exact ?: $gohu_here);
?>
<header class="gohu-summit">
    <div class="gohu-summit-inlay">
        <?php echo gohu_shell_toggle() . gohu_logo('gohu-summit-trademark'); ?>
        <nav class="gohu-sections" aria-label="Menu chính">
            <?php foreach ($gohu_menu as $gohu_item) : ?>
                <a href="<?php echo esc_url($gohu_item['url']); ?>"<?php echo $gohu_item === $gohu_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gohu_menu_icon($gohu_item['url']); ?><span><?php echo esc_html($gohu_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gohu_shell_find() . gohu_shell_tools(); ?>
    </div>
</header>
<?php if ($gohu_now['kids']) : ?>
    <nav class="gohu-lower" aria-label="<?php echo esc_attr($gohu_now['label'] ?? 'Liên kết'); ?>">
        <div class="gohu-lower-inlay">
            <?php foreach ($gohu_now['kids'] as $gohu_key => $gohu_kid) : ?>
                <a href="<?php echo esc_url($gohu_kid['url']); ?>"<?php echo $gohu_key === $gohu_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gohu_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gohu_shell_rail();
