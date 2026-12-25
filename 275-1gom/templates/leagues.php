<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gom-shellbox">
    <?php echo gom_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gom_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gom-unit"><?php echo gom_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gom-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (gom_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gom-compcard" href="<?php echo esc_url(gom_league_url($f)); ?>">
                    <?php echo gom_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gom_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
