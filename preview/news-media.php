<?php
require_once __DIR__.'/news-lib.php';
try{
 $id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);if(!$id)throw new InvalidArgumentException();
 $preview=isset($_GET['preview'])&&bma_admin();if($preview)session_write_close();
 $q=bma_db()->prepare('SELECT m.filename,m.mime,m.kind FROM bma_preview_media m JOIN bma_preview_stories s ON s.id=m.story_id WHERE m.id=?'.($preview?'':" AND s.status='published' AND s.published_at<=UTC_TIMESTAMP()"));$q->execute([$id]);$m=$q->fetch();
 if(!$m||!preg_match('/^[a-f0-9]{48}\.(?:jpg|mp4|webm)$/D',$m['filename'])||!in_array($m['mime'],['image/jpeg','video/mp4','video/webm'],true))throw new InvalidArgumentException();
 $path=bma_storage().'/'.$m['filename'];if(!is_file($path))throw new InvalidArgumentException();
 $size=filesize($path);if(!$size)throw new InvalidArgumentException();$start=0;$end=$size-1;
 header('Content-Type: '.$m['mime']);header('X-Content-Type-Options: nosniff');header('Content-Disposition: inline; filename="story-media.'.pathinfo($path,PATHINFO_EXTENSION).'"');header('Cache-Control: private, no-store');header('Accept-Ranges: bytes');
 if(isset($_SERVER['HTTP_RANGE'])){
    if(!preg_match('/^bytes=(\d*)-(\d*)$/D',$_SERVER['HTTP_RANGE'],$r)||($r[1]===''&&$r[2]==='')){http_response_code(416);header('Content-Range: bytes */'.$size);exit;}
    if($r[1]===''){$start=max(0,$size-(int)$r[2]);}else{$start=(int)$r[1];if($r[2]!=='')$end=min($end,(int)$r[2]);}
    if($start>$end||$start>=$size){http_response_code(416);header('Content-Range: bytes */'.$size);exit;}
    http_response_code(206);header("Content-Range: bytes $start-$end/$size");
 }
 header('Content-Length: '.($end-$start+1));if($_SERVER['REQUEST_METHOD']==='HEAD')exit;
 $fp=fopen($path,'rb');if(!$fp)exit;fseek($fp,$start);$remain=$end-$start+1;while($remain>0&&!feof($fp)&&!connection_aborted()){$chunk=fread($fp,min(65536,$remain));if($chunk===false||$chunk==='')break;echo $chunk;$remain-=strlen($chunk);}fclose($fp);
}catch(Throwable $e){http_response_code(404);header('Cache-Control: no-store');}
