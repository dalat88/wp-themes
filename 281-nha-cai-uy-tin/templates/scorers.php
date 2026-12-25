<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-casing nct-matrix">
    <div class="nct-roll">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(nct_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="nct-tray" data-tabs>
            <div class="nct-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="nct-exchange-all-tab" aria-controls="nct-exchange-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="nct-exchange-lg<?php echo (int) $id; ?>-tab" aria-controls="nct-exchange-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="nct-tray-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="nct-exchange-all" aria-labelledby="nct-exchange-all-tab"><?php echo nct_mk_scorers_table(nct_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="nct-exchange-lg<?php echo (int) $id; ?>" aria-labelledby="nct-exchange-lg<?php echo (int) $id; ?>-tab" hidden><?php echo nct_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo nct_intro('scorers'); ?>
    </div>
    <aside class="nct-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
