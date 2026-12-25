<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skdc_slug') === '';
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skdc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skdc_seo_text('standings', 'short')); ?>
        <nav class="skdc-capsules" aria-label="Giải nổi bật">
            <?php foreach (skdc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skdc-oval' . ($active ? ' skdc-sta-active' : '') . '" href="' . esc_url(skdc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skdc-oval" aria-disabled="true">' . skdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skdc-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skdc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skdc-compartment-upperbar skdc-sta-league">
                    <h2><?php echo skdc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skdc-chooseone" action="<?php echo esc_url($is_index ? skdc_url('standings') : skdc_standings_url($data['league'])); ?>">
                            <label for="skdc-yearset">Mùa</label>
                            <select id="skdc-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKDC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skdc-compartment-bulk"><?php echo skdc_tables($data['groups']); ?></div>
                <p class="skdc-compartment-sole"><a href="<?php echo esc_url(skdc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skdc_intro('standings');
        }
        ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
