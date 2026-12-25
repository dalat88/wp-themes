<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('extra', 'short')); ?>
        <?php echo skdc_mk_extra_tabs(skdc_mk_next(24, 60)); ?>
        <?php echo skdc_intro('extra'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
