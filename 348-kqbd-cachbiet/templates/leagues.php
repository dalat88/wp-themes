<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzca-outer">
    <?php echo kzca_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzca_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzca-section"><?php echo kzca_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzca-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzca_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzca-leaguetile" href="<?php echo esc_url(kzca_league_url($f)); ?>">
                    <?php echo kzca_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzca_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
