<?php
defined('ABSPATH') || exit;
$ctx = kztg_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kztg-shellbox">
    <?php echo kztg_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kztg_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kztg-pane"><?php echo kztg_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kztg-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kztg_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kztg-leaguetile" href="<?php echo esc_url(kztg_league_url($f)); ?>">
                    <?php echo kztg_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kztg_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
