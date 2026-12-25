<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array(TLL_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tll_seo_text('extra', 'short')); ?>
        <?php echo tll_mk_extra_tabs(tll_mk_next(24, 60)); ?>
        <?php echo tll_intro('extra'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
