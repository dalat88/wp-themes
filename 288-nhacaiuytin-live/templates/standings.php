<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utlv_slug') === '';
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utlv_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utlv_seo_text('standings', 'short')); ?>
        <nav class="utlv-roundtags" aria-label="Giải nổi bật">
            <?php foreach (utlv_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utlv-oval' . ($active ? ' utlv-st-active' : '') . '" href="' . esc_url(utlv_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utlv-oval" aria-disabled="true">' . utlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utlv-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utlv_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utlv-unit-header utlv-st-league">
                    <h2><?php echo utlv_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utlv-pulldown" action="<?php echo esc_url($is_index ? utlv_url('standings') : utlv_standings_url($data['league'])); ?>">
                            <label for="utlv-cycle">Mùa</label>
                            <select id="utlv-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTLV_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utlv-unit-core"><?php echo utlv_tables($data['groups']); ?></div>
                <p class="utlv-unit-tailend"><a href="<?php echo esc_url(utlv_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utlv_intro('standings');
        }
        ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
