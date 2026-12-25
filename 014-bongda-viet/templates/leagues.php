<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdvn-shellbox">
    <?php echo bdvn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdvn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdvn-slab"><?php echo bdvn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdvn-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdvn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdvn-compcard" href="<?php echo esc_url(bdvn_league_url($f)); ?>">
                    <?php echo bdvn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdvn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
