<?php
defined('ABSPATH') || exit;

S215_Feed::many(array_map(fn ($id) => "football/standings/$id.json", S215_SITE['top_leagues']));
$table = s215_fb_table(2);
$season = s215_fb_league(2);
$rounds = s215_fb_rounds($season['items']);
$now = s215_fb_round_now($rounds);
$tree = s215_cup_tree($season['items']);
$real = (bool) array_filter($tree['Vòng 1/8']);
$rows = $table['items'][0]['rows'] ?? array();
$last = array_slice(array_reverse(s215_event_pick($season['items'], 'ft')), 0, 6);
?>
<div class="s215-local">
    <header class="s215-local-head">
        <h1>Lịch thi đấu cúp C1 và nhánh đấu</h1>
        <p><?php echo $real ? 'Tỷ số trong ô là tổng của hai lượt.' : 'Một phương án ghép theo thứ hạng lúc này. Nhánh thật do bốc thăm quyết định.'; ?></p>
    </header>
    <?php
    if ($real) {
        echo s215_tree_real($tree);
    } elseif (count($rows) >= 24) {
        echo s215_tree_draft($rows);
    } else {
        echo s215_state(s215_list(array(), $table), 'Chưa có thứ hạng nên chưa ghép được nhánh.');
    }
    ?>
    <section class="s215-legs">
        <h2>Từng lượt của cúp C1</h2>
        <?php echo s215_round_steps($rounds, $now, 'rounds') ?: s215_state(s215_list(array(), $season), 'Nguồn chưa có lịch các lượt đấu.'); ?>
        <?php echo $now !== '' ? s215_live('c1', s215_by_day($rounds[$now]), (bool) s215_event_pick($rounds[$now], 'live')) : ''; ?>
    </section>
    <div class="s215-others">
        <?php foreach (array(3 => 'rounds-c2', 848 => 'rounds-c3') as $id => $key) : ?>
            <?php
            $cup = s215_fb_league($id);
            $sets = s215_fb_rounds($cup['items']);
            $leg = s215_fb_round_now($sets);
            ?>
            <section>
                <header class="s215-section-head">
                    <h2 class="s215-section-title"><?php echo esc_html($cup['league']['name']); ?> <small><?php echo esc_html(s215_small_first($leg)); ?></small></h2>
                    <a class="s215-section-link" href="<?php echo esc_url(s215_view_link($key)); ?>">Đủ các cặp<?php echo s215_icon('go', 16); ?></a>
                </header>
                <?php echo $leg !== '' ? '<div class="s215-family-list">' . implode('', array_map('s215_ui_event', array_slice($sets[$leg], 0, 6))) . '</div>' : s215_state(s215_list(array(), $cup), 'Cúp này chưa có lịch.'); ?>
            </section>
        <?php endforeach; ?>
        <?php if ($last) : ?>
            <section>
                <header class="s215-section-head">
                    <h2 class="s215-section-title">Cúp C1 vừa đá <small><?php echo esc_html(s215_small_first($last[0]['round'])); ?></small></h2>
                    <a class="s215-section-link" href="<?php echo esc_url(s215_view_link('rounds', s215_slug($last[0]['round']))); ?>">Cả lượt<?php echo s215_icon('go', 16); ?></a>
                </header>
                <div class="s215-family-list"><?php echo implode('', array_map('s215_ui_event', $last)); ?></div>
            </section>
        <?php endif; ?>
    </div>
    <?php echo s215_posts_zone('Bài về các cúp', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s215-prose s215-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
