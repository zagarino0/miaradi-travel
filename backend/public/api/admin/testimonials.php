<?php
declare(strict_types=1);
require_once dirname(__DIR__, 3) . '/src/http.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
api_require_role('super_admin', 'manager', 'editor');
api_method('GET', 'POST');
$pdo = database_connection();
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$uploadDir = dirname(__DIR__, 2) . '/uploads/testimonials';
$scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '');
$publicBase = preg_replace('~/api(?:/admin)?/[^/]+$~', '', $scriptName) ?: '';
function testimonial_payload(array $row, string $base): array {
    $row['id'] = (int)$row['id'];
    $row['rating'] = (int)$row['rating'];
    $row['sort_order'] = (int)$row['sort_order'];
    $row['is_published'] = (bool)$row['is_published'];
    $row['photo_url'] = !empty($row['photo_path']) ? rtrim($base, '/') . '/' . ltrim((string)$row['photo_path'], '/') : null;
    return $row;
}
if ($method === 'GET') {
    try {
        $rows = $pdo->query('SELECT id,author_name,author_email,author_role,review_text,rating,photo_path,is_published,sort_order,created_at,updated_at FROM miaradi_testimonials ORDER BY sort_order ASC,id DESC')->fetchAll();
        api_json(['data'=>array_map(fn($row)=>testimonial_payload($row,$publicBase),$rows)]);
    } catch (Throwable $e) {
        error_log('[miaradi-api] Testimonials read failed: '.$e->getMessage());
        api_json(['error'=>['code'=>'testimonials_unavailable','message'=>'La table des avis est indisponible. Appliquez la migration 023_testimonials.sql.']],503);
    }
}
api_require_csrf();
try {
    $action = (string)($_POST['action'] ?? 'save');
    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) api_json(['error'=>['code'=>'invalid_id','message'=>'Avis invalide.']],422);
        $stmt=$pdo->prepare('SELECT photo_path FROM miaradi_testimonials WHERE id=?'); $stmt->execute([$id]); $row=$stmt->fetch();
        if (!$row) api_json(['error'=>['code'=>'not_found','message'=>'Avis introuvable.']],404);
        $pdo->prepare('DELETE FROM miaradi_testimonials WHERE id=?')->execute([$id]);
        $base=realpath($uploadDir); $file=realpath(dirname(__DIR__,2).'/'.ltrim((string)($row['photo_path']??''),'/'));
        if ($base && $file && str_starts_with($file,$base.DIRECTORY_SEPARATOR) && is_file($file)) @unlink($file);
        api_json(['success'=>true]);
    }
    $id=(int)($_POST['id']??0);
    $name=api_clean_text($_POST['author_name']??null,160,true);
    $email=api_clean_text($_POST['author_email']??null,254);
    if($email!=='' && !filter_var($email,FILTER_VALIDATE_EMAIL)) api_json(['error'=>['code'=>'invalid_email','message'=>'L’adresse e-mail du voyageur est invalide.']],422);
    $role=api_clean_text($_POST['author_role']??null,160);
    $review=api_clean_text($_POST['review_text']??null,3000,true);
    $rating=filter_var($_POST['rating']??5,FILTER_VALIDATE_INT);
    $order=filter_var($_POST['sort_order']??0,FILTER_VALIDATE_INT);
    $published=isset($_POST['is_published']) && (string)$_POST['is_published']==='1' ? 1 : 0;
    if ($rating===false || $rating<1 || $rating>5) api_json(['error'=>['code'=>'invalid_rating','message'=>'La note doit être comprise entre 1 et 5 étoiles.']],422);
    if ($order===false || $order<0 || $order>10000) api_json(['error'=>['code'=>'invalid_order','message'=>'L’ordre doit être compris entre 0 et 10000.']],422);
    $existing=null;
    if($id>0){$s=$pdo->prepare('SELECT photo_path FROM miaradi_testimonials WHERE id=?');$s->execute([$id]);$existing=$s->fetch();if(!$existing)api_json(['error'=>['code'=>'not_found','message'=>'Avis introuvable.']],404);}
    $photo=$existing['photo_path']??null;
    if(isset($_FILES['photo'])&&(int)$_FILES['photo']['error']!==UPLOAD_ERR_NO_FILE){
      $f=$_FILES['photo'];
      if((int)$f['error']!==UPLOAD_ERR_OK)api_json(['error'=>['code'=>'upload_failed','message'=>'Le téléversement de la photo a échoué.']],422);
      if((int)$f['size']<1||(int)$f['size']>5*1024*1024)api_json(['error'=>['code'=>'invalid_size','message'=>'La photo doit peser 5 Mo maximum.']],422);
      $tmp=(string)$f['tmp_name'];$fi=new finfo(FILEINFO_MIME_TYPE);$mime=$fi->file($tmp);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
      if(!is_string($mime)||!isset($types[$mime])||@getimagesize($tmp)===false)api_json(['error'=>['code'=>'invalid_photo','message'=>'Formats acceptés : JPG, PNG et WebP.']],422);
      if(!is_dir($uploadDir)&&!mkdir($uploadDir,0755,true)&&!is_dir($uploadDir))throw new RuntimeException('Cannot create testimonial upload directory');
      $filename='review-'.bin2hex(random_bytes(12)).'.'.$types[$mime];
      if(!move_uploaded_file($tmp,$uploadDir.'/'.$filename))throw new RuntimeException('Cannot store testimonial photo');
      $photo='uploads/testimonials/'.$filename;
    }
    if($id>0){
      $pdo->prepare('UPDATE miaradi_testimonials SET author_name=?,author_email=?,author_role=?,review_text=?,rating=?,photo_path=?,is_published=?,sort_order=? WHERE id=?')->execute([$name,$email!==''?$email:null,$role,$review,$rating,$photo,$published,$order,$id]);
    }else{
      $pdo->prepare('INSERT INTO miaradi_testimonials(author_name,author_email,author_role,review_text,rating,photo_path,is_published,sort_order) VALUES(?,?,?,?,?,?,?,?)')->execute([$name,$email!==''?$email:null,$role,$review,$rating,$photo,$published,$order]);$id=(int)$pdo->lastInsertId();
    }
    $s=$pdo->prepare('SELECT id,author_name,author_email,author_role,review_text,rating,photo_path,is_published,sort_order,created_at,updated_at FROM miaradi_testimonials WHERE id=?');$s->execute([$id]);
    api_json(['data'=>testimonial_payload($s->fetch(),$publicBase)]);
} catch (Throwable $e) {
    error_log('[miaradi-api] Testimonials save failed: '.$e->getMessage());
    api_json(['error'=>['code'=>'testimonials_save_failed','message'=>'Impossible d’enregistrer cet avis pour le moment.']],500);
}
