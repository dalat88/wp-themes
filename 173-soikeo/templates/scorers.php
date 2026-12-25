<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array(SKB_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skb_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skb_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skb-slab" data-tabs>
            <div class="skb-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skb-valuations-all-tab" aria-controls="skb-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skb-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="skb-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skb-slab-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skb-valuations-all" aria-labelledby="skb-valuations-all-tab"><?php echo skb_mk_scorers_table(skb_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skb-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="skb-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skb_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skb_intro('scorers'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
