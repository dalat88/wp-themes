<?php
defined('ABSPATH') || exit;
$gocu_menu = gocu_menu('main');
$gocu_now = $gocu_menu[0] ?? array('kids' => array());
foreach ($gocu_menu as $gocu_item) {
    if ($gocu_item['here'] || array_filter(array_column($gocu_item['kids'], 'here'))) {
        $gocu_now = $gocu_item;
        break;
    }
}
$gocu_here = array_filter($gocu_now['kids'], fn ($kid) => $kid['here']);
$gocu_path = gocu_menu_path(home_url(gocu_request_path()));
$gocu_exact = array_filter($gocu_here, fn ($kid) => gocu_menu_path($kid['url']) === $gocu_path);
$gocu_lit = key($gocu_exact ?: $gocu_here);
?>
<header class="gocu-high">
    <div class="gocu-high-inner">
        <?php echo gocu_shell_toggle() . gocu_logo('gocu-high-trademark'); ?>
        <nav class="gocu-sections" aria-label="Menu chính">
            <?php foreach ($gocu_menu as $gocu_item) : ?>
                <a href="<?php echo esc_url($gocu_item['url']); ?>"<?php echo $gocu_item === $gocu_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gocu_menu_icon($gocu_item['url']); ?><span><?php echo esc_html($gocu_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gocu_shell_find() . gocu_shell_tools(); ?>
    </div>
</header>
<?php if ($gocu_now['kids']) : ?>
    <nav class="gocu-lower" aria-label="<?php echo esc_attr($gocu_now['label'] ?? 'Liên kết'); ?>">
        <div class="gocu-lower-inner">
            <?php foreach ($gocu_now['kids'] as $gocu_key => $gocu_kid) : ?>
                <a href="<?php echo esc_url($gocu_kid['url']); ?>"<?php echo $gocu_key === $gocu_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gocu_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gocu_shell_rail();
