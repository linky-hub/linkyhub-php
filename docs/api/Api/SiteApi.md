# LinkyHub\Api\SiteApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**siteCheck()**](SiteApi.md#siteCheck) | **GET** /site/check | Fetches your saved site address like a visitor and reports what would break the proxied page: status, redirects leaving the path, Set-Cookie, canonical mismatch, a CSP that blocks Linky Hub assets, and whether two assets from the HTML load. |
| [**siteGet()**](SiteApi.md#siteGet) | **GET** /site | Serving the page on your own site: its address there (the canonical) and ready-made setups. A proxy must send the &#x60;x-linkhub-proxy: 1&#x60; header. |
| [**siteProxySnippet()**](SiteApi.md#siteProxySnippet) | **GET** /site/proxy-snippet | One ready-made proxy setup for serving the page at a path on your site: nginx, cloudflare-worker, vercel, next, caddy (or iframe). Serves /path and /path/ without a redirect, rewrites redirects, strips Cookie/Authorization and Set-Cookie, answers only on your host. |
| [**siteUpdate()**](SiteApi.md#siteUpdate) | **PUT** /site | Set where the page lives on your own site (Pro); search engines are pointed there. An empty siteUrl clears it. |


## `siteCheck()`

```php
siteCheck($url): object
```

Fetches your saved site address like a visitor and reports what would break the proxied page: status, redirects leaving the path, Set-Cookie, canonical mismatch, a CSP that blocks Linky Hub assets, and whether two assets from the HTML load.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\SiteApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$url = 'url_example'; // string

try {
    $result = $apiInstance->siteCheck($url);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SiteApi->siteCheck: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **url** | **string**|  | [optional] |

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

## `siteGet()`

```php
siteGet($path, $subpages): object
```

Serving the page on your own site: its address there (the canonical) and ready-made setups. A proxy must send the `x-linkhub-proxy: 1` header.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\SiteApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$path = 'path_example'; // string
$subpages = True; // bool

try {
    $result = $apiInstance->siteGet($path, $subpages);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SiteApi->siteGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **path** | **string**|  | [optional] |
| **subpages** | **bool**|  | [optional] |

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

## `siteProxySnippet()`

```php
siteProxySnippet($platform, $path, $host, $subpages): object
```

One ready-made proxy setup for serving the page at a path on your site: nginx, cloudflare-worker, vercel, next, caddy (or iframe). Serves /path and /path/ without a redirect, rewrites redirects, strips Cookie/Authorization and Set-Cookie, answers only on your host.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\SiteApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string
$path = 'path_example'; // string
$host = 'host_example'; // string
$subpages = True; // bool

try {
    $result = $apiInstance->siteProxySnippet($platform, $path, $host, $subpages);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SiteApi->siteProxySnippet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**|  | |
| **path** | **string**|  | [optional] |
| **host** | **string**|  | [optional] |
| **subpages** | **bool**|  | [optional] |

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

## `siteUpdate()`

```php
siteUpdate($site_update_request, $idempotency_key): object
```

Set where the page lives on your own site (Pro); search engines are pointed there. An empty siteUrl clears it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\SiteApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_update_request = new \LinkyHub\Api\Model\SiteUpdateRequest(); // \LinkyHub\Api\Model\SiteUpdateRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->siteUpdate($site_update_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SiteApi->siteUpdate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_update_request** | [**\LinkyHub\Api\Model\SiteUpdateRequest**](../Model/SiteUpdateRequest.md)|  | |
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
