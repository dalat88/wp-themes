<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="nwg-shellbox">
    <?php echo nwg_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . nwg_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="nwg-shelf"><?php echo nwg_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="nwg-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (nwg_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="nwg-divisioncard" href="<?php echo esc_url(nwg_league_url($f)); ?>">
                    <?php echo nwg_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo nwg_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
