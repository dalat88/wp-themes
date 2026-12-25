<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-outer ncu-mesh">
    <div class="ncu-listfeed">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('extra', 'short')); ?>
        <?php echo ncu_mk_extra_tabs(ncu_mk_next(24, 60)); ?>
        <?php echo ncu_intro('extra'); ?>
    </div>
    <aside class="ncu-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
