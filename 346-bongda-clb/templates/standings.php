<?php
defined('ABSPATH') || exit;
$ctx = bzcl_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzcl_slug') === '';
get_header();
?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzcl_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzcl_seo_text('standings', 'short')); ?>
        <nav class="bzcl-beads" aria-label="Giải nổi bật">
            <?php foreach (bzcl_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzcl-lozenge' . ($active ? ' bzcl-be-active' : '') . '" href="' . esc_url(bzcl_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzcl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzcl-lozenge" aria-disabled="true">' . bzcl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzcl-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzcl_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzcl-shelf-caption bzcl-be-league">
                    <h2><?php echo bzcl_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzcl-optmenu" action="<?php echo esc_url($is_index ? bzcl_url('standings') : bzcl_standings_url($data['league'])); ?>">
                            <label for="bzcl-yearset">Mùa</label>
                            <select id="bzcl-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZCL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzcl-shelf-middle"><?php echo bzcl_tables($data['groups']); ?></div>
                <p class="bzcl-shelf-ending"><a href="<?php echo esc_url(bzcl_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzcl_intro('standings');
        }
        ?>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
