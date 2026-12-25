<?php
defined('ABSPATH') || exit;

function svbx_part_league_head(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$links ??= [];
$base ??= '';
?>
<header class="m7-card m7-leaguehead">
    <?php echo svbx_league_logo($league, 56); ?>
    <div class="m7-leaguehead-text">
        <h2><?php echo esc_html(svbx_league_name($league)); ?></h2>
        <p><?php echo esc_html($meta); ?></p>
    </div>
    <div class="m7-leaguehead-tools">
        <?php svbx_part('season-select', ['league' => (int) $league['id'], 'seasons' => $seasons, 'season' => $season, 'base' => $base]); ?>
        <?php foreach ($links as $label => $url) :
            if ($url) : ?>
                <a class="m7-btn m7-btn-ghost" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php else : ?>
                <span class="m7-btn m7-btn-ghost m7-is-disabled" aria-disabled="true"><?php echo esc_html($label); ?></span>
            <?php endif;
        endforeach; ?>
    </div>
</header>
<?php
}

function svbx_part_league_nav(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$catalog = svbx_league_catalog();
?>
<nav class="m7-card m7-rail" aria-label="Giải đấu hàng đầu">
    <h2 class="m7-rail-title">Giải hàng đầu</h2>
    <ul class="m7-rail-list">
        <?php foreach (svbx_top_leagues() as $id => $short) :
            $league = $catalog[$id] ?? ['id' => $id, 'name' => $short]; ?>
            <li><a href="<?php echo esc_url(svbx_url_league($league)); ?>"><?php echo svbx_league_logo($league, 22); ?><span><?php echo esc_html(svbx_league_name($league)); ?></span></a></li>
        <?php endforeach; ?>
    </ul>
    <a class="m7-rail-more" href="<?php echo esc_url(svbx_url('leagues')); ?>">Tất cả giải đấu <?php echo svbx_icon('chev'); ?></a>
</nav>
<?php
}

function svbx_part_browse_nav(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$current ??= 0;
?>
<nav class="m7-card m7-browse-nav" aria-label="Chọn giải đấu">
    <label class="m7-search m7-search-block">
        <?php echo svbx_icon('search'); ?>
        <input type="search" placeholder="Tìm giải, quốc gia…" data-dir-search aria-label="Tìm giải đấu">
    </label>
    <h2 class="m7-rail-title">Giải hàng đầu</h2>
    <ul class="m7-rail-list">
        <?php foreach ($featured as $l) : ?>
            <li><a class="<?php echo (int) $l['id'] === $current ? 'm7-is-active' : ''; ?>" href="<?php echo esc_url(svbx_url_league($l, $base)); ?>"<?php echo (int) $l['id'] === $current ? ' aria-current="page"' : ''; ?>><?php echo svbx_league_logo($l, 22); ?><span><?php echo esc_html(svbx_league_name($l)); ?></span></a></li>
        <?php endforeach; ?>
    </ul>
    <h2 class="m7-rail-title">Theo quốc gia</h2>
    <div class="m7-browse-countries" data-directory>
        <?php foreach ($countries as $country => $leagues) :
            $first = $leagues[0];
            $open = in_array($current, array_map('intval', array_column($leagues, 'id')), true); ?>
            <details class="m7-country"<?php echo $open ? ' open' : ''; ?>>
                <summary>
                    <?php echo !empty($first['flag']) ? svbx_flag($first['flag'], 18, (string) ($first['country'] ?? '')) : svbx_logo('', $country, 18); ?>
                    <b><?php echo esc_html($country); ?></b>
                    <span class="m7-country-n"><?php echo count($leagues); ?></span>
                </summary>
                <ul>
                    <?php foreach ($leagues as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents(svbx_league_name($l) . ' ' . $l['name'] . ' ' . $country))); ?>">
                            <a class="<?php echo (int) $l['id'] === $current ? 'm7-is-active' : ''; ?>" href="<?php echo esc_url(svbx_url_league($l, $base)); ?>"><span><?php echo esc_html(svbx_league_name($l)); ?></span></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
    </div>
</nav>
<?php
}

function svbx_part_league_directory(array $__vars = []): void {
extract($__vars, EXTR_SKIP);
?>
<section class="m7-section">
    <header class="m7-section-head">
        <h2 class="m7-heading">Theo quốc gia</h2>
        <label class="m7-search">
            <?php echo svbx_icon('search'); ?>
            <input type="search" placeholder="Tìm giải, quốc gia…" data-dir-search aria-label="Tìm giải đấu">
        </label>
    </header>
    <div class="m7-card m7-directory" data-directory>
        <?php foreach ($countries as $country => $leagues) :
            $first = $leagues[0]; ?>
            <details class="m7-country">
                <summary>
                    <?php echo !empty($first['flag']) ? svbx_flag($first['flag'], 20, (string) ($first['country'] ?? '')) : svbx_logo('', $country, 20); ?>
                    <b><?php echo esc_html($country); ?></b>
                    <span class="m7-country-n"><?php echo count($leagues); ?></span>
                </summary>
                <ul>
                    <?php foreach ($leagues as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents(svbx_league_name($l) . ' ' . $l['name'] . ' ' . $country))); ?>">
                            <a href="<?php echo esc_url(svbx_url_league($l, $base)); ?>">
                                <span><?php echo esc_html(svbx_league_name($l)); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
    </div>
