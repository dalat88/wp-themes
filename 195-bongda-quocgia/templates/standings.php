<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzqg_slug') === '';
get_header();
?>
<div class="bzqg-casing bzqg-lattice">
    <div class="bzqg-listfeed">
        <?php echo bzqg_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzqg_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzqg_seo_text('standings', 'short')); ?>
        <nav class="bzqg-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bzqg_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzqg-lozenge' . ($active ? ' bzqg-has-active' : '') . '" href="' . esc_url(bzqg_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzqg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzqg-lozenge" aria-disabled="true">' . bzqg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzqg-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzqg_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzqg-section-topline bzqg-has-league">
                    <h2><?php echo bzqg_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzqg-chooseone" action="<?php echo esc_url($is_index ? bzqg_url('standings') : bzqg_standings_url($data['league'])); ?>">
                            <label for="bzqg-cycle">Mùa</label>
                            <select id="bzqg-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZQG_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzqg-section-bulk"><?php echo bzqg_tables($data['groups']); ?></div>
                <p class="bzqg-section-ending"><a href="<?php echo esc_url(bzqg_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzqg_intro('standings');
        }
        ?>
    </div>
    <aside class="bzqg-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
