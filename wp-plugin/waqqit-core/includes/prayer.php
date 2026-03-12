<?php
if (!defined('ABSPATH')) exit;

require_once WAQQIT_CORE_PATH . 'includes/praytimes.php';

function waqqit_time_round5($hhmm) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return $hhmm;
  $h = intval($m[1]); $min = intval($m[2]);
  $total = $h * 60 + $min;
  $rounded = intdiv($total + 2, 5) * 5; // nearest 5 minutes
  $rounded = $rounded % (24 * 60);
  $rh = intdiv($rounded, 60);
  $rm = $rounded % 60;
  return sprintf('%02d:%02d', $rh, $rm);
}

function waqqit_time_add_minutes($hhmm, $delta) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return $hhmm;
  $h = intval($m[1]); $min = intval($m[2]);
  $total = ($h * 60 + $min + intval($delta)) % (24 * 60);
  if ($total < 0) $total += 24 * 60;
  $rh = intdiv($total, 60);
  $rm = $total % 60;
  return sprintf('%02d:%02d', $rh, $rm);
}

function waqqit_prayer_cache_get($date_ymd, $city, $country, $method_id, $school) {
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $sql = $wpdb->prepare(
    "SELECT timings_json, source FROM `$table`
     WHERE date_ymd=%s AND city=%s AND country=%s AND method_id=%d AND school=%d
     LIMIT 1",
    $date_ymd, $city, $country, intval($method_id), intval($school)
  );
  $row = $wpdb->get_row($sql, ARRAY_A);
  if (!$row) return null;
  $timings = json_decode($row['timings_json'], true);
  if (!is_array($timings)) return null;
  return array('timings' => $timings, 'source' => $row['source']);
}

function waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $timings, $source) {
  global $wpdb;
  $table = waqqit_core_table(WAQQIT_CORE_TABLE_PRAYER_CACHE_SUFFIX);
  $now = gmdate('Y-m-d H:i:s');

  $wpdb->query($wpdb->prepare(
    "DELETE FROM `$table` WHERE date_ymd=%s AND city=%s AND country=%s AND method_id=%d AND school=%d",
    $date_ymd, $city, $country, intval($method_id), intval($school)
  ));

  $wpdb->insert($table, array(
    'date_ymd' => $date_ymd,
    'city' => $city,
    'country' => $country,
    'method_id' => intval($method_id),
    'school' => intval($school),
    'timings_json' => wp_json_encode($timings),
    'source' => sanitize_text_field($source),
    'fetched_at' => $now,
  ), array('%s','%s','%s','%d','%d','%s','%s','%s'));
}

function waqqit_prayer_fetch_aladhan($date_ymd, $city, $country, $method_id, $school) {
  $dt = DateTime::createFromFormat('Y-m-d', $date_ymd, new DateTimeZone('UTC'));
  if (!$dt) return null;
  $date_param = $dt->format('d-m-Y');

  $url = add_query_arg(array(
    'city' => $city,
    'country' => $country,
    'method' => intval($method_id),
    'school' => intval($school),
  ), "https://api.aladhan.com/v1/timingsByCity/$date_param");

  $resp = wp_remote_get($url, array(
    'timeout' => 8,
    'redirection' => 2,
    'headers' => array('Accept' => 'application/json'),
  ));
  if (is_wp_error($resp)) return null;
  $code = wp_remote_retrieve_response_code($resp);
  if ($code < 200 || $code >= 300) return null;

  $body = wp_remote_retrieve_body($resp);
  $json = json_decode($body, true);
  if (!is_array($json)) return null;
  if (!isset($json['data']['timings']) || !is_array($json['data']['timings'])) return null;

  $raw = $json['data']['timings'];
  $keys = array('Fajr','Dhuhr','Asr','Maghrib','Isha');
  $out = array();
  foreach ($keys as $k) {
    if (!isset($raw[$k])) return null;
    if (preg_match('/^(\d{2}:\d{2})/', $raw[$k], $m)) $out[$k] = $m[1];
    else return null;
  }
  return $out;
}

function waqqit_prayer_local_fallback($date_ymd, $lat, $lng, $tz, $method_id) {
  $calc = new Waqqit_Prays($lat, $lng, $tz, $method_id);
  return $calc->calculate($date_ymd);
}

function waqqit_prayer_get_timings($date_ymd, $settings) {
  $city = sanitize_text_field($settings['city'] ?? 'Cairo');
  $country = sanitize_text_field($settings['country'] ?? 'Egypt');
  $method_id = intval($settings['method_id'] ?? 5);
  $school = intval($settings['school'] ?? 0);

  $cache = waqqit_prayer_cache_get($date_ymd, $city, $country, $method_id, $school);
  if ($cache) return array('timings' => $cache['timings'], 'source' => 'cache:' . $cache['source']);

  $api = waqqit_prayer_fetch_aladhan($date_ymd, $city, $country, $method_id, $school);
  if ($api) {
    waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $api, 'aladhan');
    return array('timings' => $api, 'source' => 'aladhan');
  }

  $lat = floatval($settings['lat'] ?? 30.0444);
  $lng = floatval($settings['lng'] ?? 31.2357);
  $tz  = floatval($settings['tz']  ?? 2.0);

  $local = waqqit_prayer_local_fallback($date_ymd, $lat, $lng, $tz, $method_id);
  if ($local) {
    waqqit_prayer_cache_put($date_ymd, $city, $country, $method_id, $school, $local, 'local_fallback');
    return array('timings' => $local, 'source' => 'local_fallback');
  }

  return array('timings' => null, 'source' => 'none');
}

function waqqit_prayer_timings_to_anchors($timings) {
  if (!is_array($timings)) return array();
  $anchors = array();
  $map = array('Fajr'=>'fajr','Dhuhr'=>'dhuhr','Asr'=>'asr','Maghrib'=>'maghrib','Isha'=>'isha');
  foreach ($map as $k => $id) {
    if (!isset($timings[$k])) continue;
    $adhan = $timings[$k];
    $start = waqqit_time_round5(waqqit_time_add_minutes($adhan, -5));
    $end   = waqqit_time_round5(waqqit_time_add_minutes($adhan, 10));
    $anchors[] = array(
      'id'=>$id,'type'=>'prayer','name'=>$k,'adhan'=>$adhan,'start'=>$start,'end'=>$end
    );
  }
  return $anchors;
}
