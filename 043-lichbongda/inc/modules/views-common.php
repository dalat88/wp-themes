<?php
defined('ABSPATH') || exit;

function s211_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s211_contact_form(), 'ttl' => -1);
}
