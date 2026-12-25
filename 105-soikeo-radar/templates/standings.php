<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skra_slug') === '';
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skra_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skra_seo_text('standings', 'short')); ?>
        <nav class="skra-lozenges" aria-label="Giải nổi bật">
            <?php foreach (skra_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skra-capsule' . ($active ? ' skra-has-active' : '') . '" href="' . esc_url(skra_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skra_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skra-capsule" aria-disabled="true">' . skra_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skra-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skra_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skra-tray-upperbar skra-has-league">
                    <h2><?php echo skra_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skra-dropselect" action="<?php echo esc_url($is_index ? skra_url('standings') : skra_standings_url($data['league'])); ?>">
                            <label for="skra-yearset">Mùa</label>
                            <select id="skra-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKRA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skra-tray-bulk"><?php echo skra_tables($data['groups']); ?></div>
                <p class="skra-tray-base"><a href="<?php echo esc_url(skra_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skra_intro('standings');
        }
        ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
