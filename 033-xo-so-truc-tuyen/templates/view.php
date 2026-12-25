<?php
defined('ABSPATH') || exit;

$view = s156_view();
$post = get_post();
?>
<div class="s156-casing s156-folio s156-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s156_page_head($view['title'], $view['lead']); ?>
    <div class="s156-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s156_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s156-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
