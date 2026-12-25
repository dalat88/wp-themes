<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array(TLN_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tln_seo_text('extra', 'short')); ?>
        <?php echo tln_mk_extra_tabs(tln_mk_next(24, 60)); ?>
        <?php echo tln_intro('extra'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
