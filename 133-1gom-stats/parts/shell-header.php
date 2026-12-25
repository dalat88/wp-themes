<?php
defined('ABSPATH') || exit;
$gost_menu = gost_menu('main');
$gost_now = $gost_menu[0] ?? array('kids' => array());
foreach ($gost_menu as $gost_item) {
    if ($gost_item['here'] || array_filter(array_column($gost_item['kids'], 'here'))) {
        $gost_now = $gost_item;
        break;
    }
}
$gost_here = array_filter($gost_now['kids'], fn ($kid) => $kid['here']);
$gost_path = gost_menu_path(home_url(gost_request_path()));
$gost_exact = array_filter($gost_here, fn ($kid) => gost_menu_path($kid['url']) === $gost_path);
$gost_lit = key($gost_exact ?: $gost_here);
?>
<header class="gost-apex">
    <div class="gost-apex-inlay">
        <?php echo gost_shell_toggle() . gost_logo('gost-apex-crestmark'); ?>
        <nav class="gost-sections" aria-label="Menu chính">
            <?php foreach ($gost_menu as $gost_item) : ?>
                <a href="<?php echo esc_url($gost_item['url']); ?>"<?php echo $gost_item === $gost_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gost_menu_icon($gost_item['url']); ?><span><?php echo esc_html($gost_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gost_shell_find() . gost_shell_tools(); ?>
    </div>
</header>
<?php if ($gost_now['kids']) : ?>
    <nav class="gost-minor" aria-label="<?php echo esc_attr($gost_now['label'] ?? 'Liên kết'); ?>">
        <div class="gost-minor-inlay">
            <?php foreach ($gost_now['kids'] as $gost_key => $gost_kid) : ?>
                <a href="<?php echo esc_url($gost_kid['url']); ?>"<?php echo $gost_key === $gost_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gost_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gost_shell_rail();
