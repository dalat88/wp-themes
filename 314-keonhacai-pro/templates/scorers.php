<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array(KNP_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], knp_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(knp_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="knp-section" data-tabs>
            <div class="knp-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="knp-quotes-all-tab" aria-controls="knp-quotes-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="knp-quotes-lg<?php echo (int) $id; ?>-tab" aria-controls="knp-quotes-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="knp-section-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="knp-quotes-all" aria-labelledby="knp-quotes-all-tab"><?php echo knp_mk_scorers_table(knp_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="knp-quotes-lg<?php echo (int) $id; ?>" aria-labelledby="knp-quotes-lg<?php echo (int) $id; ?>-tab" hidden><?php echo knp_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo knp_intro('scorers'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
