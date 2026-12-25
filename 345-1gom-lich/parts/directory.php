<?php
defined('ABSPATH') || exit;
$goli_link = ($args['link'] ?? 'league') === 'standings' ? 'goli_standings_url' : 'goli_league_url';
$goli_groups = goli_by_country($args['leagues'] ?? array());
if (!$goli_groups) {
    return;
}
?>
<section class="goli-block goli-lands" data-directory>
    <header class="goli-block-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="goli-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo goli_icon('search'); ?>
            <input type="search" id="goli-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="goli-block-content goli-lands-groups">
        <?php foreach ($goli_groups as $g) : ?>
            <details class="goli-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo goli_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($goli_link($l)); ?>"><?php echo goli_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="goli-lands-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="goli-regionpop" data-cpop aria-labelledby="goli-ctrypop-title">
        <header class="goli-regionpop-capline">
            <span class="goli-regionpop-nationflag" data-cpop-flag></span>
            <div><h3 id="goli-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="goli-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="goli-regionpop-items" data-cpop-list></ul>
    </dialog>
</section>
