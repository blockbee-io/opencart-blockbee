<?php

// Text
$_['text_title'] = '使用加密货币支付';
$_['text_legend'] = '使用加密货币付款';
$_['text_basket'] = '购物车';
$_['text_checkout'] = '结账';
$_['text_success'] = '成功';
$_['text_shipping'] = '配送';
$_['text_copy'] = '复制';
$_['text_copied'] = '已复制！';
$_['text_processing'] = '处理中...';
$_['text_paywith'] = '付款方式';
$_['text_notice'] = '通知';
$_['text_moment'] = '稍候';
$_['error_payment']  = '付款错误：%s！';
$_['value_minim']  = '金额过低，最低为';
$_['error_coin']  = '未选择付款的加密货币';
$_['error_apikey']  = '店主信息不足以完成付款';
$_['error_adress']  = '此加密货币目前无法用于付款';
$_['error_conversion']  = '此时无法确定付款金额，请重试。';

$_['button_pay'] = '立即付款';
$_['text_fee'] = '手续费';
$_['error_request'] = '无法发起支付,请重试。';
$_['text_status_offline'] = '目前无法查询您的支付状态。如果您已付款,您的付款仍会被正常记录。请保持此页面打开,或稍后刷新。';

$_['branding_logo'] = '<img src="' . HTTP_SERVER . 'image/catalog/blockbee/payment_success.png" alt="blockbee" style="width:122px;" />';
$_['wallet_text'] = '钱包';

$_['qrcode_button_noamount_text'] = '地址';
$_['qrcode_button_amount_text'] = '含金额';
$_['qrcode_alt_value_text'] = '含金额的二维码';
$_['qrcode_alt_text'] = '不含金额的二维码';
$_['qrcode_alt_show_text'] = '显示不含金额的二维码';
$_['qrcode_alt_show_value_text'] = '显示含金额的二维码';

$_['payment_notification'] = '到目前为止您已发送 %1s。请按上述要求发送新的付款以完成订单';
$_['notification_remaining'] = '由于技术原因，每笔交易的最低金额为 %1s，因此我们已将剩余部分加入金额中。';

$_['text_payment_prompt'] = '请使用以下信息完成付款。';
$_['text_min_amount'] = '每笔交易最低金额：%s';
$_['text_exchange_fee'] = '注意：如果使用交易所，请将交易手续费添加到发送金额中。交易所通常会从发送金额中扣除手续费。';
$_['payment_confirmed_text'] = '您的付款已确认！';
$_['payment_order_cancelled'] = '订单因未付款已取消。';
$_['waiting_payment_text'] = '等待付款';
$_['waiting_network_confirmation_text'] = '等待网络确认';
$_['payment_confirmed_simple_text'] = '付款已确认';
$_['payment_being_processed'] = '您的付款正在处理中';
$_['processing_blockchain'] = '处理时间取决于区块链，可能需要一些时间。';
$_['order_cancelled_minute'] = '订单将在不到一分钟内取消。';
$_['order_value_refresh'] = '%1s 的换算率将在以下时间后更新';
$_['order_valid_time'] = '此订单将在 <strong><span class="blockbee_cancel_timer" data-timestamp="%1s">%2s</span></strong> 内有效';

$_['table_time'] = '时间';
$_['table_value_paid'] = '已付金额';
$_['table_fiat_value'] = '法币金额';

$_['order_subject'] = '新订单 %1$s。请发送 %2$s 付款';
$_['order_greeting'] = '您好。订单 %1$s 已成功创建，并为加密货币 %2$s 生成了付款地址。';
$_['order_send_payment'] = '要完成订单或查看付款状态，请使用下方按钮：';
