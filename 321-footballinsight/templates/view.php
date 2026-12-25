<?php
defined('ABSPATH') || exit;

$view = s240_view();
$post = get_post();
?>
<div class="s240-outer s240-document s240-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s240_page_head($view['title'], $view['lead']); ?>
    <div class="s240-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s240_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s240-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
