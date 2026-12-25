<?php
defined('ABSPATH') || exit;

$view = s235_view();
$post = get_post();
?>
<div class="s235-outer s235-folio s235-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s235_page_head($view['title'], $view['lead']); ?>
    <div class="s235-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s235_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s235-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
