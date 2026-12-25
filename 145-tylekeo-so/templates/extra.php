<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(TLS_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tls_seo_text('extra', 'short')); ?>
        <?php echo tls_mk_extra_tabs(tls_mk_next(24, 60)); ?>
        <?php echo tls_intro('extra'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
