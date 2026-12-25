<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzba_slug') === '';
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzba_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzba_seo_text('standings', 'short')); ?>
        <nav class="bzba-capsules" aria-label="Giải nổi bật">
            <?php foreach (bzba_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzba-bead' . ($active ? ' bzba-so-active' : '') . '" href="' . esc_url(bzba_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzba_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzba-bead" aria-disabled="true">' . bzba_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzba-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzba_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzba-module-toprow bzba-so-league">
                    <h2><?php echo bzba_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzba-pulldown" action="<?php echo esc_url($is_index ? bzba_url('standings') : bzba_standings_url($data['league'])); ?>">
                            <label for="bzba-seasonbox">Mùa</label>
                            <select id="bzba-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZBA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzba-module-core"><?php echo bzba_tables($data['groups']); ?></div>
                <p class="bzba-module-bottomline"><a href="<?php echo esc_url(bzba_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzba_intro('standings');
        }
        ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
