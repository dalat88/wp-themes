<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzhn_slug') === '';
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzhn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzhn_seo_text('standings', 'short')); ?>
        <nav class="kzhn-ovals" aria-label="Giải nổi bật">
            <?php foreach (kzhn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzhn-tablet' . ($active ? ' kzhn-at-active' : '') . '" href="' . esc_url(kzhn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzhn-tablet" aria-disabled="true">' . kzhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzhn-bay">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzhn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzhn-bay-toprow kzhn-at-league">
                    <h2><?php echo kzhn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzhn-pickmenu" action="<?php echo esc_url($is_index ? kzhn_url('standings') : kzhn_standings_url($data['league'])); ?>">
                            <label for="kzhn-term">Mùa</label>
                            <select id="kzhn-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZHN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzhn-bay-content"><?php echo kzhn_tables($data['groups']); ?></div>
                <p class="kzhn-bay-sole"><a href="<?php echo esc_url(kzhn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzhn_intro('standings');
        }
        ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
