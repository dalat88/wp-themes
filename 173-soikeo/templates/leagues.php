<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skb-casing">
    <?php echo skb_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skb_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skb-slab"><?php echo skb_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skb-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skb_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skb-divisioncard" href="<?php echo esc_url(skb_league_url($f)); ?>">
                    <?php echo skb_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skb_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
