<?php
defined('ABSPATH') || exit;

$view = s171_view();
$post = get_post();
?>
<div class="s171-outer s171-folio s171-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s171_page_head($view['title'], $view['lead']); ?>
    <div class="s171-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s171_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s171-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
