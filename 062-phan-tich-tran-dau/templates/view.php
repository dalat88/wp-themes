<?php
defined('ABSPATH') || exit;

$view = s134_view();
$post = get_post();
?>
<div class="s134-shellbox s134-sheetpage s134-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s134_page_head($view['title'], $view['lead']); ?>
    <div class="s134-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s134_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s134-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
