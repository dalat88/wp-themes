<?php
defined('ABSPATH') || exit;

$view = s189_view();
$post = get_post();
?>
<div class="s189-outer s189-document s189-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s189_page_head($view['title'], $view['lead']); ?>
    <div class="s189-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s189_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s189-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
