# LinkyHub\Api\ReviewsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**reviewsList()**](ReviewsApi.md#reviewsList) | **GET** /reviews | Buyer reviews, newest first (100 at most). approved&#x3D;false lists those waiting for moderation. |
| [**reviewsModerate()**](ReviewsApi.md#reviewsModerate) | **POST** /reviews/{reviewId} | Approve (shown on the product) or hide a review; delete removes it. |


## `reviewsList()`

```php
reviewsList($approved, $product_id): \LinkyHub\Api\Model\PagesList200Response
```

Buyer reviews, newest first (100 at most). approved=false lists those waiting for moderation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\ReviewsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$approved = 'approved_example'; // string
$product_id = 'product_id_example'; // string

try {
    $result = $apiInstance->reviewsList($approved, $product_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReviewsApi->reviewsList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **approved** | **string**|  | [optional] |
| **product_id** | **string**|  | [optional] |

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

## `reviewsModerate()`

```php
reviewsModerate($review_id, $reviews_moderate_request, $idempotency_key): object
```

Approve (shown on the product) or hide a review; delete removes it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\ReviewsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$review_id = 'review_id_example'; // string
$reviews_moderate_request = new \LinkyHub\Api\Model\ReviewsModerateRequest(); // \LinkyHub\Api\Model\ReviewsModerateRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->reviewsModerate($review_id, $reviews_moderate_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ReviewsApi->reviewsModerate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **review_id** | **string**|  | |
| **reviews_moderate_request** | [**\LinkyHub\Api\Model\ReviewsModerateRequest**](../Model/ReviewsModerateRequest.md)|  | |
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
