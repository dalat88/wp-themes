<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('nwg_slug') === '';
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', nwg_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], nwg_seo_text('standings', 'short')); ?>
        <nav class="nwg-lozenges" aria-label="Giải nổi bật">
            <?php foreach (nwg_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="nwg-tablet' . ($active ? ' nwg-be-active' : '') . '" href="' . esc_url(nwg_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . nwg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="nwg-tablet" aria-disabled="true">' . nwg_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="nwg-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo nwg_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="nwg-shelf-upperbar nwg-be-league">
                    <h2><?php echo nwg_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="nwg-pickmenu" action="<?php echo esc_url($is_index ? nwg_url('standings') : nwg_standings_url($data['league'])); ?>">
                            <label for="nwg-campaign">Mùa</label>
                            <select id="nwg-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(NWG_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="nwg-shelf-middle"><?php echo nwg_tables($data['groups']); ?></div>
                <p class="nwg-shelf-tailend"><a href="<?php echo esc_url(nwg_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo nwg_intro('standings');
        }
        ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
