<?php
defined('ABSPATH') || exit;

$view = s233_view();
$post = get_post();
?>
<div class="s233-casing s233-sheetpage s233-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s233_page_head($view['title'], $view['lead']); ?>
    <div class="s233-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s233_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s233-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
