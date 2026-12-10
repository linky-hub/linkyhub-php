# LinkyHub\Api\TestApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**testOrdersCreate()**](TestApi.md#testOrdersCreate) | **POST** /test/orders | Test mode: create a PAID order flagged test:true on the creator’s product and fire order.paid. Only for an app in development acting for its owner, or a personal API key. No money moves, the buyer is never emailed, and test orders are left out of earnings, analytics, payouts and salesCount. |
| [**testOrdersRefund()**](TestApi.md#testOrdersRefund) | **POST** /test/orders/{orderId}/refunds | Refund a test order in full or in part. Nothing goes through Stripe; the order is marked refunded and order.refunded fires. Idempotency-Key is optional here. Real orders use POST /orders/{orderId}/refunds. |


## `testOrdersCreate()`

```php
testOrdersCreate($test_orders_create_request): object
```

Test mode: create a PAID order flagged test:true on the creator’s product and fire order.paid. Only for an app in development acting for its owner, or a personal API key. No money moves, the buyer is never emailed, and test orders are left out of earnings, analytics, payouts and salesCount.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TestApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$test_orders_create_request = new \LinkyHub\Api\Model\TestOrdersCreateRequest(); // \LinkyHub\Api\Model\TestOrdersCreateRequest

try {
    $result = $apiInstance->testOrdersCreate($test_orders_create_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TestApi->testOrdersCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **test_orders_create_request** | [**\LinkyHub\Api\Model\TestOrdersCreateRequest**](../Model/TestOrdersCreateRequest.md)|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `testOrdersRefund()`

```php
testOrdersRefund($order_id, $orders_refund_request): object
```

Refund a test order in full or in part. Nothing goes through Stripe; the order is marked refunded and order.refunded fires. Idempotency-Key is optional here. Real orders use POST /orders/{orderId}/refunds.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TestApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$order_id = 'order_id_example'; // string
$orders_refund_request = new \LinkyHub\Api\Model\OrdersRefundRequest(); // \LinkyHub\Api\Model\OrdersRefundRequest

try {
    $result = $apiInstance->testOrdersRefund($order_id, $orders_refund_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TestApi->testOrdersRefund: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **order_id** | **string**|  | |
| **orders_refund_request** | [**\LinkyHub\Api\Model\OrdersRefundRequest**](../Model/OrdersRefundRequest.md)|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
