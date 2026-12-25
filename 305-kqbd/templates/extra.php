<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('extra', 'short')); ?>
        <?php echo kqb_mk_extra_tabs(kqb_mk_next(24, 60)); ?>
        <?php echo kqb_intro('extra'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
