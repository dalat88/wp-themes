<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tlk_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tlk-tray" data-tabs>
            <div class="tlk-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tlk-figures-all-tab" aria-controls="tlk-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tlk-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="tlk-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tlk-tray-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tlk-figures-all" aria-labelledby="tlk-figures-all-tab"><?php echo tlk_mk_scorers_table(tlk_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tlk-figures-lg<?php echo (int) $id; ?>" aria-labelledby="tlk-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tlk_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tlk_intro('scorers'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
