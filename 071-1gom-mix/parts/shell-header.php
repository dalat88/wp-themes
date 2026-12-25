<?php
defined('ABSPATH') || exit;
$gomx_menu = gomx_menu('main');
$gomx_now = $gomx_menu[0] ?? array('kids' => array());
foreach ($gomx_menu as $gomx_item) {
    if ($gomx_item['here'] || array_filter(array_column($gomx_item['kids'], 'here'))) {
        $gomx_now = $gomx_item;
        break;
    }
}
$gomx_here = array_filter($gomx_now['kids'], fn ($kid) => $kid['here']);
$gomx_path = gomx_menu_path(home_url(gomx_request_path()));
$gomx_exact = array_filter($gomx_here, fn ($kid) => gomx_menu_path($kid['url']) === $gomx_path);
$gomx_lit = key($gomx_exact ?: $gomx_here);
?>
<header class="gomx-apex">
    <div class="gomx-apex-inset">
        <?php echo gomx_shell_toggle() . gomx_logo('gomx-apex-trademark'); ?>
        <nav class="gomx-sections" aria-label="Menu chính">
            <?php foreach ($gomx_menu as $gomx_item) : ?>
                <a href="<?php echo esc_url($gomx_item['url']); ?>"<?php echo $gomx_item === $gomx_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gomx_menu_icon($gomx_item['url']); ?><span><?php echo esc_html($gomx_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gomx_shell_find() . gomx_shell_tools(); ?>
    </div>
</header>
<?php if ($gomx_now['kids']) : ?>
    <nav class="gomx-under" aria-label="<?php echo esc_attr($gomx_now['label'] ?? 'Liên kết'); ?>">
        <div class="gomx-under-inset">
            <?php foreach ($gomx_now['kids'] as $gomx_key => $gomx_kid) : ?>
                <a href="<?php echo esc_url($gomx_kid['url']); ?>"<?php echo $gomx_key === $gomx_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gomx_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gomx_shell_rail();
