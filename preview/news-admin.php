<?php
require_once __DIR__.'/news-layout.php';
bma_session();header('Cache-Control: no-store');header('X-Robots-Tag: noindex, nofollow');
$cfg=bma_config();$error='';$message='';$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])?:0;
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
   bma_check_csrf();$action=bma_text('action',30,true);
   if($action==='login'){
      if(!bma_rate('admin_login',bma_ip(),8,900))throw new InvalidArgumentException('Too many login attempts. Try again in 15 minutes.');
      $hash=(string)($cfg['admin_password_hash']??'');$password=$_POST['password']??'';if(!is_string($password)||strlen($password)>1024)throw new InvalidArgumentException('Invalid password.');
      if(!$hash||!password_verify($password,$hash))throw new InvalidArgumentException('Incorrect password, or administration is not configured.');
      session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));$_SESSION['news_admin_until']=time()+7200;header('Location: news-admin.php'.($id?'?id='.$id:''));exit;
   }
   if(!bma_admin())throw new InvalidArgumentException('Your admin session has expired.');
   if($action==='logout'){unset($_SESSION['news_admin_until']);session_regenerate_id(true);header('Location: news-admin.php');exit;}
   if(!$id)throw new InvalidArgumentException('Select a story.');
   $db=bma_db();$q=$db->prepare('SELECT * FROM bma_preview_stories WHERE id=?');$q->execute([$id]);$old=$q->fetch();if(!$old)throw new InvalidArgumentException('Story not found.');
   if($action==='delete'){
      if(!isset($_POST['confirm_delete']))throw new InvalidArgumentException('Confirm permanent deletion first.');
      $media=bma_media($id);$store=bma_storage();$q=$db->prepare('DELETE FROM bma_preview_stories WHERE id=?');$q->execute([$id]);
      foreach($media as $m){if(preg_match('/^[a-f0-9]{48}\.(jpg|mp4|webm)$/D',$m['filename']))@unlink($store.'/'.$m['filename']);}
      $_SESSION['news_flash']='Story deleted.';header('Location: news-admin.php');exit;
   }
   if($action==='reject'||$action==='unpublish'){
      $q=$db->prepare('UPDATE bma_preview_stories SET status=?,featured=0,published_at=NULL WHERE id=?');$q->execute([$action==='reject'?'rejected':'draft',$id]);$message=$action==='reject'?'Submission rejected.':'Story unpublished.';
   }elseif(in_array($action,['save','publish','schedule'],true)){
      $s=bma_story_fields(false);$media=bma_media($id);$photos=array_values(array_filter($media,fn($m)=>$m['kind']==='photo'));$videos=array_values(array_filter($media,fn($m)=>$m['kind']==='video'));
      if(!$photos)throw new InvalidArgumentException('At least one photograph is required.');
      if($s['youtube_id']&&$videos)throw new InvalidArgumentException('This story already has an uploaded video. Remove it before adding a YouTube link.');
      $status=$old['status'];$date=$old['published_at'];
      if($action==='publish'){$status='published';$date=$old['status']==='published'&&$date&&strtotime($date.' UTC')<=time()?$date:gmdate('Y-m-d H:i:s');}
      elseif($action==='schedule'){
         $d=bma_text('publish_time',30,true);$dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$d,new DateTimeZone('Europe/London'));
         if(!$dt||$dt->format('Y-m-d\TH:i')!==$d||$dt->getTimestamp()<=time())throw new InvalidArgumentException('Choose a future publication date and time (UK time).');
         $date=$dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');$status='published';
      }
      $featured=isset($_POST['featured'])&&$status==='published'?1:0;
      $cover=filter_var($_POST['cover']??null,FILTER_VALIDATE_INT);
      $db->beginTransaction();
      try{
         if($featured)$db->exec('UPDATE bma_preview_stories SET featured=0 WHERE featured=1');
         $q=$db->prepare('UPDATE bma_preview_stories SET headline=?,summary=?,body=?,author=?,email=?,anonymous=?,category=?,links=?,youtube_id=?,status=?,published_at=?,featured=? WHERE id=?');$q->execute(array_merge(array_values($s),[$status,$date,$featured,$id]));
         $pos=1;$q=$db->prepare('UPDATE bma_preview_media SET position=?,alt_text=? WHERE id=? AND story_id=?');
         foreach($photos as $m){$alt=$_POST['alt'][$m['id']]??'';if(!is_string($alt)||(function_exists('mb_strlen')?mb_strlen($alt,'UTF-8'):strlen($alt))>255||!preg_match('//u',$alt))throw new InvalidArgumentException('Invalid photo description.');$q->execute([(int)$m['id']===$cover?0:$pos++,$alt,$m['id'],$id]);}
         $db->commit();
      }catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
      $message=$action==='schedule'?'Publication scheduled.':($action==='publish'?'Story published.':'Changes saved.');
      if($action==='publish'&&!bma_notify_publication($id))$message.=' Publication email could not be sent; the notification job can retry.';
   }elseif($action==='remove_video'){
      $store=bma_storage();$files=array_filter(bma_media($id),fn($m)=>$m['kind']==='video');$q=$db->prepare("DELETE FROM bma_preview_media WHERE story_id=? AND kind='video'");$q->execute([$id]);foreach($files as $f)if(preg_match('/^[a-f0-9]{48}\.(mp4|webm)$/D',$f['filename']))@unlink($store.'/'.$f['filename']);$message='Uploaded video removed.';
   }else{throw new InvalidArgumentException('Unknown action.');}
 }catch(InvalidArgumentException $e){$error=$e->getMessage();}
 catch(Throwable $e){error_log('BMA news admin: '.$e->getMessage());$error='The operation failed. Check the news configuration and database.';}
}
bma_head('News administration');
?>
<main class="form-wrap"><h1>News administration</h1>
<?php if($error)bma_notice($error,true);if($message)bma_notice($message);if(isset($_SESSION['news_flash'])){bma_notice($_SESSION['news_flash']);unset($_SESSION['news_flash']);}
if(!bma_admin()): ?>
<form method="post"><input type="hidden" name="csrf" value="<?=bma_h(bma_csrf())?>"><input type="hidden" name="action" value="login"><div class="field"><label for="password">Administrator password</label><input type="password" id="password" name="password" required autocomplete="current-password"></div><button class="button" type="submit">Sign in</button></form>
<?php else: ?>
<div class="admin-actions"><a class="button secondary" href="news-admin.php">All stories</a><a class="button" href="share-story.php">Create story</a><form method="post"><input type="hidden" name="csrf" value="<?=bma_h(bma_csrf())?>"><button class="button secondary" name="action" value="logout">Sign out</button></form></div>
<?php try{
$db=bma_db();
if($id):
$q=$db->prepare('SELECT * FROM bma_preview_stories WHERE id=?');$q->execute([$id]);$s=$q->fetch();if(!$s)throw new InvalidArgumentException('Story not found.');$media=bma_media($id);
?>
<h2 style="margin-top:24px"><?=bma_h($s['headline'])?></h2><p class="meta"><?=bma_h(ucfirst($s['status']))?> · <?=bma_h(bma_date($s['submitted_at']))?> · <?=number_format((int)$s['views'])?> views <?php if($s['published_at']): ?> · Publication: <?=bma_h((new DateTimeImmutable($s['published_at'],new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/London'))->format('j M Y H:i'))?><?php endif; ?></p><p><a class="button secondary" href="story.php?id=<?=$id?>&amp;preview=1" target="_blank" rel="noopener">Preview story</a></p>
<form method="post"><input type="hidden" name="csrf" value="<?=bma_h(bma_csrf())?>">
<?php bma_fields($s,true); ?>
<h3>Photographs and video</h3><p class="help">Select the lead photograph and optionally add accessible image descriptions.</p>
<?php $first=true;foreach($media as $m): if($m['kind']==='photo'): ?><div class="admin-row"><img width="130" src="<?=bma_h(bma_media_url((int)$m['id'],true))?>" alt=""><div style="flex:1"><label class="check"><input type="radio" name="cover" value="<?=$m['id']?>" <?=$first?'checked':''?>> Lead photograph</label><div class="field"><label for="alt<?=$m['id']?>">Photo description</label><input id="alt<?=$m['id']?>" name="alt[<?=$m['id']?>]" maxlength="255" value="<?=bma_h($m['alt_text'])?>"></div></div></div><?php $first=false;else: ?><div class="admin-media"><video controls preload="metadata" src="<?=bma_h(bma_media_url((int)$m['id'],true))?>"></video><button class="button secondary" name="action" value="remove_video" formnovalidate>Remove uploaded video</button></div><?php endif;endforeach; ?>
<label class="check"><input type="checkbox" name="featured" <?=$s['featured']?'checked':''?>> Pin as the lead story (replaces any previous pin)</label>
<div class="field"><label for="publish_time">Schedule publication (UK time)</label><input type="datetime-local" name="publish_time" id="publish_time"></div>
<div class="admin-actions"><button class="button secondary" name="action" value="save">Save changes</button><button class="button" name="action" value="publish">Publish now</button><button class="button secondary" name="action" value="schedule">Schedule</button><button class="button secondary" name="action" value="unpublish" formnovalidate>Unpublish / draft</button><button class="button secondary" name="action" value="reject" formnovalidate>Reject</button></div></form>
<form method="post" style="margin-top:30px;border-top:1px solid var(--line);padding-top:15px"><input type="hidden" name="csrf" value="<?=bma_h(bma_csrf())?>"><label class="check"><input name="confirm_delete" type="checkbox" required> Permanently delete this story and its uploads</label><button class="button danger" name="action" value="delete">Delete story</button></form>
<?php else:
$group=$db->query("SELECT status,COUNT(*) count FROM bma_preview_stories GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<div class="admin-grid" style="margin-top:24px"><?php foreach(['pending'=>'Awaiting review','published'=>'Published / scheduled','draft'=>'Drafts','rejected'=>'Rejected'] as $k=>$v): ?><div class="stat"><?=bma_h($v)?><strong><?=number_format((int)($group[$k]??0))?></strong></div><?php endforeach;?></div>
<?php $filter=$_GET['status']??'';if(!in_array($filter,['pending','published','draft','rejected'],true))$filter='';$page=filter_var($_GET['page']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>10000]])?:0;$q=$db->prepare("SELECT * FROM bma_preview_stories ".($filter?'WHERE status=? ':'')."ORDER BY (status='pending') DESC,submitted_at DESC LIMIT 51 OFFSET ".($page*50));$q->execute($filter?[$filter]:[]);$rows=$q->fetchAll();
?>
<form method="get" class="field"><label for="status">Filter by status</label><select id="status" name="status"><option value="">All stories</option><?php foreach(['pending','published','draft','rejected'] as $f): ?><option value="<?=$f?>" <?=$filter===$f?'selected':''?>><?=ucfirst($f)?></option><?php endforeach;?></select><button class="button secondary" style="margin-top:8px">Apply filter</button></form>
<?php if(!$rows)echo '<p>No stories yet. Create your first draft or wait for a community submission.</p>';foreach(array_slice($rows,0,50) as $s): ?><article class="admin-row"><div><h3><?=bma_h($s['headline'])?></h3><div class="meta"><?=bma_h(ucfirst($s['status']))?> · <?=bma_h($s['author'])?> · <?=bma_h(bma_date($s['submitted_at']))?></div></div><a class="button secondary" href="?id=<?=$s['id']?>">Review</a></article><?php endforeach;if(count($rows)>50): ?><a class="button secondary" href="?status=<?=bma_h($filter)?>&amp;page=<?=$page+1?>">Next page</a><?php endif;endif;
}catch(Throwable $e){bma_notice($e instanceof InvalidArgumentException?$e->getMessage():'News tables are not available. Run the setup SQL and check database access.',true);}
endif; ?></main><?php bma_foot();?>
