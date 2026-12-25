<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(KNI_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kni_seo_text('extra', 'short')); ?>
        <?php echo kni_mk_extra_tabs(kni_mk_next(24, 60)); ?>
        <?php echo kni_intro('extra'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
