<?php
defined('ABSPATH') || exit;
$ctx = gokq_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gokq_slug') === '';
get_header();
?>
<div class="gokq-casing gokq-layout">
    <div class="gokq-flow">
        <?php echo gokq_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gokq_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gokq_seo_text('standings', 'short')); ?>
        <nav class="gokq-lozenges" aria-label="Giải nổi bật">
            <?php foreach (gokq_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gokq-oval' . ($active ? ' gokq-so-active' : '') . '" href="' . esc_url(gokq_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gokq_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gokq-oval" aria-disabled="true">' . gokq_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gokq-bay">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gokq_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gokq-bay-masthead gokq-so-league">
                    <h2><?php echo gokq_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gokq-dropselect" action="<?php echo esc_url($is_index ? gokq_url('standings') : gokq_standings_url($data['league'])); ?>">
                            <label for="gokq-term">Mùa</label>
                            <select id="gokq-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOKQ_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gokq-bay-content"><?php echo gokq_tables($data['groups']); ?></div>
                <p class="gokq-bay-underside"><a href="<?php echo esc_url(gokq_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gokq_intro('standings');
        }
        ?>
    </div>
    <aside class="gokq-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
