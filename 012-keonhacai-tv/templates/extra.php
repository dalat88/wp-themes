<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('extra', 'short')); ?>
        <?php echo knt_mk_extra_tabs(knt_mk_next(24, 60)); ?>
        <?php echo knt_intro('extra'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
