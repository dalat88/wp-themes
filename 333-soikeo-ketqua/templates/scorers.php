<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skkq_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skkq-slab" data-tabs>
            <div class="skkq-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skkq-figures-all-tab" aria-controls="skkq-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skkq-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="skkq-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skkq-slab-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skkq-figures-all" aria-labelledby="skkq-figures-all-tab"><?php echo skkq_mk_scorers_table(skkq_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skkq-figures-lg<?php echo (int) $id; ?>" aria-labelledby="skkq-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skkq_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skkq_intro('scorers'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
