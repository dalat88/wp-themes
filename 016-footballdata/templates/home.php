<?php
defined('ABSPATH') || exit;

$rack = s290_rack_units();
$today = s290_fb_day(s290_day());
$past = s290_fb_day(s290_day(-1));
$done = array_values(array_filter(s290_event_pick(array_merge($past['items'], $today['items']), 'ft'), fn ($e) => $e['home']['score'] !== '' && !$e['given']));
usort($done, fn ($a, $b) => array($b['ts'], $b['hot']) <=> array($a['ts'], $a['hot']));
?>
<div class="s290-console">
    <section class="s290-casing" data-shell>
        <h1>Dữ liệu bóng&nbsp;đá, gõ là ra</h1>
        <p>Gõ tên giải hoặc loại số liệu rồi nhấn Enter để mở dòng đầu tiên.</p>
        <label class="s290-prompt"><span aria-hidden="true">$</span><span class="s290-sr">Tìm trang dữ liệu</span><input type="search" data-shell-input placeholder="bang diem ngoai hang anh" autocomplete="off" spellcheck="false"></label>
        <ul class="s290-casing-list" tabindex="0" aria-label="Danh sách trang dữ liệu">
            <?php foreach (s290_rack_commands($rack) as [$name, $url, $words]) : ?>
                <li data-words="<?php echo esc_attr($words); ?>"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($name); ?></a></li>
            <?php endforeach; ?>
        </ul>
        <p class="s290-casing-none" data-shell-none hidden>Không có trang nào khớp. Thử gõ ngắn hơn.</p>
    </section>
    <section class="s290-rack">
        <h2>Tủ máy, <?php echo count($rack); ?> ngăn</h2>
        <?php if ($rack) : ?>
            <ol>
                <?php foreach ($rack as $u) : ?>
                    <li class="s290-unit">
                        <i class="s290-lamp s290-lamp-<?php echo esc_attr($u['lamp'][0]); ?>" title="<?php echo esc_attr($u['lamp'][1]); ?>"><span class="s290-sr"><?php echo esc_html($u['lamp'][1]); ?></span></i>
                        <h3><a href="<?php echo esc_url($u['url']); ?>"><?php echo esc_html($u['name']); ?></a><small>đọc lúc <?php echo esc_html($u['at'] ? s290_time('H:i:s', $u['at']) : 'chưa rõ'); ?></small></h3>
                        <div class="s290-bays"><?php echo s290_rack_bays($u['played'], $u['total']); ?><small><?php echo (int) $u['played']; ?>/<?php echo (int) $u['total']; ?> trận</small></div>
                        <p><b><?php echo esc_html($u['rate']); ?></b><small>bàn mỗi trận</small></p>
                    </li>
                <?php endforeach; ?>
            </ol>
            <ul class="s290-rack-key"><li><i class="s290-lamp s290-lamp-ok"></i>vừa đọc được</li><li><i class="s290-lamp s290-lamp-old"></i>bản lưu cũ</li><li>mỗi khay sáng là 1/20 số trận của giải</li></ul>
        <?php else : ?>
            <?php echo s290_state(s290_fb_table((int) S290_SITE['top_leagues'][0]), 'Chưa ngăn nào có dữ liệu.'); ?>
        <?php endif; ?>
    </section>
</div>
<?php if ($today['items']) : ?>
    <section class="s290-traffic">
        <header>
            <h2>Trận hôm nay rơi vào giờ nào</h2>
            <p><?php echo count($today['items']); ?> trận của <?php echo count(array_unique(array_map(fn ($e) => $e['league']['id'], $today['items']))); ?> giải, gom theo giờ bóng lăn.</p>
        </header>
        <ul class="s290-traffic-key"><li><i class="s290-on-ft"></i>đã xong</li><li><i class="s290-on-live"></i>đang đá</li><li><i class="s290-on-ns"></i>chưa đá</li><li><i class="s290-on-off"></i>hoãn, huỷ hoặc chưa chốt</li></ul>
        <div class="s290-roll" data-scroll><?php echo s290_rack_hours($today['items']); ?></div>
    </section>
<?php endif; ?>
<?php if ($done) : ?>
    <div class="s290-split">
        <section class="s290-scoregrid">
            <header>
                <h2>Ma trận tỷ số</h2>
                <p>Đếm <?php echo count($done); ?> trận đã xong từ hôm qua tới giờ. Hàng là bàn của chủ nhà, cột là bàn của đội khách.</p>
            </header>
            <?php echo s290_rack_matrix($done); ?>
        </section>
        <section class="s290-tail">
            <header>
                <h2>Dòng kết quả mới nhất</h2>
                <a href="<?php echo esc_url(s290_url('results')); ?>">Mở cả ngày</a>
            </header>
            <div class="s290-family-list"><?php echo implode('', array_map('s290_ui_event', array_slice($done, 0, 9))); ?></div>
        </section>
    </div>
<?php endif; ?>
<?php echo s290_posts_zone('Tệp ghi chú', 3); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s290-prose s290-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
