<?php
defined('ABSPATH') || exit;

function s217_state(array $feed, string $empty): string
{
    [$kind, $title, $text] = match ($feed['state']) {
        'ok' => array('', '', ''),
        'stale' => array('stale', 'Đang dùng bản lưu', 'Nguồn dữ liệu chưa phản hồi. Số liệu dưới đây được lưu lúc ' . s217_time('H:i d/m/Y', $feed['at']) . ' và có thể đã cũ.'),
        'error' => array('error', 'Chưa đọc được nguồn dữ liệu', 'Kết nối tới nguồn đang gián đoạn. Trang sẽ tự thử lại, bạn cũng có thể tải lại sau một phút.'),
        default => array('empty', 'Chưa có dữ liệu', $empty),
    };
    if ($kind === '' || $text === '') {
        return '';
    }
    return '<div class="s217-state s217-state-' . $kind . '" role="status">' . s217_icon($kind === 'empty' ? 'calendar' : 'clock', 22) . '<div><b>' . esc_html($title) . '</b><p>' . esc_html($text) . '</p></div></div>';
}

function s217_none(array $feed, string $empty): string
{
    return s217_state($feed['state'] === 'ok' ? array('state' => 'empty') + $feed : $feed, $empty);
}

function s217_gap(string $title, string $text): string
{
    return '<div class="s217-state s217-state-gap" role="note">' . s217_icon('bolt', 22) . '<div><b>' . esc_html($title) . '</b><p>' . esc_html($text) . '</p></div></div>';
}

function s217_stamp(array $feed): string
{
    return $feed['at'] ? '<p class="s217-stamp">' . s217_icon('clock', 14) . '<span>Cập nhật <time datetime="' . esc_attr(s217_time('c', $feed['at'])) . '">' . s217_time('H:i:s', $feed['at']) . '</time> giờ Việt Nam</span></p>' : '';
}

function s217_live(string $id, string $html, bool $on = true, string $day = ''): string
{
    return '<div class="s217-onlive-zone" id="s217-' . esc_attr($id) . '"' . ($on ? ' data-live' : '') . ($day !== '' ? ' data-day="' . esc_attr($day) . '"' : '') . '>' . $html . '</div>';
}
