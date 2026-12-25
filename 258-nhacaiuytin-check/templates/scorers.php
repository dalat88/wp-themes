<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ncc_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ncc-pane" data-tabs>
            <div class="ncc-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ncc-trading-all-tab" aria-controls="ncc-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ncc-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="ncc-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ncc-pane-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ncc-trading-all" aria-labelledby="ncc-trading-all-tab"><?php echo ncc_mk_scorers_table(ncc_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ncc-trading-lg<?php echo (int) $id; ?>" aria-labelledby="ncc-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ncc_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ncc_intro('scorers'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
