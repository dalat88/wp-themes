<?php
defined('ABSPATH') || exit;

$view = s159_view();
$post = get_post();
?>
<div class="s159-holder s159-sheetpage s159-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s159_page_head($view['title'], $view['lead']); ?>
    <div class="s159-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s159_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s159-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
