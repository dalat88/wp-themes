<?php
defined('ABSPATH') || exit;

function s229_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s229_contact_form(), 'ttl' => -1);
}
