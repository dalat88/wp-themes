<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bznh-casing">
    <?php echo bznh_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bznh_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bznh-section"><?php echo bznh_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bznh-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (bznh_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bznh-leaguetile" href="<?php echo esc_url(bznh_league_url($f)); ?>">
                    <?php echo bznh_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bznh_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
