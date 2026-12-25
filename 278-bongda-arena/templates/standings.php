<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzar_slug') === '';
get_header();
?>
<div class="bzar-envelope bzar-mesh">
    <div class="bzar-flow">
        <?php echo bzar_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzar_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzar_seo_text('standings', 'short')); ?>
        <nav class="bzar-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bzar_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzar-roundtag' . ($active ? ' bzar-st-active' : '') . '" href="' . esc_url(bzar_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzar_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzar-roundtag" aria-disabled="true">' . bzar_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzar-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzar_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzar-pane-titlebar bzar-st-league">
                    <h2><?php echo bzar_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzar-selectbox" action="<?php echo esc_url($is_index ? bzar_url('standings') : bzar_standings_url($data['league'])); ?>">
                            <label for="bzar-cycle">Mùa</label>
                            <select id="bzar-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZAR_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzar-pane-bulk"><?php echo bzar_tables($data['groups']); ?></div>
                <p class="bzar-pane-floor"><a href="<?php echo esc_url(bzar_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzar_intro('standings');
        }
        ?>
    </div>
    <aside class="bzar-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
