<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ccb_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ccb-pane" data-tabs>
            <div class="ccb-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ccb-figures-all-tab" aria-controls="ccb-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ccb-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="ccb-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ccb-pane-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ccb-figures-all" aria-labelledby="ccb-figures-all-tab"><?php echo ccb_mk_scorers_table(ccb_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ccb-figures-lg<?php echo (int) $id; ?>" aria-labelledby="ccb-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ccb_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ccb_intro('scorers'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
