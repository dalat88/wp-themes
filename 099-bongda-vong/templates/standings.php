<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzvo_slug') === '';
get_header();
?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzvo_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzvo_seo_text('standings', 'short')); ?>
        <nav class="bzvo-tablets" aria-label="Giải nổi bật">
            <?php foreach (bzvo_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzvo-oval' . ($active ? ' bzvo-at-active' : '') . '" href="' . esc_url(bzvo_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzvo_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzvo-oval" aria-disabled="true">' . bzvo_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzvo-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzvo_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzvo-sheet-lintel bzvo-at-league">
                    <h2><?php echo bzvo_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzvo-pickmenu" action="<?php echo esc_url($is_index ? bzvo_url('standings') : bzvo_standings_url($data['league'])); ?>">
                            <label for="bzvo-campaign">Mùa</label>
                            <select id="bzvo-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZVO_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzvo-sheet-inner"><?php echo bzvo_tables($data['groups']); ?></div>
                <p class="bzvo-sheet-ending"><a href="<?php echo esc_url(bzvo_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzvo_intro('standings');
        }
        ?>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
