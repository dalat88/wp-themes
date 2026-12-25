<?php
defined('ABSPATH') || exit;

$season = s263_fb_league(3);
$table = s263_fb_table(3);
$rounds = array_filter(s263_fb_rounds($season['items']), fn ($name) => !preg_match('/loại|^Play-off$/u', (string) $name), ARRAY_FILTER_USE_KEY);
$names = array_map('strval', array_keys($rounds));
$now = $rounds ? s263_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$before = (string) ($names[(int) array_search($now, $names, true) - 1] ?? '');
$last = s263_event_pick($rounds[$before] ?? array(), 'ft');
$slots = array();
foreach ($set as $e) {
    $slots[$e['ts']][] = $e;
}
ksort($slots);
$scorers = s263_fb_scorers(3);
$finals = array_filter(array(2026 => s263_final_now(3, 2025), 2025 => s263_final_now(3, 2024)));
foreach ($finals as &$row) {
    $row[2] = preg_replace_callback('/^(\d+) - (\d+)/', fn ($x) => max($x[1], $x[2]) . '-' . min($x[1], $x[2]), $row[2]);
}
unset($row);
$clips = s263_clip_list('europa league|cúp c2', 4, 'conference|afc|châu á|sailors|trực tiếp');
$turn = fn (string $name) => s263_small_first((string) preg_replace('/^Vòng phân hạng /u', '', $name));
?>
<section class="s263-flare">
    <svg viewBox="0 0 1440 620" preserveAspectRatio="none" aria-hidden="true">
        <path class="s263-flare-back" d="M-30 470C-22 430 -5 390 -1 342C24 388 112 386 106 444C114 390 119 342 123 278C156 339 249 341 243 417C251 371 262 328 266 273C295 325 385 325 379 391C387 335 389 285 393 218C428 282 521 285 515 365C523 308 524 257 528 189C564 254 658 257 652 338C660 305 684 271 688 231C709 269 794 265 788 312C796 281 823 248 827 212C846 246 931 242 925 285C933 219 924 163 928 83C970 159 1067 165 1061 259C1069 218 1085 178 1089 128C1115 175 1203 174 1197 233C1205 193 1223 153 1227 105C1252 151 1340 149 1334 206C1342 133 1327 72 1331 -15C1377 68 1476 76 1470 180V620H-30z"/>
        <path class="s263-flare-mid" d="M-30 520C-22 481 -15 444 -11 397C14 442 91 443 85 499C93 463 104 429 108 385C131 427 207 427 201 478C209 450 227 421 231 387C249 419 322 417 316 458C324 404 318 359 322 295C356 356 438 361 432 437C440 413 462 387 466 358C481 386 553 382 547 416C555 375 561 338 565 289C591 336 668 337 662 395C670 341 663 295 667 230C701 292 784 297 778 375C786 348 806 321 810 289C826 319 899 316 893 354C901 311 905 273 909 222C936 271 1014 272 1008 333C1016 288 1019 249 1023 195C1051 246 1130 248 1124 312C1132 287 1153 260 1157 230C1173 259 1245 256 1239 292C1247 255 1257 221 1261 177C1284 218 1361 219 1355 271C1363 223 1362 181 1366 124C1396 179 1476 182 1470 250V620H-30z"/>
        <path class="s263-flare-core" d="M-30 560C-22 537 -10 514 -6 486C9 513 70 512 64 545C72 525 87 505 91 481C104 503 164 502 158 530C166 503 174 477 178 445C195 476 257 476 251 515C259 494 274 472 278 447C291 471 351 470 345 500C353 481 369 461 373 438C385 460 445 458 439 485C447 458 455 432 459 399C476 431 538 431 532 470C540 430 536 396 540 347C566 393 632 397 626 455C634 418 633 386 637 341C660 383 726 387 720 440C728 404 727 372 731 328C754 370 820 373 814 425C822 402 834 380 838 352C853 378 914 377 908 410C916 379 920 352 924 315C944 350 1007 351 1001 395C1009 371 1021 347 1025 318C1040 346 1101 345 1095 380C1103 358 1117 337 1121 311C1134 335 1195 334 1189 365C1197 345 1212 324 1216 300C1229 323 1288 321 1282 350C1290 327 1303 305 1307 278C1322 304 1382 303 1376 335C1384 294 1380 260 1384 212C1409 258 1476 262 1470 320V620H-30z"/>
    </svg>
    <div class="s263-flare-say">
        <h1>Cúp C2 <span>Europa League</span></h1>
        <p>Mùa <?php echo esc_html(s263_fb_season_name(3, $season['season'])); ?>, giờ đá Việt Nam.</p>
    </div>
    <?php if ($slots) : ?>
        <div class="s263-flare-next">
            <p><?php echo esc_html($now === '' ? '' : mb_strtoupper(mb_substr($turn($now), 0, 1)) . mb_substr($turn($now), 1)); ?></p>
            <strong><?php echo s263_time('d/m', (int) array_key_first($slots)); ?></strong>
            <span><?php echo esc_html(s263_weekday(s263_time('Y-m-d', (int) array_key_first($slots))) . ', trận đầu ' . s263_time('H:i', (int) array_key_first($slots))); ?></span>
        </div>
    <?php endif; ?>
