<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array(TLN_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tln_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tln_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tln-tray" data-tabs>
            <div class="tln-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tln-rates-all-tab" aria-controls="tln-rates-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tln-rates-lg<?php echo (int) $id; ?>-tab" aria-controls="tln-rates-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tln-tray-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tln-rates-all" aria-labelledby="tln-rates-all-tab"><?php echo tln_mk_scorers_table(tln_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tln-rates-lg<?php echo (int) $id; ?>" aria-labelledby="tln-rates-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tln_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tln_intro('scorers'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
