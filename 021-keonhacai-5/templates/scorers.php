<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array(KNA_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kna_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kna_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kna-sheet" data-tabs>
            <div class="kna-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kna-figures-all-tab" aria-controls="kna-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kna-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="kna-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kna-sheet-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kna-figures-all" aria-labelledby="kna-figures-all-tab"><?php echo kna_mk_scorers_table(kna_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kna-figures-lg<?php echo (int) $id; ?>" aria-labelledby="kna-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kna_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kna_intro('scorers'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
