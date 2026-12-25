<?php
defined('ABSPATH') || exit;

function s259_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s259_contact_form(), 'ttl' => -1);
}
