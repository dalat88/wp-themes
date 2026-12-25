<?php
defined('ABSPATH') || exit;

function s207_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s207_contact_form(), 'ttl' => -1);
}
