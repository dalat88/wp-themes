<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzvi_slug') === '';
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzvi_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzvi_seo_text('standings', 'short')); ?>
        <nav class="bzvi-beads" aria-label="Giải nổi bật">
            <?php foreach (bzvi_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzvi-capsule' . ($active ? ' bzvi-by-active' : '') . '" href="' . esc_url(bzvi_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzvi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzvi-capsule" aria-disabled="true">' . bzvi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzvi-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzvi_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzvi-tray-frontline bzvi-by-league">
                    <h2><?php echo bzvi_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzvi-dropselect" action="<?php echo esc_url($is_index ? bzvi_url('standings') : bzvi_standings_url($data['league'])); ?>">
                            <label for="bzvi-seasonbox">Mùa</label>
                            <select id="bzvi-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZVI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzvi-tray-inner"><?php echo bzvi_tables($data['groups']); ?></div>
                <p class="bzvi-tray-bedrock"><a href="<?php echo esc_url(bzvi_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzvi_intro('standings');
        }
        ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
