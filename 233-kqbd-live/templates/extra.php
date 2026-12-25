<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(KQL_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kql_seo_text('extra', 'short')); ?>
        <?php echo kql_mk_extra_tabs(kql_mk_next(24, 60)); ?>
        <?php echo kql_intro('extra'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
