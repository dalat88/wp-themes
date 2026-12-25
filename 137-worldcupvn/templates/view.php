<?php
defined('ABSPATH') || exit;

$view = s268_view();
$post = get_post();
?>
<div class="s268-casing s268-document s268-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s268_page_head($view['title'], $view['lead']); ?>
    <div class="s268-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s268_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s268-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
