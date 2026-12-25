<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array(CCP_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ccp_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ccp_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ccp-section" data-tabs>
            <div class="ccp-tabholder" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ccp-tariff-all-tab" aria-controls="ccp-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ccp-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="ccp-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ccp-section-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ccp-tariff-all" aria-labelledby="ccp-tariff-all-tab"><?php echo ccp_mk_scorers_table(ccp_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ccp-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="ccp-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ccp_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ccp_intro('scorers'); ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
