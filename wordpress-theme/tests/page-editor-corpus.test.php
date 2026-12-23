<?php
require __DIR__.'/page-editor-output.test.php';
$base=$argv[1]??'D:/projects/02 stateart/stateart-preview';$count=0;$total=0;
$iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base,FilesystemIterator::SKIP_DOTS));
foreach($iterator as $file){
 if($file->getFilename()!=='index.html')continue;
 $relative=str_replace('\\','/',substr($file->getPathname(),strlen($base)));
 if(str_starts_with($relative,'/urdu/')||str_contains($relative,'glass-preview'))continue;
 $html=file_get_contents($file->getPathname());$scope=str_contains($relative,'/calculator/')?'body':'main';
 if(!preg_match('~<'.$scope.'\b[^>]*>[\s\S]*?</'.$scope.'>~i',$html,$match))continue;
 $meta=[];$out=stateart_editor_output($html,1,$scope);ok($out===$html,'Default output mismatch: '.$relative);
 $fields=stateart_editor_fields($match[0],$scope==='body');ok(count($fields)>0,'Empty fields '.$relative);
 $ids=array_column($fields,'id');ok(count($ids)===count(array_unique($ids)),'Duplicate IDs '.$relative);
 $ranges=array_map(fn($f)=>[$f['offset'],$f['offset']+$f['length']],$fields);usort($ranges,fn($a,$b)=>$a[0]<=>$b[0]);
 for($i=1;$i<count($ranges);$i++)ok($ranges[$i][0]>=$ranges[$i-1][1],'Overlapping replacement ranges '.$relative);
 $count++;$total+=count($fields);
}
ok($count>100,'Corpus unexpectedly small');echo "PASS: $count English pages byte-identical; $total fields have unique IDs and non-overlapping ranges\n";
