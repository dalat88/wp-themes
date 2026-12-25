<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(KBL_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kbl_seo_text('extra', 'short')); ?>
        <?php echo kbl_mk_extra_tabs(kbl_mk_next(24, 60)); ?>
        <?php echo kbl_intro('extra'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
