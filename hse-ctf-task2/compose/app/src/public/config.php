<?php
/**
 * BotnetV2 — runtime configuration.
 *
 * INTERNAL. Не коммитить наружу. Не выкладывать в публичные backups.
 */

const C2_VERSION             = '2.4.1';
const C2_CODENAME            = 'fenrir';
const C2_REGION              = 'eu-central-1';
const C2_BOT_LIMIT           = 50000;
const C2_HEARTBEAT_INTERVAL  = 30;     // seconds
const C2_RELAY_TIMEOUT       = 8;      // seconds

// Параметры подключения к telemetry-БД. Не флаг, не трогать без согласования.
const C2_DB_HOST             = 'pgsql.c2.internal';
const C2_DB_USER             = 'c2_master';
const C2_DB_PASS             = 'KP8x@Lm2Vne#';   // rotate quarterly
const C2_DB_NAME             = 'c2_telemetry';

// Релей-ноды по регионам — фейковые адреса, никуда реально не ходят.
$C2_NODES = [
    'eu-central-1' => 'https://relay-eu1.c2.internal/heartbeat',
    'us-east-1'    => 'https://relay-us1.c2.internal/heartbeat',
    'ap-south-1'   => 'https://relay-ap1.c2.internal/heartbeat',
    'sa-east-1'    => 'https://relay-sa1.c2.internal/heartbeat',
];

// Полностью внутренний хелпер: версионирует ответы fingerprint'ом сборки.
function c2_build_tag(): string {
    return C2_CODENAME . '-' . C2_VERSION . '+' . substr(md5(__FILE__), 0, 6);
}
