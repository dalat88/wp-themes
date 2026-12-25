<?php
defined('ABSPATH') || exit;
$goxs_menu = goxs_menu('main');
$goxs_now = $goxs_menu[0] ?? array('kids' => array());
foreach ($goxs_menu as $goxs_item) {
    if ($goxs_item['here'] || array_filter(array_column($goxs_item['kids'], 'here'))) {
        $goxs_now = $goxs_item;
        break;
    }
}
$goxs_here = array_filter($goxs_now['kids'], fn ($kid) => $kid['here']);
$goxs_path = goxs_menu_path(home_url(goxs_request_path()));
$goxs_exact = array_filter($goxs_here, fn ($kid) => goxs_menu_path($kid['url']) === $goxs_path);
$goxs_lit = key($goxs_exact ?: $goxs_here);
?>
<header class="goxs-summit">
    <div class="goxs-summit-inward">
        <?php echo goxs_shell_toggle() . goxs_logo('goxs-summit-symbol'); ?>
        <nav class="goxs-sections" aria-label="Menu chính">
            <?php foreach ($goxs_menu as $goxs_item) : ?>
                <a href="<?php echo esc_url($goxs_item['url']); ?>"<?php echo $goxs_item === $goxs_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo goxs_menu_icon($goxs_item['url']); ?><span><?php echo esc_html($goxs_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo goxs_shell_find() . goxs_shell_tools(); ?>
    </div>
</header>
<?php if ($goxs_now['kids']) : ?>
    <nav class="goxs-minor" aria-label="<?php echo esc_attr($goxs_now['label'] ?? 'Liên kết'); ?>">
        <div class="goxs-minor-inward">
            <?php foreach ($goxs_now['kids'] as $goxs_key => $goxs_kid) : ?>
                <a href="<?php echo esc_url($goxs_kid['url']); ?>"<?php echo $goxs_key === $goxs_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($goxs_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo goxs_shell_rail();
