<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knt-shellbox">
    <?php echo knt_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knt_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knt-bay"><?php echo knt_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knt-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (knt_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knt-leaguetile" href="<?php echo esc_url(knt_league_url($f)); ?>">
                    <?php echo knt_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knt_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
