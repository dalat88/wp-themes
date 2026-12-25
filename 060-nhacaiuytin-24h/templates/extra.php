<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array(NCH_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], nch_seo_text('extra', 'short')); ?>
        <?php echo nch_mk_extra_tabs(nch_mk_next(24, 60)); ?>
        <?php echo nch_intro('extra'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
