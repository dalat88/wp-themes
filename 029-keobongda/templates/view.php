<?php
defined('ABSPATH') || exit;

$view = s230_view();
$post = get_post();
?>
<div class="s230-holder s230-document s230-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s230_page_head($view['title'], $view['lead']); ?>
    <div class="s230-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s230_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s230-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
