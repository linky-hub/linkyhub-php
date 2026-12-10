# LinkyHub\Api\BumpsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bumpsCreate()**](BumpsApi.md#bumpsCreate) | **POST** /bumps | Offer one of the creator’s products as a checkout add-on. |
| [**bumpsDelete()**](BumpsApi.md#bumpsDelete) | **DELETE** /bumps/{bumpId} | Delete an order bump. |
| [**bumpsList()**](BumpsApi.md#bumpsList) | **GET** /bumps | Order bumps: discounted add-ons offered at checkout. |
| [**bumpsUpdate()**](BumpsApi.md#bumpsUpdate) | **PATCH** /bumps/{bumpId} | Switch an order bump on or off. |


## `bumpsCreate()`

```php
bumpsCreate($bumps_create_request): object
```

Offer one of the creator’s products as a checkout add-on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BumpsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bumps_create_request = new \LinkyHub\Api\Model\BumpsCreateRequest(); // \LinkyHub\Api\Model\BumpsCreateRequest

try {
    $result = $apiInstance->bumpsCreate($bumps_create_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BumpsApi->bumpsCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bumps_create_request** | [**\LinkyHub\Api\Model\BumpsCreateRequest**](../Model/BumpsCreateRequest.md)|  | |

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

## `bumpsDelete()`

```php
bumpsDelete($bump_id): object
```

Delete an order bump.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BumpsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bump_id = 'bump_id_example'; // string

try {
    $result = $apiInstance->bumpsDelete($bump_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BumpsApi->bumpsDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bump_id** | **string**|  | |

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

## `bumpsList()`

```php
bumpsList(): \LinkyHub\Api\Model\PagesList200Response
```

Order bumps: discounted add-ons offered at checkout.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BumpsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->bumpsList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BumpsApi->bumpsList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\LinkyHub\Api\Model\PagesList200Response**](../Model/PagesList200Response.md)

### Authorization

[personalKey](../../README.md#personalKey), [atlas](../../README.md#atlas)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bumpsUpdate()`

```php
bumpsUpdate($bump_id, $discounts_update_request): object
```

Switch an order bump on or off.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BumpsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bump_id = 'bump_id_example'; // string
$discounts_update_request = new \LinkyHub\Api\Model\DiscountsUpdateRequest(); // \LinkyHub\Api\Model\DiscountsUpdateRequest

try {
    $result = $apiInstance->bumpsUpdate($bump_id, $discounts_update_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BumpsApi->bumpsUpdate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bump_id** | **string**|  | |
| **discounts_update_request** | [**\LinkyHub\Api\Model\DiscountsUpdateRequest**](../Model/DiscountsUpdateRequest.md)|  | |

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
