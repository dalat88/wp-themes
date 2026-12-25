<?php
defined('ABSPATH') || exit;
$utdc_link = ($args['link'] ?? 'league') === 'standings' ? 'utdc_standings_url' : 'utdc_league_url';
$utdc_groups = utdc_by_country($args['leagues'] ?? array());
if (!$utdc_groups) {
    return;
}
?>
<section class="utdc-module utdc-nations" data-directory>
    <header class="utdc-module-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utdc-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utdc_icon('search'); ?>
            <input type="search" id="utdc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utdc-module-middle utdc-nations-groups">
        <?php foreach ($utdc_groups as $g) : ?>
            <details class="utdc-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utdc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utdc_link($l)); ?>"><?php echo utdc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utdc-nations-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utdc-nationpop" data-cpop aria-labelledby="utdc-ctrypop-title">
        <header class="utdc-nationpop-caption">
            <span class="utdc-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="utdc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utdc-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utdc-nationpop-items" data-cpop-list></ul>
    </dialog>
</section>
