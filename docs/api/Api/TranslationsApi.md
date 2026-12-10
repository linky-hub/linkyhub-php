# LinkyHub\Api\TranslationsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**translationsDelete()**](TranslationsApi.md#translationsDelete) | **DELETE** /page/translations/{locale} | Delete a translation. |
| [**translationsList()**](TranslationsApi.md#translationsList) | **GET** /page/translations | The main page’s language, its translations, which settings of each block are translatable, and the supported languages. |
| [**translationsSave()**](TranslationsApi.md#translationsSave) | **PUT** /page/translations/{locale} | Create or change a translation. Only fields sent are changed; isPublished adds it to the language switcher. |
| [**translationsSetDefault()**](TranslationsApi.md#translationsSetDefault) | **PUT** /page/locale | Set the language the main page is written in. |


## `translationsDelete()`

```php
translationsDelete($locale): object
```

Delete a translation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TranslationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$locale = 'locale_example'; // string

try {
    $result = $apiInstance->translationsDelete($locale);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TranslationsApi->translationsDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **locale** | **string**|  | |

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

## `translationsList()`

```php
translationsList(): \LinkyHub\Api\Model\PagesList200Response
```

The main page’s language, its translations, which settings of each block are translatable, and the supported languages.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TranslationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->translationsList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TranslationsApi->translationsList: ', $e->getMessage(), PHP_EOL;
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

## `translationsSave()`

```php
translationsSave($locale, $translations_save_request): object
```

Create or change a translation. Only fields sent are changed; isPublished adds it to the language switcher.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TranslationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$locale = 'locale_example'; // string
$translations_save_request = new \LinkyHub\Api\Model\TranslationsSaveRequest(); // \LinkyHub\Api\Model\TranslationsSaveRequest

try {
    $result = $apiInstance->translationsSave($locale, $translations_save_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TranslationsApi->translationsSave: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **locale** | **string**|  | |
| **translations_save_request** | [**\LinkyHub\Api\Model\TranslationsSaveRequest**](../Model/TranslationsSaveRequest.md)|  | |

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

## `translationsSetDefault()`

```php
translationsSetDefault($translations_set_default_request): object
```

Set the language the main page is written in.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\TranslationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$translations_set_default_request = new \LinkyHub\Api\Model\TranslationsSetDefaultRequest(); // \LinkyHub\Api\Model\TranslationsSetDefaultRequest

try {
    $result = $apiInstance->translationsSetDefault($translations_set_default_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TranslationsApi->translationsSetDefault: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **translations_set_default_request** | [**\LinkyHub\Api\Model\TranslationsSetDefaultRequest**](../Model/TranslationsSetDefaultRequest.md)|  | |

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
