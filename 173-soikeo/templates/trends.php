<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array(SKB_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skb_seo_text('trends', 'short')); ?>
        <section class="skb-slab"><?php echo skb_mk_trends_table(); ?></section>
        <div class="skb-pressure">
            <?php foreach (skb_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skb-slab"><header class="skb-slab-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skb-slab-middle"><ol class="skb-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skb_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skb_intro('trends'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
