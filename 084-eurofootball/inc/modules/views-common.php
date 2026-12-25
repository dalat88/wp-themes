<?php
defined('ABSPATH') || exit;

function s269_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s269_contact_form(), 'ttl' => -1);
}
