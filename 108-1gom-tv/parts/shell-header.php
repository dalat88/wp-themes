<?php
defined('ABSPATH') || exit;
$gotv_menu = gotv_menu('main');
$gotv_now = $gotv_menu[0] ?? array('kids' => array());
foreach ($gotv_menu as $gotv_item) {
    if ($gotv_item['here'] || array_filter(array_column($gotv_item['kids'], 'here'))) {
        $gotv_now = $gotv_item;
        break;
    }
}
$gotv_here = array_filter($gotv_now['kids'], fn ($kid) => $kid['here']);
$gotv_path = gotv_menu_path(home_url(gotv_request_path()));
$gotv_exact = array_filter($gotv_here, fn ($kid) => gotv_menu_path($kid['url']) === $gotv_path);
$gotv_lit = key($gotv_exact ?: $gotv_here);
?>
<header class="gotv-upper">
    <div class="gotv-upper-within">
        <?php echo gotv_shell_toggle() . gotv_logo('gotv-upper-symbol'); ?>
        <nav class="gotv-sections" aria-label="Menu chính">
            <?php foreach ($gotv_menu as $gotv_item) : ?>
                <a href="<?php echo esc_url($gotv_item['url']); ?>"<?php echo $gotv_item === $gotv_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gotv_menu_icon($gotv_item['url']); ?><span><?php echo esc_html($gotv_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gotv_shell_find() . gotv_shell_tools(); ?>
    </div>
</header>
<?php if ($gotv_now['kids']) : ?>
    <nav class="gotv-below" aria-label="<?php echo esc_attr($gotv_now['label'] ?? 'Liên kết'); ?>">
        <div class="gotv-below-within">
            <?php foreach ($gotv_now['kids'] as $gotv_key => $gotv_kid) : ?>
                <a href="<?php echo esc_url($gotv_kid['url']); ?>"<?php echo $gotv_key === $gotv_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gotv_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gotv_shell_rail();
