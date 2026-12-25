<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utmw_slug') === '';
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utmw_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utmw_seo_text('standings', 'short')); ?>
        <nav class="utmw-beads" aria-label="Giải nổi bật">
            <?php foreach (utmw_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utmw-lozenge' . ($active ? ' utmw-may-active' : '') . '" href="' . esc_url(utmw_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utmw-lozenge" aria-disabled="true">' . utmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utmw-frame">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utmw_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utmw-frame-titlebar utmw-may-league">
                    <h2><?php echo utmw_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utmw-selectbox" action="<?php echo esc_url($is_index ? utmw_url('standings') : utmw_standings_url($data['league'])); ?>">
                            <label for="utmw-cycle">Mùa</label>
                            <select id="utmw-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTMW_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utmw-frame-core"><?php echo utmw_tables($data['groups']); ?></div>
                <p class="utmw-frame-bottomline"><a href="<?php echo esc_url(utmw_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utmw_intro('standings');
        }
        ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
