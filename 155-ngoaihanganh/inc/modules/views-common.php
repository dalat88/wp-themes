<?php
defined('ABSPATH') || exit;

function s261_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s261_contact_form(), 'ttl' => -1);
}
