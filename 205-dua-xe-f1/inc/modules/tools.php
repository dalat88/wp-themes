<?php
defined('ABSPATH') || exit;

function s180_tool(string $name): string
{
    $fn = 's180_tool_' . $name;
    return $fn();
}

function s180_tool_box(string $name, string $title, string $lead, string $body): string
{
    return '<section class="s180-tool" data-tool="' . esc_attr($name) . '"><h2 class="s180-section-title">' . esc_html($title) . '</h2><p class="s180-notehint">' . esc_html($lead) . '</p>' . $body . '</section>';
}

function s180_tool_f1(): string
{
    $rows = '';
    for ($i = 1; $i <= 6; $i++) {
        $rows .= '<tr><th scope="row">Chặng ' . $i . '</th><td><input type="number" min="1" max="22" inputmode="numeric" data-place aria-label="Hạng chặng ' . $i . '"></td><td><input type="number" min="1" max="22" inputmode="numeric" data-sprint aria-label="Hạng chạy nước rút ' . $i . '"></td><td><output data-points>0</output></td></tr>';
    }
    return s180_tool_box('f1', 'Tính điểm tay đua', 'Nhập hạng về đích. Chặng chính tính 25, 18, 15, 12, 10, 8, 6, 4, 2, 1. Chạy nước rút tính 8 tới 1 cho tám hạng đầu.', '<div class="s180-slider"><table class="s180-table"><thead><tr><th scope="col">Chặng</th><th scope="col">Hạng chặng chính</th><th scope="col">Hạng nước rút</th><th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div><p class="s180-tool-say" aria-live="polite">Tổng <output data-total>0</output> điểm</p>');
}

function s180_view_tool(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s180_tool((string) $args['tool']), 'ttl' => 3600);
}
