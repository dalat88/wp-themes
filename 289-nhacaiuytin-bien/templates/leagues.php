<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utbi-casing">
    <?php echo utbi_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utbi_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utbi-compartment"><?php echo utbi_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utbi-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (utbi_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utbi-compcard" href="<?php echo esc_url(utbi_league_url($f)); ?>">
                    <?php echo utbi_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utbi_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
