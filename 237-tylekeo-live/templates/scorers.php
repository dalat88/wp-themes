<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array(TLL_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tll_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tll_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tll-slab" data-tabs>
            <div class="tll-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tll-bazaar-all-tab" aria-controls="tll-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tll-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="tll-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tll-slab-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tll-bazaar-all" aria-labelledby="tll-bazaar-all-tab"><?php echo tll_mk_scorers_table(tll_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tll-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="tll-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tll_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tll_intro('scorers'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
