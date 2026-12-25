<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tlh_slug') === '';
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tlh_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tlh_seo_text('standings', 'short')); ?>
        <nav class="tlh-beads" aria-label="Giải nổi bật">
            <?php foreach (tlh_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tlh-roundtag' . ($active ? ' tlh-as-active' : '') . '" href="' . esc_url(tlh_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tlh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tlh-roundtag" aria-disabled="true">' . tlh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tlh-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tlh_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tlh-section-masthead tlh-as-league">
                    <h2><?php echo tlh_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tlh-dropselect" action="<?php echo esc_url($is_index ? tlh_url('standings') : tlh_standings_url($data['league'])); ?>">
                            <label for="tlh-campaign">Mùa</label>
                            <select id="tlh-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TLH_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tlh-section-core"><?php echo tlh_tables($data['groups']); ?></div>
                <p class="tlh-section-floor"><a href="<?php echo esc_url(tlh_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tlh_intro('standings');
        }
        ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
