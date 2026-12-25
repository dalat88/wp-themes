<?php
defined('ABSPATH') || exit;

function svpu_view_fixtures(): void {

$ctx = svpu_ctx();
$is_results = $ctx['route'] === 'results';
$day = $ctx['day'];
$label = $is_results ? 'Kết quả' : 'Lịch thi đấu';
$default = $is_results ? 'done' : 'all';
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svpu_page_head(
            "$label bóng đá " . mb_strtolower(svpu_day_label($day)) . ($day === svpu_day() || $day === svpu_day(1) || $day === svpu_day(-1) ? ' ' . svpu_dm($day, 'd/m/Y') : ''),
            sprintf('%s · %d trận · %d giải đấu', svpu_day_long($day), $ctx['count']['all'], count($ctx['groups'])),
            [svpu_section_label($is_results ? 'results' : 'fixtures') => '']
        ); ?>
        <?php svpu_part('day-strip', ['route' => $ctx['route'], 'day' => $day]); ?>
    </div>
    <div class="m7-wrap m7-layout has-rail">
        <aside class="m7-layout-rail"><?php svpu_part('league-nav'); ?></aside>
        <div class="m7-layout-main">
            <?php if ($ctx['groups']) {
                svpu_part('match-toolbar', ['count' => $ctx['count'], 'default' => $default]);
            }
            svpu_part('match-list', [
                'groups' => $ctx['groups'],
                'lm' => $ctx['feed']['lm'],
                'filter' => $default,
                'empty' => 'Chưa có dữ liệu trận đấu cho ngày này.',
                'scores_day' => $day >= svpu_day(-1) && $day <= svpu_day() ? $day : '',
            ]); ?>
        </div>
        <aside class="m7-layout-side">
            <?php svpu_part('side-widgets', ['only' => $is_results ? ['standings', 'upcoming'] : ['standings', 'results']]); ?>
        </aside>
    </div>
</main>
<?php
get_footer();
}

function svpu_view_odds(): void {

$ctx = svpu_ctx();
$day = $ctx['day'];
$total = array_sum(array_map(static fn ($g) => count($g['matches']), $ctx['groups']));
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svpu_page_head(
            'Tỷ lệ kèo bóng đá ' . mb_strtolower(svpu_day_label($day)) . ' ' . svpu_dm($day, 'd/m/Y'),
            sprintf('%d trận · %s', $total, $ctx['bookmaker'] ? $ctx['bookmaker']['name'] : 'Tổng hợp ' . count($ctx['bookmakers']) . ' nguồn giá'),
            [svpu_section_label('odds') => '']
        ); ?>
        <div class="m7-oddsbar">
            <div class="m7-subtabs">
                <a class="m7-subtabs-item m7-is-active" href="<?php echo esc_url(svpu_url('odds')); ?>" aria-current="page">Kèo theo ngày</a>
                <a class="m7-subtabs-item" href="<?php echo esc_url(svpu_url('odds-live')); ?>"><span class="m7-dot"></span> Kèo trực tiếp</a>
            </div>
            <?php if ($ctx['groups']) : ?>
                <label class="m7-search">
                    <?php echo svpu_icon('search'); ?>
                    <input type="search" placeholder="Tìm giải, quốc gia…" data-league-search aria-label="Tìm giải đấu">
                </label>
            <?php endif; ?>
        </div>
        <div class="m7-daysbar">
            <?php svpu_part('day-strip', ['route' => 'odds', 'day' => $day, 'from' => -1, 'to' => 5]); ?>
            <?php if ($ctx['bookmakers']) :
                $base = svpu_url_odds($day); ?>
                <label class="m7-select m7-booksel">
                    <span class="screen-reader-text">Chọn nguồn giá</span>
                    <select data-nav-select aria-label="Chọn nguồn giá">
                        <option value="<?php echo esc_url($base); ?>">Tổng hợp các nguồn</option>
                        <?php foreach ($ctx['bookmakers'] as $b) : ?>
                            <option value="<?php echo esc_url(svpu_url_odds($day, $b['slug'])); ?>"<?php selected(($ctx['bookmaker']['id'] ?? 0) === $b['id']); ?>><?php echo esc_html($b['name'] . ' (' . (int) $b['matches'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </div>
    </div>
    <div class="m7-wrap">
        <div class="m7-oddslist" data-matchlist data-show="all"<?php echo $day === svpu_day() ? svpu_attr(['data-scores' => $day]) : ''; ?>>
            <?php
            if (!$ctx['groups']) {
                svpu_empty('Chưa có tỷ lệ kèo cho ngày này.', '📊');
            }
            foreach ($ctx['groups'] as $group) {
                svpu_part('odds-group', ['group' => $group, 'full' => true]);
            } ?>
            <div class="m7-empty m7-empty-filter" hidden data-filter-empty><p>Không có giải nào khớp.</p></div>
        </div>
    </div>
</main>
<?php
get_footer();
}

function svpu_view_odds_live(): void {

$ctx = svpu_ctx();
$total = array_sum(array_map(static fn ($g) => count($g['matches']), $ctx['groups']));
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svpu_page_head('Tỷ lệ kèo trực tiếp', "$total trận đang có kèo · tự động cập nhật", [svpu_section_label('odds') => svpu_url('odds'), 'Trực tiếp' => '']); ?>
        <div class="m7-subtabs">
            <a class="m7-subtabs-item" href="<?php echo esc_url(svpu_url('odds')); ?>">Kèo theo ngày</a>
            <a class="m7-subtabs-item m7-is-active" href="<?php echo esc_url(svpu_url('odds-live')); ?>" aria-current="page"><span class="m7-dot"></span> Kèo trực tiếp</a>
        </div>
    </div>
    <div class="m7-wrap" data-swap="odds-live" data-refresh="30">
        <div class="m7-oddslist m7-oddslist-live">
            <?php
            if (!$ctx['groups']) {
                svpu_empty('Hiện không có trận nào đang mở kèo trực tiếp.', '📊');
            }
            foreach ($ctx['groups'] as $group) {
                svpu_part('odds-group', ['group' => $group]);
            } ?>
        </div>
        <?php if ($ctx['updated']) : ?><p class="m7-updated">Cập nhật lúc <?php echo esc_html(svpu_time($ctx['updated'], 'H:i:s')); ?></p><?php endif; ?>
    </div>
</main>
<?php
get_footer();
}

function svpu_view_results(): void {
    svpu_view_fixtures();
}

svpu_view();
