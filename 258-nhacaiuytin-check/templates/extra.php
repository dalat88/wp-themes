<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('extra', 'short')); ?>
        <?php echo ncc_mk_extra_tabs(ncc_mk_next(24, 60)); ?>
        <?php echo ncc_intro('extra'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
