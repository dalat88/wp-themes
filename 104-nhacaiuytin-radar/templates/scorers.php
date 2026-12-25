<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array(UTRA_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utra_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utra_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utra-block" data-tabs>
            <div class="utra-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utra-figures-all-tab" aria-controls="utra-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utra-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="utra-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utra-block-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utra-figures-all" aria-labelledby="utra-figures-all-tab"><?php echo utra_mk_scorers_table(utra_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utra-figures-lg<?php echo (int) $id; ?>" aria-labelledby="utra-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utra_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utra_intro('scorers'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
