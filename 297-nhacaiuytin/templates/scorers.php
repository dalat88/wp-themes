<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ncu_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ncu-block" data-tabs>
            <div class="ncu-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ncu-pricelist-all-tab" aria-controls="ncu-pricelist-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ncu-pricelist-lg<?php echo (int) $id; ?>-tab" aria-controls="ncu-pricelist-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ncu-block-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ncu-pricelist-all" aria-labelledby="ncu-pricelist-all-tab"><?php echo ncu_mk_scorers_table(ncu_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ncu-pricelist-lg<?php echo (int) $id; ?>" aria-labelledby="ncu-pricelist-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ncu_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ncu_intro('scorers'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
