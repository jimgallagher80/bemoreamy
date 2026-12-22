<?php
require_once __DIR__.'/news-layout.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);$s=null;$preview=isset($_GET['preview'])&&bma_admin();
try{
 if($id){if($preview){$q=bma_db()->prepare('SELECT * FROM bma_preview_stories WHERE id=?');$q->execute([$id]);$s=$q->fetch();}else{$s=bma_public_story((int)$id);}}
 if($s){$media=bma_media((int)$id);$photos=[];$video=null;foreach($media as $m){if($m['kind']==='photo')$photos[]=['url'=>bma_media_url((int)$m['id'],$preview),'alt'=>$m['alt_text']?:'Story photograph'];else $video=$m;}
 if(!$preview){$q=bma_db()->prepare('UPDATE bma_preview_stories SET views=views+1 WHERE id=?');$q->execute([$id]);}
 $q=bma_db()->prepare('SELECT COUNT(*) FROM bma_preview_likes WHERE story_id=?');$q->execute([$id]);$likes=(int)$q->fetchColumn();}
}catch(Throwable $e){error_log('BMA story page: '.$e->getMessage());$s=null;}
if(!$s){http_response_code(404);bma_head('Story not found');echo '<main class="article-wrap"><h1>Story not found</h1><p>This story may not yet have been published.</p><a href="index.html">Back to stories</a></main>';bma_foot();exit;}
$og=$preview?[]:['og:type'=>'article','og:title'=>$s['headline'],'og:description'=>$s['summary'],'og:url'=>bma_site_url().'/story.php?id='.$id,'og:image'=>bma_site_url().'/'.($photos[0]['url']??'BMAlogo.svg')];
if($preview)header('X-Robots-Tag: noindex, nofollow');$csrf=bma_csrf();bma_head($s['headline'],$og);
?>
<main class="article-wrap"><a class="back" href="<?=$preview?'news-admin.php?id='.$id:'index.html'?>">← <?=$preview?'Back to moderation':'Back to stories'?></a>
<?php if($preview)bma_notice('Private administrator preview — not necessarily published.'); ?>
<div class="category"><?=bma_h($s['category'])?></div><h1><?=bma_h($s['headline'])?></h1>
<?php if($s['summary']): ?><p class="standfirst"><?=bma_h($s['summary'])?></p><?php endif; ?>
<div class="article-byline">By <?=bma_h(bma_author($s))?> · <?=bma_h($s['published_at']?bma_date($s['published_at']):'Awaiting publication')?></div>
<?php if($photos): ?><div class="photo-carousel" tabindex="0" aria-label="Story photographs" data-photos="<?=bma_h(json_encode($photos,JSON_UNESCAPED_SLASHES))?>"><div class="photo-frame"><img src="<?=bma_h($photos[0]['url'])?>" alt="<?=bma_h($photos[0]['alt'])?>"></div><?php if(count($photos)>1): ?><div class="carousel-controls"><button type="button" data-prev aria-label="Previous photograph">‹</button><span class="photo-count" aria-live="polite">1 / <?=count($photos)?></span><button type="button" data-next aria-label="Next photograph">›</button></div><?php endif; ?></div><?php endif; ?>
<div class="article-body"><?php foreach(preg_split('/\R\s*\R/u',trim($s['body'])) as $p): ?><p><?=nl2br(bma_h($p))?></p><?php endforeach; ?></div>
<?php if($video): ?><section class="article-video"><h2>Watch the video</h2><video controls preload="metadata" playsinline src="<?=bma_h(bma_media_url((int)$video['id'],$preview))?>"></video></section>
<?php elseif($s['youtube_id']&&preg_match('/^[A-Za-z0-9_-]{11}$/D',$s['youtube_id'])): ?><section class="article-video"><h2>Watch the video</h2><div class="youtube-player"><button type="button" class="button secondary" data-youtube="<?=bma_h($s['youtube_id'])?>">Load YouTube video</button> <a href="https://www.youtube.com/watch?v=<?=bma_h($s['youtube_id'])?>" target="_blank" rel="noopener noreferrer">Watch on YouTube</a><p class="help">Loading this video connects to YouTube.</p></div></section><?php endif; ?>
<?php $links=json_decode($s['links'],true)?:[];if($links): ?><section class="support-box"><h2>Support &amp; find out more</h2><?php foreach($links as $url): if(!in_array(strtolower((string)parse_url($url,PHP_URL_SCHEME)),['https','http'],true))continue; ?><p><a href="<?=bma_h($url)?>" rel="noopener noreferrer nofollow ugc" target="_blank"><?=bma_h($url)?> ↗</a></p><?php endforeach; ?></section><?php endif; ?>
<?php if(!$preview): ?><div class="article-actions"><button class="button secondary" type="button" id="like-story" data-id="<?=$id?>" data-csrf="<?=bma_h($csrf)?>" aria-pressed="false">♡ <?=$likes?></button><button class="button secondary" id="share-story" type="button">Share story</button></div>
<?php try{$related=bma_feed($s['category'],0,5)['stories'];$related=array_values(array_filter($related,fn($r)=>$r['id']!==(int)$id));if($related): ?><section class="related"><h2 class="latest-heading">More <?=bma_h(strtolower($s['category']))?> stories</h2><?php foreach(array_slice($related,0,3) as $r): ?><div class="admin-row"><a href="story.php?id=<?=$r['id']?>"><strong><?=bma_h($r['headline'])?></strong></a><span class="meta"><?=bma_h($r['date'])?></span></div><?php endforeach; ?></section><?php endif;}catch(Throwable $e){} ?>
<?php endif; ?></main><?php bma_foot(); ?>
