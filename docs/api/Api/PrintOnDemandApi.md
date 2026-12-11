# LinkyHub\Api\PrintOnDemandApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**printOnDemandConnect()**](PrintOnDemandApi.md#printOnDemandConnect) | **PUT** /print-on-demand | Connect Printful or Printify with the provider’s API key, then call printOnDemand.sync. |
| [**printOnDemandDisconnect()**](PrintOnDemandApi.md#printOnDemandDisconnect) | **DELETE** /print-on-demand | Disconnect the print provider and delete the products it created. |
| [**printOnDemandGet()**](PrintOnDemandApi.md#printOnDemandGet) | **GET** /print-on-demand | The connected print provider, if any, and how its last sync went. Never the API key. |
| [**printOnDemandSync()**](PrintOnDemandApi.md#printOnDemandSync) | **POST** /print-on-demand/sync | Pull the print provider’s catalogue into products, updating ones already synced. |


## `printOnDemandConnect()`

```php
printOnDemandConnect($print_on_demand_connect_request, $idempotency_key): object
```

Connect Printful or Printify with the provider’s API key, then call printOnDemand.sync.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\PrintOnDemandApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$print_on_demand_connect_request = new \LinkyHub\Api\Model\PrintOnDemandConnectRequest(); // \LinkyHub\Api\Model\PrintOnDemandConnectRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->printOnDemandConnect($print_on_demand_connect_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PrintOnDemandApi->printOnDemandConnect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **print_on_demand_connect_request** | [**\LinkyHub\Api\Model\PrintOnDemandConnectRequest**](../Model/PrintOnDemandConnectRequest.md)|  | |
| **idempotency_key** | **string**| A unique key per action (a UUID). A retry with the same key returns the first response (header &#x60;idempotent-replayed: true&#x60;) instead of running again; with a different request, a 409. Kept 24 hours. | [optional] |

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

## `printOnDemandDisconnect()`

```php
printOnDemandDisconnect($idempotency_key): object
```

Disconnect the print provider and delete the products it created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\PrintOnDemandApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->printOnDemandDisconnect($idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PrintOnDemandApi->printOnDemandDisconnect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| A unique key per action (a UUID). A retry with the same key returns the first response (header &#x60;idempotent-replayed: true&#x60;) instead of running again; with a different request, a 409. Kept 24 hours. | [optional] |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `printOnDemandGet()`

```php
printOnDemandGet(): object
```

The connected print provider, if any, and how its last sync went. Never the API key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\PrintOnDemandApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->printOnDemandGet();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PrintOnDemandApi->printOnDemandGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `printOnDemandSync()`

```php
printOnDemandSync($idempotency_key): object
```

Pull the print provider’s catalogue into products, updating ones already synced.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\PrintOnDemandApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->printOnDemandSync($idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PrintOnDemandApi->printOnDemandSync: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| A unique key per action (a UUID). A retry with the same key returns the first response (header &#x60;idempotent-replayed: true&#x60;) instead of running again; with a different request, a 409. Kept 24 hours. | [optional] |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
