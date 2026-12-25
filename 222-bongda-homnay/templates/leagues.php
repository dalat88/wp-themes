<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdhn-shellbox">
    <?php echo bdhn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdhn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdhn-sheet"><?php echo bdhn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdhn-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdhn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdhn-tourneycard" href="<?php echo esc_url(bdhn_league_url($f)); ?>">
                    <?php echo bdhn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdhn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
