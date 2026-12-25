<?php
defined('ABSPATH') || exit;

$view = s149_view();
$post = get_post();
?>
<div class="s149-holder s149-sheetpage s149-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s149_page_head($view['title'], $view['lead']); ?>
    <div class="s149-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s149_tail') && trim($post->post_content) !== '') : ?>
        <div class="s149-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
