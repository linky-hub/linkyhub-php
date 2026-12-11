# LinkyHub\Api\TextsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**textsCreate()**](TextsApi.md#textsCreate) | **POST** /texts | Draft a text broadcast to the text list. |
| [**textsDelete()**](TextsApi.md#textsDelete) | **DELETE** /texts/{textId} | Delete a text broadcast that has not been sent. Sent ones stay as a record. |
| [**textsList()**](TextsApi.md#textsList) | **GET** /texts | Text broadcasts, newest first (up to 50), with segments and delivery counts. |
| [**textsMeasure()**](TextsApi.md#textsMeasure) | **POST** /texts/measure | How many SMS segments a message takes, before anything is saved. |
| [**textsSend()**](TextsApi.md#textsSend) | **POST** /texts/{textId}/send | Send a drafted text broadcast through Hermetica. |
| [**textsSubscribersCreate()**](TextsApi.md#textsSubscribersCreate) | **POST** /texts/subscribers | Add a phone number to the text list, recording the consent wording the person agreed to. |
| [**textsSubscribersList()**](TextsApi.md#textsSubscribersList) | **GET** /texts/subscribers | The text list, newest first (up to 500), with when and how each person consented. |
| [**textsSubscribersOptOut()**](TextsApi.md#textsSubscribersOptOut) | **POST** /texts/subscribers/opt-out | Stop texting a number. Idempotent; the consent record is kept. |


## `textsCreate()`

```php
textsCreate($texts_create_request, $idempotency_key): object
```

Draft a text broadcast to the text list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$texts_create_request = new \LinkyHub\Api\Model\TextsCreateRequest(); // \LinkyHub\Api\Model\TextsCreateRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsCreate($texts_create_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **texts_create_request** | [**\LinkyHub\Api\Model\TextsCreateRequest**](../Model/TextsCreateRequest.md)|  | |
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

## `textsDelete()`

```php
textsDelete($text_id, $idempotency_key): object
```

Delete a text broadcast that has not been sent. Sent ones stay as a record.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$text_id = 'text_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsDelete($text_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **text_id** | **string**|  | |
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

## `textsList()`

```php
textsList(): \LinkyHub\Api\Model\PagesList200Response
```

Text broadcasts, newest first (up to 50), with segments and delivery counts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->textsList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsList: ', $e->getMessage(), PHP_EOL;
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

## `textsMeasure()`

```php
textsMeasure($texts_measure_request, $idempotency_key): object
```

How many SMS segments a message takes, before anything is saved.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$texts_measure_request = new \LinkyHub\Api\Model\TextsMeasureRequest(); // \LinkyHub\Api\Model\TextsMeasureRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsMeasure($texts_measure_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsMeasure: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **texts_measure_request** | [**\LinkyHub\Api\Model\TextsMeasureRequest**](../Model/TextsMeasureRequest.md)|  | |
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

## `textsSend()`

```php
textsSend($text_id, $idempotency_key): object
```

Send a drafted text broadcast through Hermetica.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$text_id = 'text_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsSend($text_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **text_id** | **string**|  | |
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

## `textsSubscribersCreate()`

```php
textsSubscribersCreate($texts_subscribers_create_request, $idempotency_key): object
```

Add a phone number to the text list, recording the consent wording the person agreed to.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$texts_subscribers_create_request = new \LinkyHub\Api\Model\TextsSubscribersCreateRequest(); // \LinkyHub\Api\Model\TextsSubscribersCreateRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsSubscribersCreate($texts_subscribers_create_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsSubscribersCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **texts_subscribers_create_request** | [**\LinkyHub\Api\Model\TextsSubscribersCreateRequest**](../Model/TextsSubscribersCreateRequest.md)|  | |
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

## `textsSubscribersList()`

```php
textsSubscribersList(): \LinkyHub\Api\Model\PagesList200Response
```

The text list, newest first (up to 500), with when and how each person consented.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->textsSubscribersList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsSubscribersList: ', $e->getMessage(), PHP_EOL;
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

## `textsSubscribersOptOut()`

```php
textsSubscribersOptOut($texts_subscribers_opt_out_request, $idempotency_key): object
```

Stop texting a number. Idempotent; the consent record is kept.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TextsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$texts_subscribers_opt_out_request = new \LinkyHub\Api\Model\TextsSubscribersOptOutRequest(); // \LinkyHub\Api\Model\TextsSubscribersOptOutRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->textsSubscribersOptOut($texts_subscribers_opt_out_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TextsApi->textsSubscribersOptOut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **texts_subscribers_opt_out_request** | [**\LinkyHub\Api\Model\TextsSubscribersOptOutRequest**](../Model/TextsSubscribersOptOutRequest.md)|  | |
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
