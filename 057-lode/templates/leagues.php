<?php
defined('ABSPATH') || exit;
$ctx = lde_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="lde-casing">
    <?php echo lde_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . lde_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="lde-section"><?php echo lde_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="lde-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (lde_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="lde-divisioncard" href="<?php echo esc_url(lde_league_url($f)); ?>">
                    <?php echo lde_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo lde_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
