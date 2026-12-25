<?php
defined('ABSPATH') || exit;
$goli_menu = goli_menu('main');
$goli_now = $goli_menu[0] ?? array('kids' => array());
foreach ($goli_menu as $goli_item) {
    if ($goli_item['here'] || array_filter(array_column($goli_item['kids'], 'here'))) {
        $goli_now = $goli_item;
        break;
    }
}
$goli_here = array_filter($goli_now['kids'], fn ($kid) => $kid['here']);
$goli_path = goli_menu_path(home_url(goli_request_path()));
$goli_exact = array_filter($goli_here, fn ($kid) => goli_menu_path($kid['url']) === $goli_path);
$goli_lit = key($goli_exact ?: $goli_here);
?>
<header class="goli-high">
    <div class="goli-high-inner">
        <?php echo goli_shell_toggle() . goli_logo('goli-high-logotype'); ?>
        <nav class="goli-sections" aria-label="Menu chính">
            <?php foreach ($goli_menu as $goli_item) : ?>
                <a href="<?php echo esc_url($goli_item['url']); ?>"<?php echo $goli_item === $goli_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo goli_menu_icon($goli_item['url']); ?><span><?php echo esc_html($goli_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo goli_shell_find() . goli_shell_tools(); ?>
    </div>
</header>
<?php if ($goli_now['kids']) : ?>
    <nav class="goli-under" aria-label="<?php echo esc_attr($goli_now['label'] ?? 'Liên kết'); ?>">
        <div class="goli-under-inner">
            <?php foreach ($goli_now['kids'] as $goli_key => $goli_kid) : ?>
                <a href="<?php echo esc_url($goli_kid['url']); ?>"<?php echo $goli_key === $goli_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($goli_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo goli_shell_rail();
