<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(ncb_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="ncb-unit" data-tabs>
            <div class="ncb-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="ncb-pricelist-all-tab" aria-controls="ncb-pricelist-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="ncb-pricelist-lg<?php echo (int) $id; ?>-tab" aria-controls="ncb-pricelist-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="ncb-unit-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="ncb-pricelist-all" aria-labelledby="ncb-pricelist-all-tab"><?php echo ncb_mk_scorers_table(ncb_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="ncb-pricelist-lg<?php echo (int) $id; ?>" aria-labelledby="ncb-pricelist-lg<?php echo (int) $id; ?>-tab" hidden><?php echo ncb_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo ncb_intro('scorers'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
