<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('extra', 'short')); ?>
        <?php echo tyl_mk_extra_tabs(tyl_mk_next(24, 60)); ?>
        <?php echo tyl_intro('extra'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
