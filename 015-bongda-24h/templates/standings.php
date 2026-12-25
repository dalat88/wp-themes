<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdhh_slug') === '';
get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdhh_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdhh_seo_text('standings', 'short')); ?>
        <nav class="bdhh-beads" aria-label="Giải nổi bật">
            <?php foreach (bdhh_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdhh-capsule' . ($active ? ' bdhh-at-active' : '') . '" href="' . esc_url(bdhh_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdhh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdhh-capsule" aria-disabled="true">' . bdhh_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdhh-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdhh_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdhh-block-upperbar bdhh-at-league">
                    <h2><?php echo bdhh_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdhh-optmenu" action="<?php echo esc_url($is_index ? bdhh_url('standings') : bdhh_standings_url($data['league'])); ?>">
                            <label for="bdhh-yearset">Mùa</label>
                            <select id="bdhh-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDHH_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdhh-block-inner"><?php echo bdhh_tables($data['groups']); ?></div>
                <p class="bdhh-block-ground"><a href="<?php echo esc_url(bdhh_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdhh_intro('standings');
        }
        ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
