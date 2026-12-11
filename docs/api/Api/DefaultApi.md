# LinkyHub\Api\DefaultApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**webhookEventRegistration()**](DefaultApi.md#webhookEventRegistration) | **POST** /event.registration | Delivered by Atlas as &#x60;event.registration&#x60; to apps granted events:read. |
| [**webhookInventoryLow()**](DefaultApi.md#webhookInventoryLow) | **POST** /inventory.low | Delivered by Atlas as &#x60;inventory.low&#x60; to apps granted products:read. |
| [**webhookLinkClicked()**](DefaultApi.md#webhookLinkClicked) | **POST** /link.clicked | Delivered by Atlas as &#x60;link.clicked&#x60; to apps granted analytics:read. |
| [**webhookOrderFulfilled()**](DefaultApi.md#webhookOrderFulfilled) | **POST** /order.fulfilled | Delivered by Atlas as &#x60;order.fulfilled&#x60; to apps granted orders:read. |
| [**webhookOrderPaid()**](DefaultApi.md#webhookOrderPaid) | **POST** /order.paid | Delivered by Atlas as &#x60;order.paid&#x60; to apps granted orders:read. |
| [**webhookOrderRefunded()**](DefaultApi.md#webhookOrderRefunded) | **POST** /order.refunded | Delivered by Atlas as &#x60;order.refunded&#x60; to apps granted orders:read. |
| [**webhookProductUpdated()**](DefaultApi.md#webhookProductUpdated) | **POST** /product.updated | Delivered by Atlas as &#x60;product.updated&#x60; to apps granted products:read. |
| [**webhookSubscriberCreated()**](DefaultApi.md#webhookSubscriberCreated) | **POST** /subscriber.created | Delivered by Atlas as &#x60;subscriber.created&#x60; to apps granted audience:read. |


## `webhookEventRegistration()`

```php
webhookEventRegistration($webhook_order_paid_request)
```

Delivered by Atlas as `event.registration` to apps granted events:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookEventRegistration($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookEventRegistration: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookInventoryLow()`

```php
webhookInventoryLow($webhook_order_paid_request)
```

Delivered by Atlas as `inventory.low` to apps granted products:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookInventoryLow($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookInventoryLow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookLinkClicked()`

```php
webhookLinkClicked($webhook_order_paid_request)
```

Delivered by Atlas as `link.clicked` to apps granted analytics:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookLinkClicked($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookLinkClicked: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookOrderFulfilled()`

```php
webhookOrderFulfilled($webhook_order_paid_request)
```

Delivered by Atlas as `order.fulfilled` to apps granted orders:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookOrderFulfilled($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookOrderFulfilled: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookOrderPaid()`

```php
webhookOrderPaid($webhook_order_paid_request)
```

Delivered by Atlas as `order.paid` to apps granted orders:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookOrderPaid($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookOrderPaid: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookOrderRefunded()`

```php
webhookOrderRefunded($webhook_order_paid_request)
```

Delivered by Atlas as `order.refunded` to apps granted orders:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookOrderRefunded($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookOrderRefunded: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookProductUpdated()`

```php
webhookProductUpdated($webhook_order_paid_request)
```

Delivered by Atlas as `product.updated` to apps granted products:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookProductUpdated($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookProductUpdated: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `webhookSubscriberCreated()`

```php
webhookSubscriberCreated($webhook_order_paid_request)
```

Delivered by Atlas as `subscriber.created` to apps granted audience:read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new LinkyHub\Api\Api\DefaultApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$webhook_order_paid_request = new \LinkyHub\Api\Model\WebhookOrderPaidRequest(); // \LinkyHub\Api\Model\WebhookOrderPaidRequest

try {
    $apiInstance->webhookSubscriberCreated($webhook_order_paid_request);
} catch (Exception $e) {
    echo 'Exception when calling DefaultApi->webhookSubscriberCreated: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **webhook_order_paid_request** | [**\LinkyHub\Api\Model\WebhookOrderPaidRequest**](../Model/WebhookOrderPaidRequest.md)|  | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: Not defined

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
