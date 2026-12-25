<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skli_slug') === '';
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skli_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skli_seo_text('standings', 'short')); ?>
        <nav class="skli-tablets" aria-label="Giải nổi bật">
            <?php foreach (skli_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skli-lozenge' . ($active ? ' skli-has-active' : '') . '" href="' . esc_url(skli_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skli-lozenge" aria-disabled="true">' . skli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skli-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skli_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skli-tray-header skli-has-league">
                    <h2><?php echo skli_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skli-pulldown" action="<?php echo esc_url($is_index ? skli_url('standings') : skli_standings_url($data['league'])); ?>">
                            <label for="skli-campaign">Mùa</label>
                            <select id="skli-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKLI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skli-tray-core"><?php echo skli_tables($data['groups']); ?></div>
                <p class="skli-tray-ending"><a href="<?php echo esc_url(skli_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skli_intro('standings');
        }
        ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
