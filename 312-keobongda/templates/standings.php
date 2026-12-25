<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kbo_slug') === '';
get_header();
?>
<div class="kbo-outer kbo-matrix">
    <div class="kbo-channel">
        <?php echo kbo_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kbo_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kbo_seo_text('standings', 'short')); ?>
        <nav class="kbo-roundtags" aria-label="Giải nổi bật">
            <?php foreach (kbo_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kbo-roundtag' . ($active ? ' kbo-at-active' : '') . '" href="' . esc_url(kbo_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kbo_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kbo-roundtag" aria-disabled="true">' . kbo_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kbo-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kbo_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kbo-module-masthead kbo-at-league">
                    <h2><?php echo kbo_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kbo-chooseone" action="<?php echo esc_url($is_index ? kbo_url('standings') : kbo_standings_url($data['league'])); ?>">
                            <label for="kbo-cycle">Mùa</label>
                            <select id="kbo-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KBO_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kbo-module-core"><?php echo kbo_tables($data['groups']); ?></div>
                <p class="kbo-module-ending"><a href="<?php echo esc_url(kbo_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kbo_intro('standings');
        }
        ?>
    </div>
    <aside class="kbo-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
