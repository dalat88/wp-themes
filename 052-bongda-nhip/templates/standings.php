<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bznh_slug') === '';
get_header();
?>
<div class="bznh-casing bznh-gridbox">
    <div class="bznh-channel">
        <?php echo bznh_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bznh_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bznh_seo_text('standings', 'short')); ?>
        <nav class="bznh-ovals" aria-label="Giải nổi bật">
            <?php foreach (bznh_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bznh-tablet' . ($active ? ' bznh-when-active' : '') . '" href="' . esc_url(bznh_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bznh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bznh-tablet" aria-disabled="true">' . bznh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bznh-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bznh_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bznh-section-topline bznh-when-league">
                    <h2><?php echo bznh_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bznh-chooseone" action="<?php echo esc_url($is_index ? bznh_url('standings') : bznh_standings_url($data['league'])); ?>">
                            <label for="bznh-campaign">Mùa</label>
                            <select id="bznh-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZNH_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bznh-section-content"><?php echo bznh_tables($data['groups']); ?></div>
                <p class="bznh-section-tailend"><a href="<?php echo esc_url(bznh_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bznh_intro('standings');
        }
        ?>
    </div>
    <aside class="bznh-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
