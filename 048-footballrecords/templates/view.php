<?php
defined('ABSPATH') || exit;

$view = s288_view();
$post = get_post();
?>
<div class="s288-shellbox s288-sheetpage s288-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s288_page_head($view['title'], $view['lead']); ?>
    <div class="s288-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s288_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s288-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
