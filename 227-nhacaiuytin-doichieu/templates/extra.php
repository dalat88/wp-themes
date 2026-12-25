<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(UTDC_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utdc_seo_text('extra', 'short')); ?>
        <?php echo utdc_mk_extra_tabs(utdc_mk_next(24, 60)); ?>
        <?php echo utdc_intro('extra'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
