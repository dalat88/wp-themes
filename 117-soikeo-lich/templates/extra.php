<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array(SKLI_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skli_seo_text('extra', 'short')); ?>
        <?php echo skli_mk_extra_tabs(skli_mk_next(24, 60)); ?>
        <?php echo skli_intro('extra'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
