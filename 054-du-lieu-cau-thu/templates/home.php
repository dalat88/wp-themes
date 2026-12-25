<?php
defined('ABSPATH') || exit;

$lead = (int) S195_SITE['top_leagues'][0];
$list = s195_fb_scorers($lead);
$hot = s195_fb_hot(40);
$next = array_slice(s195_event_pick($hot['items'], 'ns'), 0, 7);
$passes = implode('', array_map('s195_badge_card', array(140, 135, 78, 61, 2)));
$posts = s195_posts(6);
?>
<div class="s195-shellbox s195-table-top">
    <header class="s195-brief">
        <h1>Dữ liệu cầu thủ trên một tờ phiếu</h1>
        <p>Phiếu đầu tiên thuộc về người ghi nhiều bàn nhất <?php echo esc_html($list['league']['name']); ?>. Các con số lấy từ danh sách ghi bàn của nguồn, đọc lúc <?php echo esc_html(s195_time('H:i d/m', $list['at'])); ?>.</p>
    </header>
    <?php if ($list['items']) : ?>
        <?php echo s195_dossier($list); ?>
        <section class="s195-cabinet-side">
            <h2>Cùng tập hồ sơ</h2>
            <?php echo s195_files(array_slice($list['items'], 1, 8)); ?>
            <a class="s195-section-link" href="<?php echo esc_url(s195_url('scorers')); ?>">Mở danh sách vua phá lưới<?php echo s195_icon('go', 16); ?></a>
        </section>
        <?php echo s195_fb_late($list); ?>
    <?php else : ?>
        <?php echo s195_state($list, 'Nguồn chưa lập danh sách ghi bàn cho mùa này.'); ?>
    <?php endif; ?>
</div>
<?php if ($passes !== '') : ?>
    <section class="s195-passes">
        <div class="s195-shellbox">
            <h2>Người dẫn đầu ở các giải khác</h2>
            <div class="s195-passes-row"><?php echo $passes; ?></div>
        </div>
    </section>
<?php endif; ?>
<div class="s195-shellbox s195-lower">
    <section class="s195-paper">
        <header>
            <h2>Biên bản các trận sắp đá</h2>
            <a href="<?php echo esc_url(s195_url('lineups')); ?>">Xem đội hình đã nộp</a>
        </header>
        <?php echo $next ? '<div class="s195-minutes">' . implode('', array_map('s195_ui_event', $next)) . '</div>' : s195_none($hot, 'Chưa có trận nào chờ lập biên bản.'); ?>
        <p class="s195-notehint">Danh sách ra sân thường có khoảng một giờ trước trận và không phải giải nào cũng có.</p>
    </section>
    <?php if ($posts) : ?>
        <section class="s195-memos">
            <header>
                <h2>Ghi chú nghiệp vụ</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả ghi chú</a>
            </header>
            <?php echo s195_post_grid($posts); ?>
            <nav class="s195-memos-cats" aria-label="Chuyên mục ghi chú">
                <?php foreach (s195_post_cats() as $c) : ?>
                    <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a>
                <?php endforeach; ?>
            </nav>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s195-prose s195-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
