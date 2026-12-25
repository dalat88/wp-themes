<?php
defined('ABSPATH') || exit;
$ctx = kzhi_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzhi_slug') === '';
get_header();
?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzhi_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzhi_seo_text('standings', 'short')); ?>
        <nav class="kzhi-roundtags" aria-label="Giải nổi bật">
            <?php foreach (kzhi_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzhi-lozenge' . ($active ? ' kzhi-as-active' : '') . '" href="' . esc_url(kzhi_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzhi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzhi-lozenge" aria-disabled="true">' . kzhi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzhi-pane">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzhi_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzhi-pane-lintel kzhi-as-league">
                    <h2><?php echo kzhi_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzhi-pickmenu" action="<?php echo esc_url($is_index ? kzhi_url('standings') : kzhi_standings_url($data['league'])); ?>">
                            <label for="kzhi-cycle">Mùa</label>
                            <select id="kzhi-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZHI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzhi-pane-core"><?php echo kzhi_tables($data['groups']); ?></div>
                <p class="kzhi-pane-floor"><a href="<?php echo esc_url(kzhi_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzhi_intro('standings');
        }
        ?>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
