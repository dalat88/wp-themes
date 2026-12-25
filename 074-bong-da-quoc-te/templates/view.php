<?php
defined('ABSPATH') || exit;

$view = s145_view();
$post = get_post();
?>
<div class="s145-holder s145-sheetpage s145-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s145_page_head($view['title'], $view['lead']); ?>
    <div class="s145-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s145_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s145-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
