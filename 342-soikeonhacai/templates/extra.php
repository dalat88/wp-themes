<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
get_header();
?>
<div class="skn-outer skn-mesh">
    <div class="skn-listfeed">
        <?php echo skn_page_top(array(array(SKN_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skn_seo_text('extra', 'short')); ?>
        <?php echo skn_mk_extra_tabs(skn_mk_next(24, 60)); ?>
        <?php echo skn_intro('extra'); ?>
    </div>
    <aside class="skn-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
