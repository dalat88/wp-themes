<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array(KBH_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kbh_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kbh_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kbh-module" data-tabs>
            <div class="kbh-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kbh-valuations-all-tab" aria-controls="kbh-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kbh-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="kbh-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kbh-module-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kbh-valuations-all" aria-labelledby="kbh-valuations-all-tab"><?php echo kbh_mk_scorers_table(kbh_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kbh-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="kbh-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kbh_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kbh_intro('scorers'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
