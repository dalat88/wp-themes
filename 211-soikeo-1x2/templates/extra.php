<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(SKMW_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skmw_seo_text('extra', 'short')); ?>
        <?php echo skmw_mk_extra_tabs(skmw_mk_next(24, 60)); ?>
        <?php echo skmw_intro('extra'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
