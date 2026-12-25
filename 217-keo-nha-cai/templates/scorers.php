<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array(KNK_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], knk_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(knk_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="knk-sheet" data-tabs>
            <div class="knk-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="knk-valuations-all-tab" aria-controls="knk-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="knk-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="knk-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="knk-sheet-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="knk-valuations-all" aria-labelledby="knk-valuations-all-tab"><?php echo knk_mk_scorers_table(knk_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="knk-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="knk-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo knk_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo knk_intro('scorers'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
