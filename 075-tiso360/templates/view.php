<?php
defined('ABSPATH') || exit;

$view = s204_view();
$post = get_post();
?>
<div class="s204-container s204-sheetpage s204-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s204_page_head($view['title'], $view['lead']); ?>
    <div class="s204-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s204_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s204-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
