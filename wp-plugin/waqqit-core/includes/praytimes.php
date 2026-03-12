<?php
// Minimal deterministic fallback calculator for prayer times.
// IMPORTANT: This is a pragmatic approximation used ONLY when AlAdhan API fails.
// For production-grade accuracy, replace with a verified astronomical/jurisprudential library.
if (!defined('ABSPATH')) exit;

class Waqqit_Prays {
  private $lat;
  private $lng;
  private $tz;
  private $method;

  public function __construct($lat, $lng, $tz, $method = 5) {
    $this->lat = floatval($lat);
    $this->lng = floatval($lng);
    $this->tz = floatval($tz);
    $this->method = intval($method);
  }

  // Output: associative array HH:MM (24h) in local time approximation.
  public function calculate($date_ymd) {
    $dt = DateTime::createFromFormat('Y-m-d', $date_ymd, new DateTimeZone('UTC'));
    if (!$dt) return null;

    $doy = intval($dt->format('z')) + 1; // day-of-year 1..366

    // Season approximation (peak around northern summer). Deterministic.
    $season = cos(2 * M_PI * ($doy - 172) / 365.0);

    // Rough day length approximation adjusted by latitude.
    $daylen = 12 + (4 * $season * cos(deg2rad($this->lat))); // ~8..16

    $sunrise = 12 - $daylen / 2;
    $sunset  = 12 + $daylen / 2;

    // Rough offsets.
    $fajr    = $sunrise - 1.5;
    $dhuhr   = 12.0;
    $asr     = 12.0 + 3.0;
    $maghrib = $sunset;
    $isha    = $sunset + 1.5;

    return array(
      'Fajr'    => $this->h2hm($fajr),
      'Dhuhr'   => $this->h2hm($dhuhr),
      'Asr'     => $this->h2hm($asr),
      'Maghrib' => $this->h2hm($maghrib),
      'Isha'    => $this->h2hm($isha),
    );
  }

  private function h2hm($h) {
    // normalize 0..24
    while ($h < 0) $h += 24;
    while ($h >= 24) $h -= 24;

    $hours = (int) floor($h);
    $mins = (int) round(($h - $hours) * 60);

    if ($mins === 60) {
      $mins = 0;
      $hours = ($hours + 1) % 24;
    }

    return sprintf('%02d:%02d', $hours, $mins);
  }
}
