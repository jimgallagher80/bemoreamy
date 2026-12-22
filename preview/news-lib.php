<?php
declare(strict_types=1);

const BMA_CATEGORIES = ['Fundraising','Challenges','Memories of Amy','Community','News'];
const BMA_PUBLIC = "status = 'published' AND published_at <= UTC_TIMESTAMP()";
const BMA_PHOTO_MAX = 10485760;
const BMA_VIDEO_MAX = 52428800;

function bma_config(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;
    $path = dirname((string)($_SERVER['DOCUMENT_ROOT'] ?? __DIR__)) . '/bma-preview-config.php';
    $cfg = is_file($path) ? require $path : [];
    if (!is_array($cfg)) $cfg = [];
    return $cfg;
}
function bma_db(): PDO {
    static $database = null;
    if ($database instanceof PDO) return $database;
    $c=bma_config();$name=(string)($c['db_name']??'');$host=(string)($c['db_host']??'');$user=(string)($c['db_user']??'');$pass=(string)($c['db_password']??'');
    if($name===''||$host===''||$user===''||$pass==='')throw new RuntimeException('Preview database is not configured.');
    $database=new PDO('mysql:host='.$host.';dbname='.$name.';charset=utf8mb4',$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
    return $database;
}
function bma_h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function bma_json(array $data, int $code=200): void {
    http_response_code($code); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE); exit;
}
function bma_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('BMA_PREVIEW_NEWS');
    ini_set('session.use_strict_mode','1');
    session_set_cookie_params(['lifetime'=>0,'path'=>'/preview/','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
function bma_csrf(): string { bma_session(); return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function bma_check_csrf(): void {
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals(bma_csrf(), $token)) throw new InvalidArgumentException('Your form has expired. Please reload the page and try again.');
}
function bma_admin(): bool { bma_session(); return isset($_SESSION['news_admin_until']) && $_SESSION['news_admin_until'] > time(); }
function bma_storage(): string {
    $cfg = bma_config(); $root = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__)));
    $configured = (string)($cfg['storage'] ?? '');
    $store = $configured !== '' ? realpath($configured) : false;
    if (!$store || !$root || $store === $root || strpos($store, $root . DIRECTORY_SEPARATOR) === 0 || !is_dir($store) || !is_writable($store))
        throw new RuntimeException('Private upload storage is not configured.');
    return $store;
}
function bma_rate(string $purpose, string $who, int $limit, int $seconds): bool {
    $secret = (string)(bma_config()['rate_secret'] ?? '');
    if (strlen($secret) < 32) throw new RuntimeException('Rate limit not configured.');
    $bucket = hash_hmac('sha256', $purpose . ':' . $who, $secret);
    $window = (int)(floor(time() / $seconds) * $seconds);
    $db = bma_db(); $db->beginTransaction();
    try {
        $q=$db->prepare('INSERT INTO bma_preview_rate(bucket,window_start,hits) VALUES(?,?,1) ON DUPLICATE KEY UPDATE hits=hits+1');
        $q->execute([$bucket,$window]);
        $q=$db->prepare('SELECT hits FROM bma_preview_rate WHERE bucket=? AND window_start=? FOR UPDATE');$q->execute([$bucket,$window]);
        $allowed=(int)$q->fetchColumn() <= $limit; $db->commit();
        if (random_int(1,100)===1) { $q=$db->prepare('DELETE FROM bma_preview_rate WHERE window_start < ?');$q->execute([time()-172800]); }
        return $allowed;
    } catch(Throwable $e) { if($db->inTransaction()) $db->rollBack(); throw $e; }
}
function bma_ip(): string { return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'); }
function bma_turnstile(string $token): bool {
    $cfg=bma_config(); $secret=(string)($cfg['turnstile_secret_key'] ?? '');
    if (!$secret || !$token || strlen($token)>2048 || !function_exists('curl_init')) return false;
    $ch=curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>http_build_query(['secret'=>$secret,'response'=>$token,'remoteip'=>bma_ip()]),CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_CONNECTTIMEOUT=>5]);
    $raw=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
    if ($status!==200 || !is_string($raw)) return false;
    $result=json_decode($raw,true);
    return !empty($result['success']) && ($result['action']??'')==='story_submit' && in_array($result['hostname']??'',(array)($cfg['turnstile_hostnames']??[]),true);
}
function bma_text(string $key,int $max,bool $required=false): string {
    $v=$_POST[$key]??''; if(!is_string($v)) throw new InvalidArgumentException('Invalid form field.');
    $v=trim($v); if (!preg_match('//u',$v)) throw new InvalidArgumentException('Invalid text encoding.');
    $len=function_exists('mb_strlen')?mb_strlen($v,'UTF-8'):strlen($v);
    if (($required && $v==='') || $len>$max) throw new InvalidArgumentException('Please complete all required fields and keep within the stated lengths.');
    return $v;
}
function bma_links(string $raw): array {
    $links=[];foreach(preg_split('/\R/u',$raw) as $line){
        $line=trim($line);if(!$line)continue;
        if(count($links)>=5 || strlen($line)>1000 || !filter_var($line,FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($line,PHP_URL_SCHEME)),['https','http'],true) || parse_url($line,PHP_URL_USER)!==null)
            throw new InvalidArgumentException('Enter up to five valid HTTP or HTTPS links, one per line.');
        $links[]=$line;
    }return $links;
}
function bma_youtube(string $url): ?string {
    if(!$url)return null; $p=parse_url($url); $host=strtolower($p['host']??''); $id='';
    if(!in_array(strtolower($p['scheme']??''),['https','http'],true))throw new InvalidArgumentException('Enter a valid YouTube link.');
    if($host==='youtu.be')$id=trim($p['path']??'','/');
    elseif(in_array($host,['youtube.com','www.youtube.com','m.youtube.com'],true)){
        parse_str($p['query']??'',$q);$id=$q['v']??'';
        if(!$id && preg_match('~^/(?:shorts|embed)/([A-Za-z0-9_-]+)~',$p['path']??'',$m))$id=$m[1];
    }
    if(!is_string($id)||!preg_match('/^[A-Za-z0-9_-]{11}$/D',$id))throw new InvalidArgumentException('Enter a valid YouTube video link.');
    return $id;
}
function bma_story_fields(bool $withIdentity=true): array {
    $headline=bma_text('headline',160,true);$summary=bma_text('summary',320);$body=bma_text('body',20000,true);
    if(!$summary){$flat=preg_replace('/\s+/u',' ',$body);$summary=function_exists('mb_substr')?mb_substr($flat,0,240,'UTF-8'):preg_replace('/^(.{0,240}).*$/us','$1',$flat);if($summary!==$flat)$summary.='…';}
    $category=bma_text('category',50,true);if(!in_array($category,BMA_CATEGORIES,true))throw new InvalidArgumentException('Choose a category.');
    $author=bma_text('author',120,true);$email=bma_text('email',254,$withIdentity);
    if($email&&!filter_var($email,FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Enter a valid email address.');
    return ['headline'=>$headline,'summary'=>$summary,'body'=>$body,'author'=>$author,'email'=>$email,'anonymous'=>isset($_POST['anonymous'])?1:0,'category'=>$category,'links'=>json_encode(bma_links(bma_text('links',5000)),JSON_UNESCAPED_SLASHES),'youtube_id'=>bma_youtube(bma_text('youtube',1000))];
}
function bma_files(): array {
    $p=$_FILES['photos']??null; if(!is_array($p)||!is_array($p['error']??null))throw new InvalidArgumentException('Please upload at least one photograph.');
    $files=[]; foreach($p['error'] as $i=>$err){if($err===UPLOAD_ERR_NO_FILE)continue;$files[]=['error'=>$err,'tmp_name'=>$p['tmp_name'][$i]??'','size'=>$p['size'][$i]??0,'kind'=>'photo'];}
    if(count($files)<1||count($files)>5)throw new InvalidArgumentException('Please upload between one and five photos.');
    $v=$_FILES['video']??null;if(is_array($v)&&($v['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE)$files[]=['error'=>$v['error'],'tmp_name'=>$v['tmp_name']??'','size'=>$v['size']??0,'kind'=>'video'];
    return $files;
}
function bma_save_file(array $file,string $store): array {
    $kind=$file['kind'];$tmp=$file['tmp_name'];
    if($file['error']!==UPLOAD_ERR_OK||!is_string($tmp)||!is_uploaded_file($tmp))throw new InvalidArgumentException('An upload failed. Please check file sizes and formats.');
    $size=filesize($tmp);if(!$size||$size>($kind==='photo'?BMA_PHOTO_MAX:BMA_VIDEO_MAX))throw new InvalidArgumentException('A file is too large or empty.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    if($kind==='photo'){
        if(!in_array($mime,['image/jpeg','image/png','image/webp'],true)||!function_exists('imagecreatefromstring'))throw new InvalidArgumentException('Use JPG, PNG or WebP photos (not HEIC).');
        $dim=@getimagesize($tmp);if(!$dim||$dim[0]<1||$dim[1]<1||$dim[0]*$dim[1]>24000000)throw new InvalidArgumentException('A photo is invalid or above the 24 megapixel limit.');
        $image=@imagecreatefromstring(file_get_contents($tmp));if(!$image)throw new InvalidArgumentException('A photo could not be decoded.');
        if($mime==='image/jpeg'&&function_exists('exif_read_data')){
            $exif=@exif_read_data($tmp);$o=(int)($exif['Orientation']??1);
            if(in_array($o,[2,4,5,7],true))imageflip($image,in_array($o,[2,5,7],true)?IMG_FLIP_HORIZONTAL:IMG_FLIP_VERTICAL);
            if(in_array($o,[3,5,6,7,8],true)){$angle=($o===3?180:(in_array($o,[5,8],true)?90:-90));$r=imagerotate($image,$angle,0);if($r){imagedestroy($image);$image=$r;}}
        }
        $w=imagesx($image);$h=imagesy($image);$ratio=min(1,2000/max($w,$h));$new=imagecreatetruecolor(max(1,(int)round($w*$ratio)),max(1,(int)round($h*$ratio)));
        $white=imagecolorallocate($new,255,255,255);imagefill($new,0,0,$white);imagealphablending($new,true);imagecopyresampled($new,$image,0,0,0,0,imagesx($new),imagesy($new),$w,$h);
        $name=bin2hex(random_bytes(24)).'.jpg';$ok=imagejpeg($new,$store.'/'.$name,85);imagedestroy($new);imagedestroy($image);
        if(!$ok){@unlink($store.'/'.$name);throw new RuntimeException('Image storage failed.');}$mime='image/jpeg';
    }else{
        $ext=['video/mp4'=>'mp4','video/webm'=>'webm'][$mime]??null;if(!$ext)throw new InvalidArgumentException('Video must be MP4 or WebM.');
        $name=bin2hex(random_bytes(24)).'.'.$ext;if(!move_uploaded_file($tmp,$store.'/'.$name))throw new RuntimeException('Video storage failed.');
    }
    @chmod($store.'/'.$name,0600);
    return ['filename'=>$name,'mime'=>$mime,'kind'=>$kind];
}
function bma_media(int $id): array { $q=bma_db()->prepare('SELECT * FROM bma_preview_media WHERE story_id=? ORDER BY kind,position,id');$q->execute([$id]);return $q->fetchAll(); }
function bma_media_url(int $id,bool $preview=false): string {return 'news-media.php?id='.$id.($preview?'&preview=1':'');}
function bma_public_story(int $id): ?array {$q=bma_db()->prepare('SELECT * FROM bma_preview_stories WHERE id=? AND '.BMA_PUBLIC);$q->execute([$id]);return $q->fetch()?:null;}
function bma_author(array $s): string {return $s['anonymous']?'Anonymous contributor':$s['author'];}
function bma_date(string $utc): string {return (new DateTimeImmutable($utc,new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/London'))->format('j M Y');}
function bma_site_url(): string {return 'https://bemoreamy.com/preview';}
function bma_mail(string $to,string $subject,string $body): bool {
    // The staging site must never send email to real contributors.
    // An optional explicitly configured test inbox receives all test messages.
    $test=(string)(bma_config()['test_notification_email']??'');
    if($test==='')return true;
    $from=(string)(bma_config()['from_email']??'noreply@bemoreamy.com');
    if(!filter_var($test,FILTER_VALIDATE_EMAIL)||!filter_var($from,FILTER_VALIDATE_EMAIL))return false;
    return @mail($test,'[PREVIEW] '.$subject,$body,"From: Be More Amy <".$from.">\r\nContent-Type: text/plain; charset=UTF-8\r\n");
}
function bma_feed(string $category,int $offset,int $limit=12): array {
    $db=bma_db();$where=BMA_PUBLIC;$params=[];
    if($category!==''){$where.=' AND category=?';$params[]=$category;}
    $limit=max(1,min(50,$limit));$offset=max(0,min(100000,$offset));
    $q=$db->prepare("SELECT s.*, (SELECT m.id FROM bma_preview_media m WHERE m.story_id=s.id AND m.kind='photo' ORDER BY m.position,m.id LIMIT 1) image_id,
       (SELECT m.alt_text FROM bma_preview_media m WHERE m.story_id=s.id AND m.kind='photo' ORDER BY m.position,m.id LIMIT 1) image_alt
       FROM bma_preview_stories s WHERE $where ORDER BY featured DESC,published_at DESC,id DESC LIMIT ".($limit+1)." OFFSET ".$offset);
    $q->execute($params);$rows=$q->fetchAll();$more=count($rows)>$limit;$rows=array_slice($rows,0,$limit);$out=[];
    foreach($rows as $s){if(!$s['image_id'])continue;$out[]=['id'=>(int)$s['id'],'headline'=>$s['headline'],'summary'=>$s['summary'],'category'=>$s['category'],'author'=>bma_author($s),'date'=>bma_date($s['published_at']),'image'=>bma_media_url((int)$s['image_id']),'image_alt'=>$s['image_alt']?:'Story photograph'];}
    return ['stories'=>$out,'more'=>$more];
}
function bma_notify_publication(int $id): bool {
    $db=bma_db(); $db->beginTransaction();
    try {
        $q=$db->prepare("SELECT id,email,headline FROM bma_preview_stories WHERE id=? AND ".BMA_PUBLIC." AND notified_at IS NULL FOR UPDATE");
        $q->execute([$id]);$s=$q->fetch();
        if(!$s){$db->commit();return true;}
        $sent=!$s['email']||bma_mail($s['email'],'Your Be More Amy story is published',"Thank you for sharing your story with Be More Amy.\n\nRead and share it here: ".bma_site_url()."/story.php?id=".$s['id']);
        if($sent){$q=$db->prepare('UPDATE bma_preview_stories SET notified_at=UTC_TIMESTAMP() WHERE id=?');$q->execute([$id]);}
        $db->commit();return $sent;
    }catch(Throwable $e){if($db->inTransaction())$db->rollBack();error_log('BMA publication email: '.$e->getMessage());return false;}
}


function bma_preview_gate(): void {
    if(PHP_SAPI==='cli')return;
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Cache-Control: private, no-store');
    header('Vary: Authorization');
    $cfg=bma_config();$hash=(string)($cfg['preview_password_hash']??'');
    if(!$hash){http_response_code(503);header('Content-Type: text/plain; charset=utf-8');echo 'Be More Amy preview is not configured yet.';exit;}
    $u=(string)($_SERVER['PHP_AUTH_USER']??'');$p=(string)($_SERVER['PHP_AUTH_PW']??'');
    if($u===''){
        $h=(string)($_SERVER['HTTP_AUTHORIZATION']??$_SERVER['REDIRECT_HTTP_AUTHORIZATION']??'');
        if(stripos($h,'Basic ')===0){$decoded=base64_decode(substr($h,6),true);if(is_string($decoded)&&strpos($decoded,':')!==false)[$u,$p]=explode(':',$decoded,2);}
    }
    if($u!=='preview'||strlen($p)>1024||!password_verify($p,$hash)){
        header('WWW-Authenticate: Basic realm="Be More Amy private preview"');
        http_response_code(401);header('Content-Type: text/plain; charset=utf-8');echo 'Private preview — authentication required.';exit;
    }
}
bma_preview_gate();
