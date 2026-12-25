<?php
defined('ABSPATH') || exit;
$gom_menu = gom_menu('main');
$gom_now = $gom_menu[0] ?? array('kids' => array());
foreach ($gom_menu as $gom_item) {
    if ($gom_item['here'] || array_filter(array_column($gom_item['kids'], 'here'))) {
        $gom_now = $gom_item;
        break;
    }
}
$gom_here = array_filter($gom_now['kids'], fn ($kid) => $kid['here']);
$gom_path = gom_menu_path(home_url(gom_request_path()));
$gom_exact = array_filter($gom_here, fn ($kid) => gom_menu_path($kid['url']) === $gom_path);
$gom_lit = key($gom_exact ?: $gom_here);
?>
<header class="gom-apex">
    <div class="gom-apex-inset">
        <?php echo gom_shell_toggle() . gom_logo('gom-apex-trademark'); ?>
        <nav class="gom-sections" aria-label="Menu chính">
            <?php foreach ($gom_menu as $gom_item) : ?>
                <a href="<?php echo esc_url($gom_item['url']); ?>"<?php echo $gom_item === $gom_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gom_menu_icon($gom_item['url']); ?><span><?php echo esc_html($gom_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gom_shell_find() . gom_shell_tools(); ?>
    </div>
</header>
<?php if ($gom_now['kids']) : ?>
    <nav class="gom-under" aria-label="<?php echo esc_attr($gom_now['label'] ?? 'Liên kết'); ?>">
        <div class="gom-under-inset">
            <?php foreach ($gom_now['kids'] as $gom_key => $gom_kid) : ?>
                <a href="<?php echo esc_url($gom_kid['url']); ?>"<?php echo $gom_key === $gom_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gom_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gom_shell_rail();
