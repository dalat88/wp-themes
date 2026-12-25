<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array(KNA_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kna_seo_text('extra', 'short')); ?>
        <?php echo kna_mk_extra_tabs(kna_mk_next(24, 60)); ?>
        <?php echo kna_intro('extra'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
