<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(NWG_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], nwg_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(nwg_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="nwg-shelf" data-tabs>
            <div class="nwg-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="nwg-rates-all-tab" aria-controls="nwg-rates-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="nwg-rates-lg<?php echo (int) $id; ?>-tab" aria-controls="nwg-rates-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="nwg-shelf-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="nwg-rates-all" aria-labelledby="nwg-rates-all-tab"><?php echo nwg_mk_scorers_table(nwg_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="nwg-rates-lg<?php echo (int) $id; ?>" aria-labelledby="nwg-rates-lg<?php echo (int) $id; ?>-tab" hidden><?php echo nwg_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo nwg_intro('scorers'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
