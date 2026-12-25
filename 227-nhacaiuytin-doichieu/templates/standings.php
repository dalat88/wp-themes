<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utdc_slug') === '';
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utdc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utdc_seo_text('standings', 'short')); ?>
        <nav class="utdc-roundtags" aria-label="Giải nổi bật">
            <?php foreach (utdc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utdc-tablet' . ($active ? ' utdc-with-active' : '') . '" href="' . esc_url(utdc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utdc-tablet" aria-disabled="true">' . utdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utdc-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utdc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utdc-module-caption utdc-with-league">
                    <h2><?php echo utdc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utdc-dropselect" action="<?php echo esc_url($is_index ? utdc_url('standings') : utdc_standings_url($data['league'])); ?>">
                            <label for="utdc-annual">Mùa</label>
                            <select id="utdc-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTDC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utdc-module-middle"><?php echo utdc_tables($data['groups']); ?></div>
                <p class="utdc-module-base"><a href="<?php echo esc_url(utdc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utdc_intro('standings');
        }
        ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
