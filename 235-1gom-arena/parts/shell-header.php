<?php
defined('ABSPATH') || exit;
$goar_menu = goar_menu('main');
$goar_now = $goar_menu[0] ?? array('kids' => array());
foreach ($goar_menu as $goar_item) {
    if ($goar_item['here'] || array_filter(array_column($goar_item['kids'], 'here'))) {
        $goar_now = $goar_item;
        break;
    }
}
$goar_here = array_filter($goar_now['kids'], fn ($kid) => $kid['here']);
$goar_path = goar_menu_path(home_url(goar_request_path()));
$goar_exact = array_filter($goar_here, fn ($kid) => goar_menu_path($kid['url']) === $goar_path);
$goar_lit = key($goar_exact ?: $goar_here);
?>
<header class="goar-summit">
    <div class="goar-summit-inward">
        <?php echo goar_shell_toggle() . goar_logo('goar-summit-emblem'); ?>
        <nav class="goar-sections" aria-label="Menu chính">
            <?php foreach ($goar_menu as $goar_item) : ?>
                <a href="<?php echo esc_url($goar_item['url']); ?>"<?php echo $goar_item === $goar_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo goar_menu_icon($goar_item['url']); ?><span><?php echo esc_html($goar_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo goar_shell_find() . goar_shell_tools(); ?>
    </div>
</header>
<?php if ($goar_now['kids']) : ?>
    <nav class="goar-lower" aria-label="<?php echo esc_attr($goar_now['label'] ?? 'Liên kết'); ?>">
        <div class="goar-lower-inward">
            <?php foreach ($goar_now['kids'] as $goar_key => $goar_kid) : ?>
                <a href="<?php echo esc_url($goar_kid['url']); ?>"<?php echo $goar_key === $goar_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($goar_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo goar_shell_rail();
