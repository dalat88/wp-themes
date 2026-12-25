<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array(NCH_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], nch_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(nch_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="nch-sheet" data-tabs>
            <div class="nch-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="nch-bazaar-all-tab" aria-controls="nch-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="nch-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="nch-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="nch-sheet-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="nch-bazaar-all" aria-labelledby="nch-bazaar-all-tab"><?php echo nch_mk_scorers_table(nch_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="nch-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="nch-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo nch_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo nch_intro('scorers'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
