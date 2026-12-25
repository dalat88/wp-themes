<?php
defined('ABSPATH') || exit;

$view = s242_view();
$post = get_post();
?>
<div class="s242-envelope s242-folio s242-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s242_page_head($view['title'], $view['lead']); ?>
    <div class="s242-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s242_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s242-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
