<?php
defined('ABSPATH') || exit;

function s209_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s209_contact_form(), 'ttl' => -1);
}
