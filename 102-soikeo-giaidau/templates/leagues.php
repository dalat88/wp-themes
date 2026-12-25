<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skgd-shellbox">
    <?php echo skgd_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skgd_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skgd-tray"><?php echo skgd_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skgd-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (skgd_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skgd-cupcard" href="<?php echo esc_url(skgd_league_url($f)); ?>">
                    <?php echo skgd_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skgd_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
