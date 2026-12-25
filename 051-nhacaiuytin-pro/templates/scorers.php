<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(NCP_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ncp_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ncp_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ncp-pane" data-tabs>
            <div class="ncp-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ncp-pricing-all-tab" aria-controls="ncp-pricing-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ncp-pricing-lg<?php echo (int) $id; ?>-tab" aria-controls="ncp-pricing-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ncp-pane-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ncp-pricing-all" aria-labelledby="ncp-pricing-all-tab"><?php echo ncp_mk_scorers_table(ncp_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ncp-pricing-lg<?php echo (int) $id; ?>" aria-labelledby="ncp-pricing-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ncp_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ncp_intro('scorers'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
