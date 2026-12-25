<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gocu_slug') === '';
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gocu_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gocu_seo_text('standings', 'short')); ?>
        <nav class="gocu-ovals" aria-label="Giải nổi bật">
            <?php foreach (gocu_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gocu-roundtag' . ($active ? ' gocu-be-active' : '') . '" href="' . esc_url(gocu_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gocu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gocu-roundtag" aria-disabled="true">' . gocu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gocu-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gocu_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gocu-block-heading gocu-be-league">
                    <h2><?php echo gocu_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gocu-pulldown" action="<?php echo esc_url($is_index ? gocu_url('standings') : gocu_standings_url($data['league'])); ?>">
                            <label for="gocu-cycle">Mùa</label>
                            <select id="gocu-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOCU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gocu-block-content"><?php echo gocu_tables($data['groups']); ?></div>
                <p class="gocu-block-basement"><a href="<?php echo esc_url(gocu_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gocu_intro('standings');
        }
        ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
