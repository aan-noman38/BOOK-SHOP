<?php
require 'admin_auth.php';header('Content-Type: application/json; charset=utf-8');
$booksFile=__DIR__.'/books.json';$ordersFile=__DIR__.'/orders.json';$books=json_decode(file_get_contents($booksFile),true)?:[];$orders=json_decode(file_get_contents($ordersFile),true)?:[];
$action=$_GET['action']??'';
if($action==='get'){echo json_encode(['books'=>$books,'orders'=>$orders]);exit;}
$body=json_decode(file_get_contents('php://input'),true)?:[];
if($action==='saveBook'){
 $id=intval($body['id']??0);$title=trim($body['title']??'');$author=trim($body['author']??'');$price=max(0,floatval($body['price']??0));$cost=max(0,floatval($body['cost']??0));$stock=max(0,intval($body['stock']??0));$desc=trim($body['description']??'');$cover=trim($body['cover']??'c1');
 if(!$title||!$author){http_response_code(400);echo json_encode(['message'=>'Title and author are required']);exit;}
 if($id){$found=false;foreach($books as &$b){if(intval($b['id'])===$id){$b=array_merge($b,['title'=>$title,'author'=>$author,'price'=>$price,'cost'=>$cost,'stock'=>$stock,'description'=>$desc,'cover'=>$cover]);$found=true;break;}}unset($b);if(!$found){http_response_code(404);echo json_encode(['message'=>'Book not found']);exit;}}
 else {$id=max(array_map(fn($b)=>intval($b['id']??0),$books))+1;$books[]=['id'=>$id,'title'=>$title,'author'=>$author,'price'=>$price,'cost'=>$cost,'stock'=>$stock,'description'=>$desc,'cover'=>$cover];}
 file_put_contents($booksFile,json_encode($books,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX);echo json_encode(['success'=>true]);exit;
}
if($action==='stock'){
 $id=intval($body['id']??0);$delta=intval($body['delta']??0);foreach($books as &$b){if(intval($b['id'])===$id){$b['stock']=max(0,intval($b['stock']??0)+$delta);break;}}unset($b);file_put_contents($booksFile,json_encode($books,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX);echo json_encode(['success'=>true]);exit;
}
http_response_code(400);echo json_encode(['message'=>'Invalid action']);
