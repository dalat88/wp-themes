<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skvd_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skvd-section" data-tabs>
            <div class="skvd-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skvd-figures-all-tab" aria-controls="skvd-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skvd-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="skvd-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skvd-section-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skvd-figures-all" aria-labelledby="skvd-figures-all-tab"><?php echo skvd_mk_scorers_table(skvd_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skvd-figures-lg<?php echo (int) $id; ?>" aria-labelledby="skvd-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skvd_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skvd_intro('scorers'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
