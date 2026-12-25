<?php
defined('ABSPATH') || exit;
$ctx = kzca_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzca_slug') === '';
get_header();
?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php echo kzca_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzca_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzca_seo_text('standings', 'short')); ?>
        <nav class="kzca-beads" aria-label="Giải nổi bật">
            <?php foreach (kzca_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzca-bead' . ($active ? ' kzca-be-active' : '') . '" href="' . esc_url(kzca_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzca_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzca-bead" aria-disabled="true">' . kzca_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzca-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzca_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzca-section-crown kzca-be-league">
                    <h2><?php echo kzca_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzca-optmenu" action="<?php echo esc_url($is_index ? kzca_url('standings') : kzca_standings_url($data['league'])); ?>">
                            <label for="kzca-annual">Mùa</label>
                            <select id="kzca-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZCA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzca-section-core"><?php echo kzca_tables($data['groups']); ?></div>
                <p class="kzca-section-underside"><a href="<?php echo esc_url(kzca_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzca_intro('standings');
        }
        ?>
    </div>
    <aside class="kzca-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