</section>
<?php
}

function svbx_part_season_select(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

if (count($seasons) < 2 || empty($base)) {
    return;
}
$latest = (int) max($seasons);
?>
<label class="m7-select">
    <span class="screen-reader-text">Mùa giải</span>
    <select data-nav-select aria-label="Chọn mùa giải">
        <?php foreach ($seasons as $y) : ?>
            <option value="<?php echo esc_url(svbx_url_season($base, (int) $y, $latest)); ?>"<?php selected($y, $season); ?>>Mùa <?php echo esc_html(SVBX_API::season($league, (int) $y, $latest)); ?></option>
        <?php endforeach; ?>
    </select>
</label>
<?php
}

function svbx_part_standings_table(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$highlight ??= [];
$compact ??= false;
$zones = [];
foreach ($groups as $group) {
    foreach ($group['rows'] as $r) {
        if ($r['zone']) {
            $zones[$r['zone']] ??= svbx_zone_text((string) $r['desc']);
        }
    }
}
$note = '<b>ST</b> số trận · <b>T/H/B</b> thắng/hòa/bại<br><b>BT</b> bàn thắng:bàn thua · <b>HS</b> hiệu số · <b>Đ</b> điểm';
foreach ($compact ? [] : $zones as $zone => $text) {
    $note .= '<br><span class="m7-rank m7-rank-dot m7-zone-' . esc_attr($zone) . '"></span> ' . esc_html($text);
}
?>
<div class="m7-standings<?php echo $compact ? ' m7-is-compact' : ''; ?>">
    <?php foreach ($groups as $group) : ?>
        <div class="m7-table-wrap">
            <?php if (count($groups) > 1 && $group['name']) : ?>
                <h3 class="m7-table-title"><?php echo esc_html(str_replace('Group', 'Bảng', $group['name'])); ?></h3>
            <?php endif; ?>
            <table class="m7-table">
                <thead>
                    <tr>
                        <th class="m7-is-rank">#</th>
                        <th class="m7-is-team">Đội<?php echo svbx_tip($note, 'Chú thích bảng xếp hạng'); ?></th>
                        <th title="Số trận">ST</th>
                        <?php if (!$compact) : ?>
                            <th title="Thắng">T</th><th title="Hòa">H</th><th title="Bại">B</th>
                            <th class="m7-hide-svbx" title="Bàn thắng:bàn thua">BT</th>
                        <?php endif; ?>
                        <th title="Hiệu số">HS</th>
                        <th class="m7-is-pts" title="Điểm">Đ</th>
                        <?php if (!$compact) : ?><th class="m7-hide-svbx m7-is-form">Phong độ</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($group['rows'] as $r) : ?>
                        <tr class="<?php echo in_array((int) $r['tid'], array_map('intval', $highlight), true) ? 'm7-is-hl' : ''; ?>">
                            <td class="m7-is-rank"><span class="m7-rank<?php echo $r['zone'] ? ' m7-zone-' . esc_attr($r['zone']) : ''; ?>"><?php echo (int) $r['rk']; ?></span></td>
                            <td class="m7-is-team">
                                <?php echo svbx_team_logo($r['team'], 20); ?>
                                <span><?php echo esc_html($r['team']['name']); ?></span>
                            </td>
                            <td><?php echo (int) $r['pl']; ?></td>
                            <?php if (!$compact) : ?>
                                <td><?php echo (int) $r['w']; ?></td><td><?php echo (int) $r['d']; ?></td><td><?php echo (int) $r['l']; ?></td>
                                <td class="m7-hide-svbx"><?php echo (int) $r['gf'] . ':' . (int) $r['ga']; ?></td>
                            <?php endif; ?>
                            <td><?php echo ((int) $r['gd'] > 0 ? '+' : '') . (int) $r['gd']; ?></td>
                            <td class="m7-is-pts"><b><?php echo (int) $r['pts']; ?></b></td>
                            <?php if (!$compact) : ?>
                                <td class="m7-hide-svbx m7-is-form">
                                    <span class="m7-form">
                                        <?php foreach (str_split((string) $r['form']) as $f) :
                                            if (!$f) {
                                                continue;
                                            } ?>
                                            <i class="m7-f-<?php echo esc_attr(strtolower($f)); ?>"><?php echo esc_html(['W' => 'T', 'D' => 'H', 'L' => 'B'][$f] ?? $f); ?></i>
                                        <?php endforeach; ?>
                                    </span>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
</div>
<?php
}
