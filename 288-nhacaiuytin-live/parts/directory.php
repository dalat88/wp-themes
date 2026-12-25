<?php
defined('ABSPATH') || exit;
$utlv_link = ($args['link'] ?? 'league') === 'standings' ? 'utlv_standings_url' : 'utlv_league_url';
$utlv_groups = utlv_by_country($args['leagues'] ?? array());
if (!$utlv_groups) {
    return;
}
?>
<section class="utlv-unit utlv-nations" data-directory>
    <header class="utlv-unit-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utlv-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utlv_icon('search'); ?>
            <input type="search" id="utlv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utlv-unit-core utlv-nations-groups">
        <?php foreach ($utlv_groups as $g) : ?>
            <details class="utlv-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utlv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utlv_link($l)); ?>"><?php echo utlv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utlv-nations-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utlv-nationpop" data-cpop aria-labelledby="utlv-ctrypop-title">
        <header class="utlv-nationpop-header">
            <span class="utlv-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="utlv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utlv-nationpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utlv-nationpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
