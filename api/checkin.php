<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

verify_csrf_token();

$member = find_member_by_identifier((string) input('identifier', ''));

if (!$member) {
    json_response(['ok' => false, 'message' => 'Member not found.'], 404);
}

$result = record_attendance_check_in((int) $member['id'], (string) input('method', 'manual'), auth_id(), trim((string) input('notes', '')));
json_response($result, 200);
