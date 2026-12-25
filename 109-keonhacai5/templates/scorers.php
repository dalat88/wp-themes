<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array(KNM_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], knm_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(knm_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="knm-section" data-tabs>
            <div class="knm-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="knm-figures-all-tab" aria-controls="knm-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="knm-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="knm-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="knm-section-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="knm-figures-all" aria-labelledby="knm-figures-all-tab"><?php echo knm_mk_scorers_table(knm_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="knm-figures-lg<?php echo (int) $id; ?>" aria-labelledby="knm-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo knm_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo knm_intro('scorers'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
