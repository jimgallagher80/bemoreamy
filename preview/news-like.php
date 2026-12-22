<?php
require_once __DIR__.'/news-lib.php';
if($_SERVER['REQUEST_METHOD']!=='POST')bma_json(['error'=>'Method not allowed'],405);
try{
 bma_check_csrf();$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 if(!$id||!bma_public_story((int)$id))bma_json(['error'=>'Story not found'],404);
 if(!bma_rate('like',bma_ip(),40,3600))bma_json(['error'=>'Try again later'],429);
 $secret=(string)bma_config()['rate_secret'];$visitor=hash_hmac('sha256',session_id(),$secret);
 $q=bma_db()->prepare('INSERT IGNORE INTO bma_preview_likes(story_id,visitor) VALUES(?,?)');$q->execute([$id,$visitor]);
 $q=bma_db()->prepare('SELECT COUNT(*) FROM bma_preview_likes WHERE story_id=?');$q->execute([$id]);bma_json(['count'=>(int)$q->fetchColumn()]);
}catch(Throwable $e){bma_json(['error'=>'Unable to register reaction'],400);}
