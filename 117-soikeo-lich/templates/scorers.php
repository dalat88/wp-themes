<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array(SKLI_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skli_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skli_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skli-tray" data-tabs>
            <div class="skli-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skli-valuations-all-tab" aria-controls="skli-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skli-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="skli-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skli-tray-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skli-valuations-all" aria-labelledby="skli-valuations-all-tab"><?php echo skli_mk_scorers_table(skli_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skli-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="skli-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skli_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skli_intro('scorers'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
