<?php
defined('ABSPATH') || exit;

function s270_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s270_contact_form(), 'ttl' => -1);
}
