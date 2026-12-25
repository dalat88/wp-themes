<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skn_slug') === '';
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skn_seo_text('standings', 'short')); ?>
        <nav class="skn-beads" aria-label="Giải nổi bật">
            <?php foreach (skn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skn-roundtag' . ($active ? ' skn-by-active' : '') . '" href="' . esc_url(skn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skn-roundtag" aria-disabled="true">' . skn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skn-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skn-module-toprow skn-by-league">
                    <h2><?php echo skn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skn-selectbox" action="<?php echo esc_url($is_index ? skn_url('standings') : skn_standings_url($data['league'])); ?>">
                            <label for="skn-yearset">Mùa</label>
                            <select id="skn-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skn-module-inner"><?php echo skn_tables($data['groups']); ?></div>
                <p class="skn-module-ending"><a href="<?php echo esc_url(skn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skn_intro('standings');
        }
        ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
