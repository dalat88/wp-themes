<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knt_slug') === '';
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knt_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knt_seo_text('standings', 'short')); ?>
        <nav class="knt-roundtags" aria-label="Giải nổi bật">
            <?php foreach (knt_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knt-capsule' . ($active ? ' knt-by-active' : '') . '" href="' . esc_url(knt_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knt_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knt-capsule" aria-disabled="true">' . knt_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knt-bay">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knt_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knt-bay-masthead knt-by-league">
                    <h2><?php echo knt_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knt-optmenu" action="<?php echo esc_url($is_index ? knt_url('standings') : knt_standings_url($data['league'])); ?>">
                            <label for="knt-cycle">Mùa</label>
                            <select id="knt-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNT_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knt-bay-core"><?php echo knt_tables($data['groups']); ?></div>
                <p class="knt-bay-underside"><a href="<?php echo esc_url(knt_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knt_intro('standings');
        }
        ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
