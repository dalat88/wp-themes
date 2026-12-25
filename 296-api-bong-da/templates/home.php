<?php
defined('ABSPATH') || exit;

$day = s192_fb_day(s192_day());
$n = s192_event_counts($day['items']);
$live = S192_Feed::get('football/live.json');
$hot = S192_Feed::get('football/hot.json');
$rows = s192_rows((array) ($hot['data']['schema']['matches'] ?? S192_MATCH), $hot['data']['matches'] ?? array());
$rows = array_values(array_filter($rows, fn ($m) => (int) $m['ts'] > time()));
$next = s192_fb_hot(40);
$next = s192_list(array_slice(s192_event_pick($next['items'], 'ns'), 0, 7), $next);
$row = $next['items'] ? current(array_filter($rows, fn ($m) => (int) $m['id'] === (int) $next['items'][0]['id'])) : false;
$row = $row ?: ($rows[0] ?? array());
$codes = array('NS' => 'Chưa đá', '1H' => 'Hiệp một', 'HT' => 'Nghỉ giữa hiệp', '2H' => 'Hiệp hai', 'ET' => 'Hiệp phụ', 'P' => 'Đang đá luân lưu', 'FT' => 'Xong sau 90 phút', 'AET' => 'Xong sau hiệp phụ', 'PEN' => 'Xong sau luân lưu', 'PST' => 'Hoãn', 'CANC' => 'Huỷ', 'ABD' => 'Bỏ dở');
?>
<section class="s192-chapter">
    <div class="s192-chapter-say">
        <p class="s192-chapter-url"><?php echo esc_html(rtrim(S192_HOST, '/')); ?></p>
        <h1>API bóng đá trả về gì, đọc thế nào</h1>
        <p class="s192-chapter-lead">Mỗi đường dẫn là một tệp JSON tĩnh, gọi bằng GET. Trang này dựng lịch, tỷ số và bảng xếp hạng từ đúng những tệp đó, nên phần mã đi kèm là dữ liệu thật vừa đọc.</p>
        <dl class="s192-facts">
            <div><dt>Phương thức</dt><dd>GET</dd></div>
            <div><dt>Kiểu trả về</dt><dd>JSON, UTF-8</dd></div>
            <div><dt>Ngày trong URL</dt><dd>Ymd, giờ Việt Nam</dd></div>
            <div><dt>Mốc giờ trận</dt><dd>Unix, tính bằng giây</dd></div>
        </dl>
        <p class="s192-chapter-go"><a class="s192-button" href="<?php echo esc_url(s192_url('api-docs')); ?>">Mở danh sách đường dẫn</a><a class="s192-plain" href="<?php echo esc_url(s192_url('schema')); ?>">Tra nghĩa từng trường</a></p>
    </div>
    <div class="s192-chapter-code">
        <?php echo $live['data'] ? s192_console(S192_HOST . 'football/live.json', s192_json(array_filter(array('meta' => array_slice((array) ($live['data']['meta'] ?? array()), 0, 9, true), 'schema' => array('matches' => array_slice((array) ($live['data']['schema']['matches'] ?? array()), 0, 12))))), 'Khối meta và 12 trường đầu của lược đồ, đọc lúc ' . s192_time('H:i:s', $live['at']) . '.') : s192_none($live, 'Tệp live.json chưa có dữ liệu.'); ?>
    </div>
</section>
<section class="s192-chapter">
    <div class="s192-chapter-say">
        <h2>Đường dẫn</h2>
        <p>Cột cuối là khoảng chờ nên có giữa hai lần gọi. Gọi dày hơn chỉ nhận lại cùng một tệp.</p>
        <?php echo s192_route_list(); ?>
    </div>
    <div class="s192-chapter-code">
        <div class="s192-pin">
            <p><b>curl</b> <code>Gọi thử lịch hôm nay</code></p>
            <pre tabindex="0"><code>curl -s \
  <?php echo esc_html(S192_HOST . s192_fb_path('fixtures', s192_day())); ?></code></pre>
        </div>
        <div class="s192-pin">
            <p><b>js</b> <code>Ghép mảng trận với tên trường</code></p>
            <pre tabindex="0"><code>const file = await fetch(url).then((r) =&gt; r.json());
const names = file.schema.matches;

const rows = file.matches.map((row) =&gt;
  Object.fromEntries(
    names.map((name, i) =&gt; [name, row[i]])
  )
);</code></pre>
        </div>
    </div>
</section>
<section class="s192-chapter">
    <div class="s192-chapter-say">
        <h2>Từ một dòng JSON tới một dòng lịch</h2>
        <p>Dòng đầu tiên bên dưới được dựng từ đoạn mã đi kèm. Các dòng sau lấy từ cùng tệp hot.json.</p>
        <?php echo $next['items'] ? '<div class="s192-stream">' . implode('', array_map('s192_ui_event', $next['items'])) . '</div>' : s192_state($next, 'Tệp hot.json lúc này không có trận sắp đá.'); ?>
        <p class="s192-chapter-go"><a class="s192-plain" href="<?php echo esc_url(s192_url('fixtures')); ?>">Lịch đủ <?php echo (int) $n['all']; ?> trận hôm nay</a><a class="s192-plain" href="<?php echo esc_url(s192_url('live')); ?>">Xem <?php echo (int) $n['live']; ?> trận đang chạy</a></p>
    </div>
    <div class="s192-chapter-code">
        <?php echo $row ? s192_console(S192_HOST . 'football/hot.json', s192_json(s192_row_fields($row)), 'Một dòng trong mảng matches, đã gắn tên trường.') : ''; ?>
    </div>
</section>
<section class="s192-chapter">
    <div class="s192-chapter-say">
        <h2>Mã trạng thái trận</h2>
        <p>Trường <code>sts</code> cho biết trận đang ở đâu. Chỉ chốt tỷ số khi gặp một trong ba mã kết thúc.</p>
        <dl class="s192-codes">
            <?php foreach ($codes as $code => $word) : ?>
                <div><dt><?php echo esc_html($code); ?></dt><dd><?php echo esc_html($word); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
    <div class="s192-chapter-code">
        <?php echo $day['items'] ? '<div class="s192-pin"><p><b>tổng hợp</b> <code>' . esc_html(s192_fb_path('fixtures', s192_day())) . '</code></p><pre tabindex="0"><code>' . s192_paint(s192_json(array('ngay' => s192_day(), 'tong_tran' => $n['all'], 'sap_da' => $n['ns'], 'dang_da' => $n['live'], 'da_xong' => $n['ft'], 'hoan_huy' => $n['off'], 'cho_nguon_chot' => $n['unk']))) . '</code></pre><p class="s192-clue">Trang tự đếm từ lịch hôm nay sau khi gom các mã.</p></div>' : s192_state($day, 'Lịch hôm nay chưa có trận để đếm.'); ?>
    </div>
</section>
<?php if (s192_posts(1)) : ?>
    <section class="s192-manual">
        <header>
            <h2>Hướng dẫn theo chương</h2>
            <a class="s192-plain" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở cả mục lục</a>
        </header>
        <?php echo s192_chapters(); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s192-prose s192-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
