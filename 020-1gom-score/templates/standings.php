<?php
defined('ABSPATH') || exit;
$ctx = gosc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gosc_slug') === '';
get_header();
?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gosc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gosc_seo_text('standings', 'short')); ?>
        <nav class="gosc-ovals" aria-label="Giải nổi bật">
            <?php foreach (gosc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gosc-tablet' . ($active ? ' gosc-sta-active' : '') . '" href="' . esc_url(gosc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gosc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gosc-tablet" aria-disabled="true">' . gosc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gosc-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gosc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gosc-unit-toprow gosc-sta-league">
                    <h2><?php echo gosc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gosc-chooseone" action="<?php echo esc_url($is_index ? gosc_url('standings') : gosc_standings_url($data['league'])); ?>">
                            <label for="gosc-campaign">Mùa</label>
                            <select id="gosc-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOSC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gosc-unit-bulk"><?php echo gosc_tables($data['groups']); ?></div>
                <p class="gosc-unit-sole"><a href="<?php echo esc_url(gosc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gosc_intro('standings');
        }
        ?>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
