<?php
defined('ABSPATH') || exit;

$view = s294_view();
$post = get_post();
?>
<div class="s294-holder s294-sheetpage s294-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s294_page_head($view['title'], $view['lead']); ?>
    <div class="s294-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s294_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s294-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
