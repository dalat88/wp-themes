<?php
defined('ABSPATH') || exit;

$view = s103_view();
$post = get_post();
?>
<div class="s103-container s103-sheetpage s103-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s103_page_head($view['title'], $view['lead']); ?>
    <div class="s103-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s103_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s103-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
