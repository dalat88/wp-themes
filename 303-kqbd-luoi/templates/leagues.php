<?php
defined('ABSPATH') || exit;
$ctx = kzlu_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzlu-envelope">
    <?php echo kzlu_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzlu_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzlu-sheet"><?php echo kzlu_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzlu-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (kzlu_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzlu-leaguetile" href="<?php echo esc_url(kzlu_league_url($f)); ?>">
                    <?php echo kzlu_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzlu_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
