<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-casing nct-matrix">
    <div class="nct-roll">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('extra', 'short')); ?>
        <?php echo nct_mk_extra_tabs(nct_mk_next(24, 60)); ?>
        <?php echo nct_intro('extra'); ?>
    </div>
    <aside class="nct-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
