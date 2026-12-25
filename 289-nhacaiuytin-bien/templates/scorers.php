<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utbi_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utbi-compartment" data-tabs>
            <div class="utbi-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utbi-figures-all-tab" aria-controls="utbi-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utbi-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="utbi-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utbi-compartment-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utbi-figures-all" aria-labelledby="utbi-figures-all-tab"><?php echo utbi_mk_scorers_table(utbi_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utbi-figures-lg<?php echo (int) $id; ?>" aria-labelledby="utbi-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utbi_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utbi_intro('scorers'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
