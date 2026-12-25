<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array(SKLV_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], sklv_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(sklv_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="sklv-block" data-tabs>
            <div class="sklv-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="sklv-tariff-all-tab" aria-controls="sklv-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="sklv-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="sklv-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="sklv-block-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="sklv-tariff-all" aria-labelledby="sklv-tariff-all-tab"><?php echo sklv_mk_scorers_table(sklv_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="sklv-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="sklv-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo sklv_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo sklv_intro('scorers'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
