<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(UTLV_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utlv_seo_text('extra', 'short')); ?>
        <?php echo utlv_mk_extra_tabs(utlv_mk_next(24, 60)); ?>
        <?php echo utlv_intro('extra'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
