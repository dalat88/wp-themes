<?php
defined('ABSPATH') || exit;

$view = s228_view();
$post = get_post();
?>
<div class="s228-shellbox s228-document s228-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s228_page_head($view['title'], $view['lead']); ?>
    <div class="s228-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s228_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s228-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
