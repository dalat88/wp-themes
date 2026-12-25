<?php
defined('ABSPATH') || exit;

$view = s212_view();
$post = get_post();
?>
<div class="s212-casing s212-sheetpage s212-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s212_page_head($view['title'], $view['lead']); ?>
    <div class="s212-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s212_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s212-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
