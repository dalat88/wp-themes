<?php
defined('ABSPATH') || exit;
$ctx = goxs_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="goxs-shellbox">
    <?php echo goxs_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . goxs_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="goxs-slab"><?php echo goxs_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="goxs-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (goxs_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="goxs-divisioncard" href="<?php echo esc_url(goxs_league_url($f)); ?>">
                    <?php echo goxs_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo goxs_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
