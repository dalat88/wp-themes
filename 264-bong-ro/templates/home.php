<?php
defined('ABSPATH') || exit;

$today = s171_sp_day(s171_day());
$near = s171_sp_span(-1, 1);
$n = s171_event_counts($today['items']);
$live = s171_event_pick($near['items'], 'live');
$done = s171_event_pick($near['items'], 'ft');
$next = array_values(array_filter(s171_event_pick($near['items'], 'ns'), fn ($e) => $e['ts'] > time()));
$done = array_reverse($done);
$left = array_slice(array_merge(s171_lead_events($live, 2), s171_lead_events($done, 2)), 0, 2);
$right = s171_lead_events($next, 2);
$spots = array('Hậu vệ dẫn bóng', 'Hậu vệ ghi điểm', 'Tiền phong phụ', 'Tiền phong chính', 'Trung phong');
?>
<section class="s171-court">
    <?php echo s171_arc($today['items']); ?>
    <div class="s171-court-key">
        <h1>Bóng rổ hôm nay</h1>
        <p><?php echo esc_html(s171_weekday(s171_day()) . ', ' . s171_time('d/m')); ?></p>
    </div>
    <p class="s171-court-sum"><b><?php echo $n['all']; ?></b><span>trận trên vạch giờ</span></p>
    <div class="s171-court-wing s171-court-left">
        <h2><?php echo $live ? 'Đang đấu' : 'Vừa xong'; ?></h2>
        <?php echo $left ? implode('', array_map('s171_wing', $left)) : s171_none($near, 'Chưa trận nào có điểm.'); ?>
    </div>
    <div class="s171-court-wing s171-court-right">
        <h2>Sắp nhảy bóng</h2>
        <?php echo $right ? implode('', array_map('s171_wing', $right)) : s171_none($near, 'Nguồn chưa có trận kế tiếp.'); ?>
    </div>
</section>
<div class="s171-outer">
    <?php echo s171_day_nav('sport-day', s171_day(), -1, 1); ?>
    <?php ob_start(); ?>
    <?php echo s171_stamp($near); ?>
    <?php if ($live) : ?>
        <section class="s171-jump">
            <h2>Bóng đang nảy <small><?php echo count($live); ?> trận</small></h2>
            <div class="s171-jump-list"><?php echo implode('', array_map('s171_ui_event', s171_lead_events($live, 6))); ?></div>
        </section>
    <?php endif; ?>
    <div class="s171-halves">
        <section class="s171-half">
            <header><h2>Đã xong</h2><a href="<?php echo esc_url(s171_view_link('sport-done')); ?>">Mọi kết quả</a></header>
            <?php echo $done ? implode('', array_map('s171_ui_event', s171_lead_events($done, 8))) : s171_none($near, 'Nguồn chưa chốt trận nào từ hôm qua.'); ?>
        </section>
        <section class="s171-half">
            <header><h2>Sắp đấu</h2><a href="<?php echo esc_url(s171_view_link('sport-day')); ?>">Đủ <?php echo $n['all']; ?> trận hôm nay</a></header>
            <?php echo $next ? implode('', array_map('s171_ui_event', s171_lead_events($next, 8))) : s171_none($near, 'Chưa có giờ nhảy bóng mới.'); ?>
        </section>
    </div>
    <?php echo s171_live('court', (string) ob_get_clean()); ?>
    <?php echo s171_section('Giải nào ghi nhiều điểm nhất', s171_desk_table($near['items']), s171_view_link('sport-stats'), 'Bảng số liệu', 's171-sheet-box'); ?>
</div>
<?php if (s171_posts(1)) : ?>
    <section class="s171-five">
        <svg class="s171-five-arc" viewBox="0 0 1440 620" aria-hidden="true" preserveAspectRatio="xMidYMax slice"><path d="M60 620V470a660 560 0 0 1 1320 0v150"/></svg>
        <div class="s171-outer">
            <header class="s171-five-head">
                <h2>Đội hình bài đọc</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở góc đọc</a>
            </header>
            <div class="s171-five-list">
                <?php foreach (array_slice(s171_post_cats(), 0, 5) as $i => $cat) : ?>
                    <div class="s171-five-spot">
                        <span class="s171-five-no" aria-hidden="true"><?php echo $i + 1; ?></span>
                        <h3><a href="<?php echo esc_url($cat['url']); ?>"><?php echo esc_html($cat['name']); ?></a></h3>
                        <p><?php echo esc_html($spots[$i]); ?></p>
                        <ul>
                            <?php foreach (s171_posts(3, $cat['slug']) as $p) : ?>
                                <li><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s171-prose s171-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
