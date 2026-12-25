<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(bds_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="bds-pane" data-tabs>
            <div class="bds-tabholder" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="bds-figures-all-tab" aria-controls="bds-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="bds-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="bds-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="bds-pane-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="bds-figures-all" aria-labelledby="bds-figures-all-tab"><?php echo bds_mk_scorers_table(bds_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="bds-figures-lg<?php echo (int) $id; ?>" aria-labelledby="bds-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo bds_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo bds_intro('scorers'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
