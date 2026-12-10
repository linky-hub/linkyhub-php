# LinkyHub\Api\InvoicesApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**invoicesCreate()**](InvoicesApi.md#invoicesCreate) | **POST** /invoices | Create a one-line draft invoice. |
| [**invoicesDelete()**](InvoicesApi.md#invoicesDelete) | **DELETE** /invoices/{invoiceId} | Delete a draft invoice. Anything sent is voided instead, so numbering stays continuous. |
| [**invoicesGet()**](InvoicesApi.md#invoicesGet) | **GET** /invoices/{invoiceId} | One invoice in full: client, lines, tax, totals and dates. |
| [**invoicesList()**](InvoicesApi.md#invoicesList) | **GET** /invoices | Invoices sent, and whether they were paid. |
| [**invoicesReplace()**](InvoicesApi.md#invoicesReplace) | **PUT** /invoices/{invoiceId} | Rewrite a draft or sent invoice: client, lines, tax, notes, due date. Paid and void ones are fixed. |
| [**invoicesSend()**](InvoicesApi.md#invoicesSend) | **POST** /invoices/{invoiceId}/send | Mark an invoice sent and email the client its link. |
| [**invoicesUpdate()**](InvoicesApi.md#invoicesUpdate) | **PATCH** /invoices/{invoiceId} | Mark an invoice paid or void. |


## `invoicesCreate()`

```php
invoicesCreate($invoices_create_request): object
```

Create a one-line draft invoice.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoices_create_request = new \LinkyHub\Api\Model\InvoicesCreateRequest(); // \LinkyHub\Api\Model\InvoicesCreateRequest

try {
    $result = $apiInstance->invoicesCreate($invoices_create_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoices_create_request** | [**\LinkyHub\Api\Model\InvoicesCreateRequest**](../Model/InvoicesCreateRequest.md)|  | |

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

## `invoicesDelete()`

```php
invoicesDelete($invoice_id): object
```

Delete a draft invoice. Anything sent is voided instead, so numbering stays continuous.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_id = 'invoice_id_example'; // string

try {
    $result = $apiInstance->invoicesDelete($invoice_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_id** | **string**|  | |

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

## `invoicesGet()`

```php
invoicesGet($invoice_id): object
```

One invoice in full: client, lines, tax, totals and dates.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_id = 'invoice_id_example'; // string

try {
    $result = $apiInstance->invoicesGet($invoice_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_id** | **string**|  | |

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

## `invoicesList()`

```php
invoicesList(): \LinkyHub\Api\Model\PagesList200Response
```

Invoices sent, and whether they were paid.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->invoicesList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesList: ', $e->getMessage(), PHP_EOL;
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

## `invoicesReplace()`

```php
invoicesReplace($invoice_id, $invoices_replace_request): object
```

Rewrite a draft or sent invoice: client, lines, tax, notes, due date. Paid and void ones are fixed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_id = 'invoice_id_example'; // string
$invoices_replace_request = new \LinkyHub\Api\Model\InvoicesReplaceRequest(); // \LinkyHub\Api\Model\InvoicesReplaceRequest

try {
    $result = $apiInstance->invoicesReplace($invoice_id, $invoices_replace_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesReplace: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_id** | **string**|  | |
| **invoices_replace_request** | [**\LinkyHub\Api\Model\InvoicesReplaceRequest**](../Model/InvoicesReplaceRequest.md)|  | |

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

## `invoicesSend()`

```php
invoicesSend($invoice_id): object
```

Mark an invoice sent and email the client its link.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_id = 'invoice_id_example'; // string

try {
    $result = $apiInstance->invoicesSend($invoice_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesSend: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_id** | **string**|  | |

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

## `invoicesUpdate()`

```php
invoicesUpdate($invoice_id, $invoices_update_request): object
```

Mark an invoice paid or void.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$invoice_id = 'invoice_id_example'; // string
$invoices_update_request = new \LinkyHub\Api\Model\InvoicesUpdateRequest(); // \LinkyHub\Api\Model\InvoicesUpdateRequest

try {
    $result = $apiInstance->invoicesUpdate($invoice_id, $invoices_update_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->invoicesUpdate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **invoice_id** | **string**|  | |
| **invoices_update_request** | [**\LinkyHub\Api\Model\InvoicesUpdateRequest**](../Model/InvoicesUpdateRequest.md)|  | |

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
