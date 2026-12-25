<?php
defined('ABSPATH') || exit;

function svst_part_video_card(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$vid = (string) ($v['id'] ?? $v['video_id'] ?? '');
if (!$vid || (isset($v['embeddable']) && !$v['embeddable'])) {
    return;
}
$published = !empty($v['published_at']) ? strtotime($v['published_at']) : 0;
?>
<button type="button" class="m7-video" data-yt="<?php echo esc_attr($vid); ?>" data-title="<?php echo esc_attr($v['title']); ?>">
    <span class="m7-video-thumb">
        <img src="<?php echo esc_url(svst_yt_thumb($vid)); ?>" alt="<?php echo esc_attr($v['title']); ?>" width="320" height="180" loading="lazy" decoding="async">
        <span class="m7-video-play" aria-hidden="true"><?php echo svst_icon('play'); ?></span>
        <?php if (!empty($v['duration'])) : ?><span class="m7-video-dur"><?php echo esc_html(svst_iso_duration($v['duration'])); ?></span><?php endif; ?>
    </span>
    <span class="m7-video-title"><?php echo esc_html($v['title']); ?></span>
    <?php if ($published) : ?><span class="m7-video-meta"><?php echo esc_html(svst_ago($published)); ?></span><?php endif; ?>
</button>
<?php
}

function svst_part_video_dialog(array $__vars = []): void {
extract($__vars, EXTR_SKIP);
?>
<dialog class="m7-dialog" data-yt-dialog aria-label="Xem video">
    <div class="m7-dialog-box">
        <header class="m7-dialog-head">
            <h2 data-yt-title></h2>
            <button type="button" class="m7-icon-btn" data-yt-close aria-label="Đóng">✕</button>
        </header>
        <div class="m7-dialog-player" data-yt-player></div>
    </div>
</dialog>
<?php
}

function svst_part_stream_card(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$tag = $e['playable'] ? 'a' : 'div';
?>
<<?php echo $tag; ?> class="m7-stream<?php echo $e['live'] ? ' m7-is-live' : ''; ?><?php echo $e['playable'] ? '' : ' m7-is-disabled'; ?>"<?php echo svst_attr([
    'href' => $e['playable'] ? svst_url('streams', $e['slug']) : null,
    'aria-disabled' => $e['playable'] ? null : 'true',
    'title' => $e['playable'] ? null : 'Chưa có luồng phát',
    'data-sport' => $e['sport'],
]); ?>>
    <span class="m7-stream-top">
        <span class="m7-stream-league"<?php echo $e['league']['color'] ? ' style="--lc:' . esc_attr($e['league']['color']) . '"' : ''; ?>><?php echo esc_html($e['league']['name'] ?: (SVST_SPORT_LABELS[$e['sport']] ?? '')); ?></span>
        <?php if ($e['live']) : ?>
            <span class="m7-tag m7-tag-live"><span class="m7-dot"></span> LIVE</span>
        <?php else : ?>
            <span class="m7-tag"><?php echo esc_html(svst_time($e['ts'], 'H:i · d/m')); ?></span>
        <?php endif; ?>
    </span>
    <span class="m7-stream-teams">
        <span><?php echo svst_logo($e['home']['logo'], $e['home']['name'], 36); ?><b><?php echo esc_html($e['home']['name']); ?></b></span>
        <span class="m7-stream-vs"><?php echo $e['score'] && $e['status'] !== 'NS' ? esc_html(implode(' - ', $e['score'])) : 'VS'; ?></span>
        <?php if ($e['away']['name']) : ?><span><?php echo svst_logo($e['away']['logo'], $e['away']['name'], 36); ?><b><?php echo esc_html($e['away']['name']); ?></b></span><?php endif; ?>
    </span>
    <span class="m7-stream-foot">
        <span><?php echo $e['playable'] ? '🎙 ' . esc_html(implode(', ', array_unique(array_column($e['streams'], 'name'))) ?: 'BLV') : 'Chưa có luồng phát'; ?></span>
        <?php if ($e['views']) : ?><span>👁 <?php echo esc_html(svst_compact_number($e['views'])); ?></span><?php endif; ?>
    </span>
</<?php echo $tag; ?>>
<?php
}
