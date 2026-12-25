<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('extra', 'short')); ?>
        <?php echo tsk_mk_extra_tabs(tsk_mk_next(24, 60)); ?>
        <?php echo tsk_intro('extra'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
