<?php
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['message'=>'Only POST requests accepted']);exit;}
$data=json_decode(file_get_contents('php://input'),true);$customer=$data['customer']??[];$itemsIn=$data['items']??[];
if(empty($customer['name'])||empty($customer['mobile'])||empty($customer['email'])||empty($customer['address'])||!$itemsIn){http_response_code(400);echo json_encode(['message'=>'Please fill all customer fields and add books']);exit;}
$booksFile=__DIR__.'/books.json';$ordersFile=__DIR__.'/orders.json';$books=json_decode(file_get_contents($booksFile),true)?:[];$orders=json_decode(file_get_contents($ordersFile),true)?:[];
$subtotal=0;$costTotal=0;$items=[];
foreach($itemsIn as $request){$id=intval($request['id']??0);$qty=max(1,intval($request['quantity']??1));$found=null;foreach($books as $b){if(intval($b['id'])===$id){$found=$b;break;}}
 if(!$found){http_response_code(400);echo json_encode(['message'=>'A selected book no longer exists']);exit;}
 if(intval($found['stock']??999999)<$qty){http_response_code(400);echo json_encode(['message'=>'Not enough stock for: '.$found['title']]);exit;}
 $price=floatval($found['price']);$cost=floatval($found['cost']??0);$subtotal+=$price*$qty;$costTotal+=$cost*$qty;$items[]=['id'=>$id,'title'=>$found['title'],'price'=>$price,'cost'=>$cost,'quantity'=>$qty];
}
$coupon=($data['coupon']??'')==='DREAM5'?'DREAM5':'';$discount=$coupon?round($subtotal*.05):0;$total=$subtotal-$discount;$profit=$total-$costTotal;
// Update stock after validating every requested item.
foreach($books as &$b){foreach($items as $it){if(intval($b['id'])===$it['id']){$b['stock']=max(0,intval($b['stock']??0)-$it['quantity']);}}}unset($b);
file_put_contents($booksFile,json_encode($books,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX);
$orderId='DBS-'.date('ymd').'-'.str_pad((string)(count($orders)+1),4,'0',STR_PAD_LEFT);
$order=['customer'=>$customer,'items'=>$items,'coupon'=>$coupon,'subtotal'=>$subtotal,'discount'=>$discount,'total'=>$total,'costTotal'=>$costTotal,'profit'=>$profit,'orderId'=>$orderId,'createdAt'=>date('c')];$orders[]=$order;
if(file_put_contents($ordersFile,json_encode($orders,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),LOCK_EX)===false){http_response_code(500);echo json_encode(['message'=>'Unable to save order']);exit;}
// Attempt customer confirmation email after the order has been safely saved.
require_once __DIR__ . '/send_order_email.php';
$emailResult = dreamBookSendOrderEmail($order);
echo json_encode(['success'=>true,'orderId'=>$orderId,'invoiceUrl'=>'invoice.php?id='.urlencode($orderId),'emailSent'=>$emailResult['sent'],'emailMessage'=>$emailResult['reason']]);
?>
