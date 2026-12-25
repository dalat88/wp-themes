<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzke_slug') === '';
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzke_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzke_seo_text('standings', 'short')); ?>
        <nav class="bzke-beads" aria-label="Giải nổi bật">
            <?php foreach (bzke_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzke-bead' . ($active ? ' bzke-so-active' : '') . '" href="' . esc_url(bzke_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzke_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzke-bead" aria-disabled="true">' . bzke_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzke-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzke_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzke-section-heading bzke-so-league">
                    <h2><?php echo bzke_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzke-pulldown" action="<?php echo esc_url($is_index ? bzke_url('standings') : bzke_standings_url($data['league'])); ?>">
                            <label for="bzke-campaign">Mùa</label>
                            <select id="bzke-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZKE_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzke-section-bulk"><?php echo bzke_tables($data['groups']); ?></div>
                <p class="bzke-section-tailend"><a href="<?php echo esc_url(bzke_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzke_intro('standings');
        }
        ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
