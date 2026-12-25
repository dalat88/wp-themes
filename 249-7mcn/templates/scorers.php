<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(MCN_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], mcn_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(mcn_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="mcn-frame" data-tabs>
            <div class="mcn-tabholder" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="mcn-tariff-all-tab" aria-controls="mcn-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="mcn-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="mcn-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="mcn-frame-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="mcn-tariff-all" aria-labelledby="mcn-tariff-all-tab"><?php echo mcn_mk_scorers_table(mcn_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="mcn-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="mcn-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo mcn_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo mcn_intro('scorers'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
