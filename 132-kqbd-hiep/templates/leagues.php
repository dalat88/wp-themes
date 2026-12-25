<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzhi-shellbox">
    <?php echo kzhi_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzhi_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzhi-pane"><?php echo kzhi_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzhi-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzhi_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzhi-tourneycard" href="<?php echo esc_url(kzhi_league_url($f)); ?>">
                    <?php echo kzhi_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzhi_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
