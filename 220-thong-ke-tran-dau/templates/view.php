<?php
defined('ABSPATH') || exit;

$view = s126_view();
$post = get_post();
?>
<div class="s126-holder s126-sheetpage s126-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s126_page_head($view['title'], $view['lead']); ?>
    <div class="s126-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s126_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s126-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
