<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tlk_slug') === '';
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tlk_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tlk_seo_text('standings', 'short')); ?>
        <nav class="tlk-roundtags" aria-label="Giải nổi bật">
            <?php foreach (tlk_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tlk-oval' . ($active ? ' tlk-be-active' : '') . '" href="' . esc_url(tlk_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tlk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tlk-oval" aria-disabled="true">' . tlk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tlk-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tlk_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tlk-tray-masthead tlk-be-league">
                    <h2><?php echo tlk_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tlk-pickmenu" action="<?php echo esc_url($is_index ? tlk_url('standings') : tlk_standings_url($data['league'])); ?>">
                            <label for="tlk-term">Mùa</label>
                            <select id="tlk-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TLK_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tlk-tray-middle"><?php echo tlk_tables($data['groups']); ?></div>
                <p class="tlk-tray-bottomline"><a href="<?php echo esc_url(tlk_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tlk_intro('standings');
        }
        ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
