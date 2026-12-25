<?php
defined('ABSPATH') || exit;
$gokq_menu = gokq_menu('main');
$gokq_now = $gokq_menu[0] ?? array('kids' => array());
foreach ($gokq_menu as $gokq_item) {
    if ($gokq_item['here'] || array_filter(array_column($gokq_item['kids'], 'here'))) {
        $gokq_now = $gokq_item;
        break;
    }
}
$gokq_here = array_filter($gokq_now['kids'], fn ($kid) => $kid['here']);
$gokq_path = gokq_menu_path(home_url(gokq_request_path()));
$gokq_exact = array_filter($gokq_here, fn ($kid) => gokq_menu_path($kid['url']) === $gokq_path);
$gokq_lit = key($gokq_exact ?: $gokq_here);
?>
<header class="gokq-high">
    <div class="gokq-high-inset">
        <?php echo gokq_shell_toggle() . gokq_logo('gokq-high-emblem'); ?>
        <nav class="gokq-sections" aria-label="Menu chính">
            <?php foreach ($gokq_menu as $gokq_item) : ?>
                <a href="<?php echo esc_url($gokq_item['url']); ?>"<?php echo $gokq_item === $gokq_now && !is_front_page() ? ' aria-current="true"' : ''; ?>><?php echo gokq_menu_icon($gokq_item['url']); ?><span><?php echo esc_html($gokq_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php echo gokq_shell_find() . gokq_shell_tools(); ?>
    </div>
</header>
<?php if ($gokq_now['kids']) : ?>
    <nav class="gokq-minor" aria-label="<?php echo esc_attr($gokq_now['label'] ?? 'Liên kết'); ?>">
        <div class="gokq-minor-inset">
            <?php foreach ($gokq_now['kids'] as $gokq_key => $gokq_kid) : ?>
                <a href="<?php echo esc_url($gokq_kid['url']); ?>"<?php echo $gokq_key === $gokq_lit ? ' aria-current="page"' : ''; ?>><?php echo esc_html($gokq_kid['label']); ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
<?php endif; ?>
<?php
echo gokq_shell_rail();
