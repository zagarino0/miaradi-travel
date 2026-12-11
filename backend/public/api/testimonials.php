<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/http.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60');
try {
  $rows=database_connection()->query('SELECT id,author_name,author_role,review_text,rating,photo_path FROM miaradi_testimonials WHERE is_published=1 ORDER BY sort_order ASC,id DESC')->fetchAll();
  $scriptName=(string)($_SERVER['SCRIPT_NAME']??'');
  $base=preg_replace('~/api/[^/]+$~','',$scriptName)?:'';
  foreach($rows as &$row){
    $row['id']=(int)$row['id'];$row['rating']=(int)$row['rating'];
    $row['photo_url']=!empty($row['photo_path'])?rtrim($base,'/').'/'.ltrim((string)$row['photo_path'],'/'):null;
    unset($row['photo_path']);
  }
  unset($row);
  api_json(['data'=>['testimonials'=>$rows]]);
} catch(Throwable $e) {
  error_log('[miaradi-api] Public testimonials read failed: '.$e->getMessage());
  api_json(['data'=>['testimonials'=>[]]]);
}
