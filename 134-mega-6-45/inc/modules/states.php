<?php
defined('ABSPATH') || exit;

function s162_state(array $feed, string $empty): string
{
    [$kind, $title, $text] = match ($feed['state']) {
        'ok' => array('', '', ''),
        'stale' => array('stale', 'Đang dùng bản lưu', 'Nguồn dữ liệu chưa phản hồi. Số liệu dưới đây được lưu lúc ' . s162_time('H:i d/m/Y', $feed['at']) . ' và có thể đã cũ.'),
        'error' => array('error', 'Chưa đọc được nguồn dữ liệu', 'Kết nối tới nguồn đang gián đoạn. Trang sẽ tự thử lại, bạn cũng có thể tải lại sau một phút.'),
        default => array('empty', 'Chưa có dữ liệu', $empty),
    };
    if ($kind === '' || $text === '') {
        return '';
    }
    return '<div class="s162-state s162-state-' . $kind . '" role="status">' . s162_icon($kind === 'empty' ? 'calendar' : 'clock', 22) . '<div><b>' . esc_html($title) . '</b><p>' . esc_html($text) . '</p></div></div>';
}

function s162_gap(string $title, string $text): string
{
    return '<div class="s162-state s162-state-gap" role="note">' . s162_icon('bolt', 22) . '<div><b>' . esc_html($title) . '</b><p>' . esc_html($text) . '</p></div></div>';
}

function s162_stamp(array $feed): string
{
    return $feed['at'] ? '<p class="s162-stamp">' . s162_icon('clock', 14) . '<span>Cập nhật <time datetime="' . esc_attr(s162_time('c', $feed['at'])) . '">' . s162_time('H:i:s', $feed['at']) . '</time> giờ Việt Nam</span></p>' : '';
}

function s162_live(string $id, string $html, bool $on = true, string $day = ''): string
{
    return '<div class="s162-nowon-zone" id="s162-' . esc_attr($id) . '"' . ($on ? ' data-live' : '') . ($day !== '' ? ' data-day="' . esc_attr($day) . '"' : '') . '>' . $html . '</div>';
}