</section>
<div class="s263-furnace">
    <section class="s263-furnace-rank">
        <h2>Bảng phân hạng</h2>
        <p>Thanh càng dài, càng sáng thì đội càng nhiều điểm.</p>
        <?php echo $table['items'] ? s263_state($table, '') . s263_rank_table($table['items'][0], 3, 0, false) . s263_rank_keys($table['items'][0]) : s263_state($table, 'Vòng phân hạng chưa có điểm số.'); ?>
        <a class="s263-fuse" href="<?php echo esc_url(s263_url('standings')); ?>">Bảng có phong độ</a>
    </section>
    <div class="s263-furnace-side">
        <?php if ($last) : ?>
            <section>
                <h2>Kết quả <?php echo esc_html($turn($before)); ?></h2>
                <div class="s263-slabs"><?php echo implode('', array_map('s263_ui_event', $last)); ?></div>
            </section>
        <?php endif; ?>
        <?php if ($finals) : ?>
            <section class="s263-finals">
                <h2>Hai đêm chung kết gần đây</h2>
                <div>
                    <?php foreach ($finals as $year => [$first, $second, $score]) : ?>
                        <p><time><?php echo (int) $year; ?></time><b><?php echo esc_html($first); ?></b> thắng <?php echo esc_html($second . ' ' . $score); ?></p>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>
    <section class="s263-nights">
<h2>Sắp tới: <?php echo esc_html($turn($now !== '' ? $now : 'Lịch đấu')); ?></h2>
<?php
$html = '';
foreach ($slots as $ts => $items) {
    $html .= '<section class="s263-slot"><h3><b>' . s263_time('H:i', (int) $ts) . '</b> ' . esc_html(s263_weekday(s263_time('Y-m-d', (int) $ts)) . ' ' . s263_time('d/m', (int) $ts)) . '</h3><div class="s263-slabs">' . implode('', array_map('s263_ui_event', $items)) . '</div></section>';
}
echo $html !== '' ? s263_live('round', s263_stamp($season) . '<div class="s263-slots">' . $html . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s263_none($season, 'Nguồn chưa xếp lượt trận tiếp theo.');
?>
<a class="s263-fuse" href="<?php echo esc_url(s263_url('rounds')); ?>">Mọi vòng của mùa này</a>
    </section>
<section class="s263-shooters">
    <div class="s263-envelope">
        <h2>Chân sút nóng nhất</h2>
        <?php if ($scorers['items']) : ?>
            <ol>
                <?php foreach (array_slice($scorers['items'], 0, 8) as $i => $p) : ?>
                    <li><b><?php echo (int) $p['goals']; ?></b><span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name']); ?></small></span></li>
                <?php endforeach; ?>
            </ol>
            <?php if ($scorers['late']) : ?>
                <p>Nguồn mới chốt số bàn sau <?php echo (int) $scorers['apps']; ?> trận, nên con số thật có thể cao hơn.</p>
            <?php endif; ?>
            <a class="s263-fuse" href="<?php echo esc_url(s263_url('scorers')); ?>">Đủ danh sách ghi bàn</a>
        <?php else : ?>
            <?php echo s263_none($scorers, 'Nguồn chưa có danh sách ghi bàn mùa này.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($clips['items']) : ?>
    <section class="s263-envelope s263-carousel">
        <h2>Xem lại</h2>
        <div class="s263-video-grid"><?php echo implode('', array_map('s263_video_card', $clips['items'])); ?></div>
    </section>
<?php endif; ?>
<div class="s263-envelope"><?php echo s263_posts_zone('Đọc bên lửa', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s263-prose s263-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
