<?php
defined('ABSPATH') || exit;
$ctx = gomx_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gomx-casing">
    <?php echo gomx_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gomx_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gomx-sheet"><?php echo gomx_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gomx-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (gomx_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gomx-divisioncard" href="<?php echo esc_url(gomx_league_url($f)); ?>">
                    <?php echo gomx_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gomx_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
