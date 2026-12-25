<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skts-casing">
    <?php echo skts_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skts_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skts-slab"><?php echo skts_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skts-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (skts_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skts-compcard" href="<?php echo esc_url(skts_league_url($f)); ?>">
                    <?php echo skts_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skts_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
