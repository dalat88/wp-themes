<?php
defined('ABSPATH') || exit;

$view = s276_view();
$post = get_post();
?>
<div class="s276-casing s276-folio s276-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s276_page_head($view['title'], $view['lead']); ?>
    <div class="s276-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s276_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s276-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
