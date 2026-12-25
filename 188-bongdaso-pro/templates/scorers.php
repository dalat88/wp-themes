<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(bdp_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="bdp-compartment" data-tabs>
            <div class="bdp-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="bdp-valuations-all-tab" aria-controls="bdp-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="bdp-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="bdp-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="bdp-compartment-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="bdp-valuations-all" aria-labelledby="bdp-valuations-all-tab"><?php echo bdp_mk_scorers_table(bdp_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="bdp-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="bdp-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo bdp_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo bdp_intro('scorers'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
