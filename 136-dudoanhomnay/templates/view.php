<?php
defined('ABSPATH') || exit;

$view = s237_view();
$post = get_post();
?>
<div class="s237-outer s237-document s237-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s237_page_head($view['title'], $view['lead']); ?>
    <div class="s237-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s237_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s237-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
