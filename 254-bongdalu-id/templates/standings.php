<?php
defined('ABSPATH') || exit;
$ctx = blu_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('blu_slug') === '';
get_header();
?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php echo blu_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', blu_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], blu_seo_text('standings', 'short')); ?>
        <nav class="blu-beads" aria-label="Giải nổi bật">
            <?php foreach (blu_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="blu-tablet' . ($active ? ' blu-be-active' : '') . '" href="' . esc_url(blu_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . blu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="blu-tablet" aria-disabled="true">' . blu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="blu-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo blu_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="blu-module-frontline blu-be-league">
                    <h2><?php echo blu_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="blu-chooseone" action="<?php echo esc_url($is_index ? blu_url('standings') : blu_standings_url($data['league'])); ?>">
                            <label for="blu-campaign">Mùa</label>
                            <select id="blu-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BLU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="blu-module-inner"><?php echo blu_tables($data['groups']); ?></div>
                <p class="blu-module-bottomline"><a href="<?php echo esc_url(blu_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo blu_intro('standings');
        }
        ?>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
