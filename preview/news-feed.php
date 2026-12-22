<?php
require_once __DIR__.'/news-lib.php';
try {
 $cat=$_GET['category']??'';if(!is_string($cat)||($cat!==''&&!in_array($cat,BMA_CATEGORIES,true)))bma_json(['error'=>'Unknown category'],400);
 $offset=filter_var($_GET['offset']??0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0,'max_range'=>100000]]);if($offset===false)bma_json(['error'=>'Invalid page'],400);
 bma_json(bma_feed($cat,(int)$offset));
}catch(Throwable $e){error_log('BMA news feed: '.$e->getMessage());bma_json(['error'=>'Stories unavailable'],503);}
