<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array(KBH_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kbh_seo_text('extra', 'short')); ?>
        <?php echo kbh_mk_extra_tabs(kbh_mk_next(24, 60)); ?>
        <?php echo kbh_intro('extra'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
