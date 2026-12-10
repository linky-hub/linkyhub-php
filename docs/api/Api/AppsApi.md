# LinkyHub\Api\AppsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**appsCreate()**](AppsApi.md#appsCreate) | **POST** /apps | Register an OAuth app owned by this account. It starts in development. The response carries the client secret, once. |
| [**appsDelete()**](AppsApi.md#appsDelete) | **DELETE** /apps/{appId} | Delete the app. Every token it holds stops working and every creator who connected it is disconnected. |
| [**appsGet()**](AppsApi.md#appsGet) | **GET** /apps/{appId} | One of this account’s OAuth apps. |
| [**appsList()**](AppsApi.md#appsList) | **GET** /apps | The OAuth apps this account registered, newest first, with client ids and redirect URIs. Never secrets. |
| [**appsRotateSecret()**](AppsApi.md#appsRotateSecret) | **POST** /apps/{appId}/rotate-secret | A new client secret, returned once. The old one keeps working for 24 hours. |
| [**appsSubmit()**](AppsApi.md#appsSubmit) | **POST** /apps/{appId}/submit | Ask Linky Hub to review the app. Once approved, any creator can connect it. |
| [**appsUpdate()**](AppsApi.md#appsUpdate) | **PATCH** /apps/{appId} | Change an app’s listing and registration. Only the fields sent change; redirectUris and scopes replace the lists. |
| [**appsWebhookDelete()**](AppsApi.md#appsWebhookDelete) | **DELETE** /apps/{appId}/webhook | Remove the app’s webhook. Deliveries stop. |
| [**appsWebhookGet()**](AppsApi.md#appsWebhookGet) | **GET** /apps/{appId}/webhook | The app’s webhook: url, events, createdAt and lastDeliveryAt. Never the secret. 404 when none is set. |
| [**appsWebhookRotateSecret()**](AppsApi.md#appsWebhookRotateSecret) | **POST** /apps/{appId}/webhook/rotate-secret | A new signing secret, returned once. Deliveries are signed with both secrets until previousSecretExpiresAt (24 hours). |
| [**appsWebhookSet()**](AppsApi.md#appsWebhookSet) | **PUT** /apps/{appId}/webhook | Set the app’s one webhook URL and events (https on a public host). The signing secret (whsec_…) is returned only when the webhook is first created; it is null on later calls. |
| [**appsWebhookTest()**](AppsApi.md#appsWebhookTest) | **POST** /apps/{appId}/webhook/test | Send one signed &#x60;ping&#x60; event to the webhook URL, about your own account. The answer describes the delivery attempt. |


## `appsCreate()`

```php
appsCreate($apps_create_request): object
```

Register an OAuth app owned by this account. It starts in development. The response carries the client secret, once.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$apps_create_request = new \LinkyHub\Api\Model\AppsCreateRequest(); // \LinkyHub\Api\Model\AppsCreateRequest

try {
    $result = $apiInstance->appsCreate($apps_create_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **apps_create_request** | [**\LinkyHub\Api\Model\AppsCreateRequest**](../Model/AppsCreateRequest.md)|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsDelete()`

```php
appsDelete($app_id): object
```

Delete the app. Every token it holds stops working and every creator who connected it is disconnected.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsDelete($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsGet()`

```php
appsGet($app_id): object
```

One of this account’s OAuth apps.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsGet($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsList()`

```php
appsList(): \LinkyHub\Api\Model\PagesList200Response
```

The OAuth apps this account registered, newest first, with client ids and redirect URIs. Never secrets.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->appsList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\LinkyHub\Api\Model\PagesList200Response**](../Model/PagesList200Response.md)

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsRotateSecret()`

```php
appsRotateSecret($app_id): object
```

A new client secret, returned once. The old one keeps working for 24 hours.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsRotateSecret($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsRotateSecret: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsSubmit()`

```php
appsSubmit($app_id): object
```

Ask Linky Hub to review the app. Once approved, any creator can connect it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsSubmit($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsSubmit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsUpdate()`

```php
appsUpdate($app_id, $apps_update_request): object
```

Change an app’s listing and registration. Only the fields sent change; redirectUris and scopes replace the lists.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string
$apps_update_request = new \LinkyHub\Api\Model\AppsUpdateRequest(); // \LinkyHub\Api\Model\AppsUpdateRequest

try {
    $result = $apiInstance->appsUpdate($app_id, $apps_update_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsUpdate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |
| **apps_update_request** | [**\LinkyHub\Api\Model\AppsUpdateRequest**](../Model/AppsUpdateRequest.md)|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsWebhookDelete()`

```php
appsWebhookDelete($app_id): object
```

Remove the app’s webhook. Deliveries stop.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsWebhookDelete($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsWebhookDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsWebhookGet()`

```php
appsWebhookGet($app_id): object
```

The app’s webhook: url, events, createdAt and lastDeliveryAt. Never the secret. 404 when none is set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsWebhookGet($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsWebhookGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsWebhookRotateSecret()`

```php
appsWebhookRotateSecret($app_id): object
```

A new signing secret, returned once. Deliveries are signed with both secrets until previousSecretExpiresAt (24 hours).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsWebhookRotateSecret($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsWebhookRotateSecret: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsWebhookSet()`

```php
appsWebhookSet($app_id, $apps_webhook_set_request): object
```

Set the app’s one webhook URL and events (https on a public host). The signing secret (whsec_…) is returned only when the webhook is first created; it is null on later calls.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string
$apps_webhook_set_request = new \LinkyHub\Api\Model\AppsWebhookSetRequest(); // \LinkyHub\Api\Model\AppsWebhookSetRequest

try {
    $result = $apiInstance->appsWebhookSet($app_id, $apps_webhook_set_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsWebhookSet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |
| **apps_webhook_set_request** | [**\LinkyHub\Api\Model\AppsWebhookSetRequest**](../Model/AppsWebhookSetRequest.md)|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `appsWebhookTest()`

```php
appsWebhookTest($app_id): object
```

Send one signed `ping` event to the webhook URL, about your own account. The answer describes the delivery attempt.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\AppsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$app_id = 'app_id_example'; // string

try {
    $result = $apiInstance->appsWebhookTest($app_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AppsApi->appsWebhookTest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **app_id** | **string**|  | |

### Return type

**object**

### Authorization

[personalKey](../../README.md#personalKey)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
