<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array(SKB_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skb_seo_text('extra', 'short')); ?>
        <?php echo skb_mk_extra_tabs(skb_mk_next(24, 60)); ?>
        <?php echo skb_intro('extra'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
