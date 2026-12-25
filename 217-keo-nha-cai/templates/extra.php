<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array(KNK_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], knk_seo_text('extra', 'short')); ?>
        <?php echo knk_mk_extra_tabs(knk_mk_next(24, 60)); ?>
        <?php echo knk_intro('extra'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
