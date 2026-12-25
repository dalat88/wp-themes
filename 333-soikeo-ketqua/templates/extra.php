<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('extra', 'short')); ?>
        <?php echo skkq_mk_extra_tabs(skkq_mk_next(24, 60)); ?>
        <?php echo skkq_intro('extra'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
