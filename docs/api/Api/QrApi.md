# LinkyHub\Api\QrApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**qrGet()**](QrApi.md#qrGet) | **GET** /qr | An SVG QR code pointing at the creator’s page, in their colours and optionally with their avatar. |


## `qrGet()`

```php
qrGet($foreground, $background, $size, $logo, $margin, $track, $utm_medium, $short_link_id): object
```

An SVG QR code pointing at the creator’s page, in their colours and optionally with their avatar.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\QrApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$foreground = 'foreground_example'; // string
$background = 'background_example'; // string
$size = 56; // int
$logo = True; // bool
$margin = 56; // int
$track = True; // bool
$utm_medium = 'utm_medium_example'; // string
$short_link_id = 'short_link_id_example'; // string

try {
    $result = $apiInstance->qrGet($foreground, $background, $size, $logo, $margin, $track, $utm_medium, $short_link_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling QrApi->qrGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **foreground** | **string**|  | [optional] |
| **background** | **string**|  | [optional] |
| **size** | **int**|  | [optional] |
| **logo** | **bool**|  | [optional] |
| **margin** | **int**|  | [optional] |
| **track** | **bool**|  | [optional] |
| **utm_medium** | **string**|  | [optional] |
| **short_link_id** | **string**|  | [optional] |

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
