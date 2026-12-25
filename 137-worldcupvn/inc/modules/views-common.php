<?php
defined('ABSPATH') || exit;

function s268_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s268_contact_form(), 'ttl' => -1);
}
