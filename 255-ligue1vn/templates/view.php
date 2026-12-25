<?php
defined('ABSPATH') || exit;

$view = s267_view();
$post = get_post();
?>
<div class="s267-holder s267-folio s267-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s267_page_head($view['title'], $view['lead']); ?>
    <div class="s267-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s267_tail') && trim($post->post_content) !== '') : ?>
        <div class="s267-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
