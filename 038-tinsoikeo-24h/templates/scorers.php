<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array(TSH_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tsh_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tsh_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tsh-compartment" data-tabs>
            <div class="tsh-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tsh-rates-all-tab" aria-controls="tsh-rates-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tsh-rates-lg<?php echo (int) $id; ?>-tab" aria-controls="tsh-rates-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tsh-compartment-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tsh-rates-all" aria-labelledby="tsh-rates-all-tab"><?php echo tsh_mk_scorers_table(tsh_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tsh-rates-lg<?php echo (int) $id; ?>" aria-labelledby="tsh-rates-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tsh_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tsh_intro('scorers'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
