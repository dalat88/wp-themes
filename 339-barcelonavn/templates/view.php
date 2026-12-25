<?php
defined('ABSPATH') || exit;

$view = s277_view();
$post = get_post();
?>
<div class="s277-holder s277-sheetpage s277-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s277_page_head($view['title'], $view['lead']); ?>
    <div class="s277-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s277_tail') && trim($post->post_content) !== '') : ?>
        <div class="s277-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
