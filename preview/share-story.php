<?php
require_once __DIR__.'/news-layout.php';
header('Cache-Control: no-store');
bma_session(); $admin=bma_admin(); $cfg=bma_config(); $error='';$success=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $stored=[];$db=null;$store=null;
 try{
   bma_check_csrf();
   if(!$admin){
      if(!bma_rate('submission',bma_ip(),5,3600))throw new InvalidArgumentException('Too many attempts. Please try again in an hour.');
      if(!empty($_POST['website']))throw new InvalidArgumentException('Unable to submit this form.');
      if(!isset($_SESSION['story_started'])||time()-$_SESSION['story_started']<4)throw new InvalidArgumentException('Please take a moment to review your story.');
      if(!bma_turnstile(bma_text('cf-turnstile-response',2048,true)))throw new InvalidArgumentException('Security verification failed or expired. Please try again.');
   }
   if(!isset($_POST['consent']))throw new InvalidArgumentException('Publication consent is required.');
   $s=bma_story_fields();
   if(!$admin&&!bma_rate('email_submission',strtolower($s['email']),3,86400))throw new InvalidArgumentException('Too many submissions from this email today.');
   $files=bma_files();$store=bma_storage();$db=bma_db();
   if($s['youtube_id']&&count(array_filter($files,fn($f)=>$f['kind']==='video')))throw new InvalidArgumentException('Choose either a video upload or a YouTube link.');
   foreach($files as $f)$stored[]=bma_save_file($f,$store);
   $db->beginTransaction();
   $q=$db->prepare('INSERT INTO bma_preview_stories (headline,summary,body,author,email,anonymous,category,links,youtube_id,status,consent_at) VALUES (?,?,?,?,?,?,?,?,?,?,UTC_TIMESTAMP())');
   $q->execute(array_merge(array_values($s),[$admin?'draft':'pending']));$id=(int)$db->lastInsertId();
   $q=$db->prepare('INSERT INTO bma_preview_media(story_id,filename,mime,kind,position) VALUES(?,?,?,?,?)');
   foreach($stored as $i=>$f)$q->execute([$id,$f['filename'],$f['mime'],$f['kind'],$i]);
   $db->commit();$stored=[]; unset($_SESSION['story_started']);
   if($admin){header('Location: news-admin.php?id='.$id);exit;}
   bma_mail($cfg['admin_email']??'hello@bemoreamy.com','New Be More Amy story awaiting review',"A new story is awaiting approval.\n\nReview it at ".bma_site_url()."/news-admin.php?id=".$id);
   $_SESSION['submitted_story']=true;header('Location: share-story.php?submitted=1');exit;
 }catch(InvalidArgumentException $e){$error=$e->getMessage();}
 catch(Throwable $e){error_log('BMA story submission: '.$e->getMessage());$error='The story could not be submitted. Please try again later or contact us.';}
 finally{if($db instanceof PDO&&$db->inTransaction())$db->rollBack();foreach($stored as $f)if($store)@unlink($store.'/'.$f['filename']);}
}
$success=isset($_GET['submitted'])&&!empty($_SESSION['submitted_story']);unset($_SESSION['submitted_story']);
$_SESSION['story_started']=time();$enabled=$admin||(!empty($cfg['turnstile_site_key'])&&!empty($cfg['turnstile_secret_key'])&&strlen((string)($cfg['rate_secret']??''))>=32);
bma_head($admin?'Create a story':'Share your story');
?>
<main class="form-wrap"><a class="back" href="<?=$admin?'news-admin.php':'index.html'?>">← <?=$admin?'News administration':'Back to stories'?></a><h1><?=$admin?'Create a story':'Share your story'?></h1>
<?php if($success): bma_notice('Thank you for sharing your story. It is awaiting review; we will email you when it is published.'); ?><a class="button" href="index.html">Return to stories</a>
<?php else: ?><p>Fundraising, challenges, memories of Amy or acts of kindness inspired by her legacy — we’d love to hear from you. No account needed. All stories are reviewed before publication.</p>
<?php if($error){bma_notice($error.' Please reselect your files before submitting again.',true);} if(!$enabled){bma_notice('Story submissions are temporarily unavailable while security is being configured.',true);} ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=bma_h(bma_csrf())?>"><div class="honeypot" aria-hidden="true"><label>Website<input tabindex="-1" name="website" autocomplete="off"></label></div>
<?php
$form=[];foreach(['author','email','headline','summary','body','category'] as $key){if(is_string($_POST[$key]??null))$form[$key]=$_POST[$key];}
$form['anonymous']=isset($_POST['anonymous']);if(is_string($_POST['links']??null))$form['links']=json_encode(preg_split('/\R/',$_POST['links']));
try{$form['youtube_id']=bma_youtube(is_string($_POST['youtube']??null)?$_POST['youtube']:'');}catch(Throwable $e){}
bma_fields($form);
?>
<label class="check"><input type="checkbox" name="consent" required> <span>I confirm I have permission to share this story, the photographs and any video (including permission from people featured where appropriate), and consent to publication on Be More Amy. I understand my contact email will not be published.</span></label>
<p class="help">Read our <a href="privacy-news.php">story submission privacy information</a>.</p>
<?php if(!$admin&&$enabled): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><div class="cf-turnstile" data-sitekey="<?=bma_h($cfg['turnstile_site_key'])?>" data-action="story_submit" data-refresh-expired="auto"></div><?php endif; ?>
<button class="button" type="submit" <?=$enabled?'':'disabled'?>><?=$admin?'Save draft':'Submit for review'?></button></form><?php endif; ?></main><?php bma_foot(); ?>
