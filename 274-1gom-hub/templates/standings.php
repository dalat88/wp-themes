<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gohu_slug') === '';
get_header();
?>
<div class="gohu-casing gohu-matrix">
    <div class="gohu-newsline">
        <?php echo gohu_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gohu_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gohu_seo_text('standings', 'short')); ?>
        <nav class="gohu-beads" aria-label="Giải nổi bật">
            <?php foreach (gohu_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gohu-bead' . ($active ? ' gohu-has-active' : '') . '" href="' . esc_url(gohu_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gohu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gohu-bead" aria-disabled="true">' . gohu_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gohu-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gohu_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gohu-unit-header gohu-has-league">
                    <h2><?php echo gohu_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gohu-pickmenu" action="<?php echo esc_url($is_index ? gohu_url('standings') : gohu_standings_url($data['league'])); ?>">
                            <label for="gohu-annual">Mùa</label>
                            <select id="gohu-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOHU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gohu-unit-content"><?php echo gohu_tables($data['groups']); ?></div>
                <p class="gohu-unit-base"><a href="<?php echo esc_url(gohu_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gohu_intro('standings');
        }
        ?>
    </div>
    <aside class="gohu-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
