<?php
defined('ABSPATH') || exit;

$view = s244_view();
$post = get_post();
?>
<div class="s244-holder s244-document s244-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s244_page_head($view['title'], $view['lead']); ?>
    <div class="s244-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s244_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s244-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
