<?php
if (!defined('ABSPATH')) exit;

function waqqit_deep_ksort($value) {
  if (is_array($value)) {
    $is_assoc = array_keys($value) !== range(0, count($value) - 1);
    if ($is_assoc) {
      ksort($value);
      foreach ($value as $k => $v) $value[$k] = waqqit_deep_ksort($v);
      return $value;
    }
    $out = array();
    foreach ($value as $v) $out[] = waqqit_deep_ksort($v);
    return $out;
  }
  return $value;
}

function waqqit_canonicalize_inputs($inputs) {
  $out = $inputs;

  $tasks = $out['tasks'] ?? array();
  if (is_array($tasks)) {
    usort($tasks, function($a, $b) {
      $pa = intval($a['priority'] ?? 0);
      $pb = intval($b['priority'] ?? 0);
      if ($pa !== $pb) return ($pb <=> $pa);
      $ta = strtolower(strval($a['title'] ?? ''));
      $tb = strtolower(strval($b['title'] ?? ''));
      if ($ta !== $tb) return ($ta <=> $tb);
      $da = intval($a['duration_min'] ?? 0);
      $db = intval($b['duration_min'] ?? 0);
      return ($da <=> $db);
    });
  }
  $out['tasks'] = $tasks;

  $anchors = $out['anchors'] ?? array();
  if (is_array($anchors)) {
    usort($anchors, function($a, $b) {
      $sa = strval($a['start'] ?? '00:00');
      $sb = strval($b['start'] ?? '00:00');
      if ($sa !== $sb) return ($sa <=> $sb);
      return (strval($a['id'] ?? '') <=> strval($b['id'] ?? ''));
    });
  }
  $out['anchors'] = $anchors;

  $out['date_ymd'] = sanitize_text_field($out['date_ymd'] ?? gmdate('Y-m-d'));
  return $out;
}

function waqqit_inputs_hash($canonical_inputs) {
  $sorted = waqqit_deep_ksort($canonical_inputs);
  $json = wp_json_encode($sorted, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  return hash('sha256', $json);
}

function waqqit_hhmm_to_minutes($hhmm) {
  if (!preg_match('/^(\d{2}):(\d{2})$/', $hhmm, $m)) return 0;
  return intval($m[1]) * 60 + intval($m[2]);
}

function waqqit_minutes_to_hhmm($min) {
  $min = $min % (24*60);
  if ($min < 0) $min += 24*60;
  $h = intdiv($min, 60);
  $m = $min % 60;
  return sprintf('%02d:%02d', $h, $m);
}

function waqqit_build_dayplan($inputs) {
  $inputs = waqqit_canonicalize_inputs($inputs);
  $hash = waqqit_inputs_hash($inputs);

  $date = $inputs['date_ymd'];
  $sleep_start = sanitize_text_field($inputs['sleep_start'] ?? '23:00');
  $sleep_end = sanitize_text_field($inputs['sleep_end'] ?? '06:00');
  $anchors = $inputs['anchors'] ?? array();
  $tasks = $inputs['tasks'] ?? array();

  $busy = array();

  $ss = waqqit_hhmm_to_minutes($sleep_start);
  $se = waqqit_hhmm_to_minutes($sleep_end);
  if ($se <= $ss) {
    $busy[] = array('type'=>'sleep','start'=>$ss,'end'=>1440,'label'=>'Sleep');
    $busy[] = array('type'=>'sleep','start'=>0,'end'=>$se,'label'=>'Sleep');
  } else {
    $busy[] = array('type'=>'sleep','start'=>$ss,'end'=>$se,'label'=>'Sleep');
  }

  foreach ($anchors as $a) {
    $busy[] = array(
      'type'=>'anchor',
      'start'=>waqqit_hhmm_to_minutes($a['start']),
      'end'=>waqqit_hhmm_to_minutes($a['end']),
      'label'=>strval($a['name'] ?? 'Anchor'),
      'meta'=>$a
    );
  }

  usort($busy, fn($x,$y) => $x['start'] <=> $y['start']);

  $merged = array();
  foreach ($busy as $b) {
    if (!$merged) { $merged[] = $b; continue; }
    $last_i = count($merged)-1;
    $last = $merged[$last_i];
    if ($b['start'] <= $last['end']) {
      $merged[$last_i]['end'] = max($last['end'], $b['end']);
    } else {
      $merged[] = $b;
    }
  }

  $free = array();
  $cursor = 0;
  foreach ($merged as $b) {
    if ($cursor < $b['start']) $free[] = array('start'=>$cursor,'end'=>$b['start']);
    $cursor = max($cursor, $b['end']);
  }
  if ($cursor < 1440) $free[] = array('start'=>$cursor,'end'=>1440);

  $scheduled = array();
  $break_min = 5;

  foreach ($tasks as $t) {
    $title = sanitize_text_field($t['title'] ?? 'Task');
    $dur = max(5, intval($t['duration_min'] ?? 30));
    $id = sanitize_key($t['id'] ?? strtolower(preg_replace('/\s+/', '-', $title)));

    $placed = false;
    for ($i=0; $i<count($free); $i++) {
      $win = $free[$i];
      if (($win['end'] - $win['start']) >= $dur) {
        $task_start = $win['start'];
        $task_end = $win['start'] + $dur;

        $scheduled[] = array(
          'id'=>$id,'type'=>'task','title'=>$title,
          'start'=>waqqit_minutes_to_hhmm($task_start),
          'end'=>waqqit_minutes_to_hhmm($task_end),
          'duration_min'=>$dur
        );

        $new_start = min($win['end'], $task_end + $break_min);
        if ($new_start >= $win['end']) array_splice($free, $i, 1);
        else $free[$i]['start'] = $new_start;

        $placed = true;
        break;
      }
    }

    if (!$placed) {
      $scheduled[] = array(
        'id'=>$id,'type'=>'task','title'=>$title,
        'start'=>null,'end'=>null,
        'duration_min'=>$dur,'status'=>'unscheduled'
      );
    }
  }

  $blocks = array();
  foreach ($merged as $b) {
    $blocks[] = array(
      'type'=>$b['type'],
      'title'=>$b['label'],
      'start'=>waqqit_minutes_to_hhmm($b['start']),
      'end'=>waqqit_minutes_to_hhmm($b['end']),
      'meta'=>$b['meta'] ?? null
    );
  }
  foreach ($scheduled as $s) $blocks[] = $s;

  usort($blocks, function($a,$b){
    $sa = $a['start'] ?? '99:99';
    $sb = $b['start'] ?? '99:99';
    if ($sa !== $sb) return ($sa <=> $sb);
    return (strval($a['type']) <=> strval($b['type']));
  });

  return array('date_ymd'=>$date,'inputs_hash'=>$hash,'anchors'=>$anchors,'blocks'=>$blocks);
}
