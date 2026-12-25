<?php
defined('ABSPATH') || exit;

$view = s194_view();
$post = get_post();
?>
<div class="s194-holder s194-canvas s194-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s194_page_head($view['title'], $view['lead']); ?>
    <div class="s194-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s194_tail') && trim($post->post_content) !== '') : ?>
        <div class="s194-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
