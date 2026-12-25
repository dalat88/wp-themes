<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array(SKLV_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], sklv_seo_text('extra', 'short')); ?>
        <?php echo sklv_mk_extra_tabs(sklv_mk_next(24, 60)); ?>
        <?php echo sklv_intro('extra'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
