<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array(TNU_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tnu_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tnu_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tnu-shelf" data-tabs>
            <div class="tnu-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tnu-bazaar-all-tab" aria-controls="tnu-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tnu-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="tnu-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tnu-shelf-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tnu-bazaar-all" aria-labelledby="tnu-bazaar-all-tab"><?php echo tnu_mk_scorers_table(tnu_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tnu-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="tnu-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tnu_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tnu_intro('scorers'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
