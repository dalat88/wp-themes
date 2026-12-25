<?php
defined('ABSPATH') || exit;
$ctx = gost_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gost_slug') === '';
get_header();
?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gost_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gost_seo_text('standings', 'short')); ?>
        <nav class="gost-ovals" aria-label="Giải nổi bật">
            <?php foreach (gost_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gost-oval' . ($active ? ' gost-may-active' : '') . '" href="' . esc_url(gost_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gost_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gost-oval" aria-disabled="true">' . gost_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gost-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gost_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gost-unit-capline gost-may-league">
                    <h2><?php echo gost_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gost-optmenu" action="<?php echo esc_url($is_index ? gost_url('standings') : gost_standings_url($data['league'])); ?>">
                            <label for="gost-annual">Mùa</label>
                            <select id="gost-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOST_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gost-unit-core"><?php echo gost_tables($data['groups']); ?></div>
                <p class="gost-unit-plinth"><a href="<?php echo esc_url(gost_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gost_intro('standings');
        }
        ?>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
