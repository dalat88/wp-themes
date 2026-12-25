<?php
defined('ABSPATH') || exit;
$gosc_menu = gosc_menu('main');
$gosc_now = $gosc_menu[0] ?? array('kids' => array());
foreach ($gosc_menu as $gosc_item) {
    if ($gosc_item['here'] || array_filter(array_column($gosc_item['kids'], 'here'))) {
        $gosc_now = $gosc_item;
        break;
    }
}
$gosc_here = array_filter($gosc_now['kids'], fn ($kid) => $kid['here']);
$gosc_path = gosc_menu_path(home_url(gosc_request_path()));
$gosc_exact = array_filter($gosc_here, fn ($kid) => gosc_menu_path($kid['url']) === $gosc_path);
$gosc_lit = key($gosc_exact ?: $gosc_here);
?>
<header class="gosc-upper">
    <div class="gosc-upper-inbox">
        <?php echo gosc_shell_toggle() . gosc_logo('gosc-upper-logotype'); ?>
        <nav class="gosc-sections" aria-label="Menu chính">
            <?php foreach ($gosc_menu as $gosc_item) : ?>
                <a href="<?php echo esc_url($gosc_item['url']); ?>"<?php echo $gosc_item === $gosc_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gosc_menu_icon($gosc_item['url']); ?><span><?php echo esc_html($gosc_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gosc_shell_find() . gosc_shell_tools(); ?>
    </div>
</header>
<?php if ($gosc_now['kids']) : ?>
    <nav class="gosc-minor" aria-label="<?php echo esc_attr($gosc_now['label'] ?? 'Liên kết'); ?>">
        <div class="gosc-minor-inbox">
            <?php foreach ($gosc_now['kids'] as $gosc_key => $gosc_kid) : ?>
                <a href="<?php echo esc_url($gosc_kid['url']); ?>"<?php echo $gosc_key === $gosc_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gosc_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gosc_shell_rail();
