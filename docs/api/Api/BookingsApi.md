# LinkyHub\Api\BookingsApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bookingsAvailabilityGet()**](BookingsApi.md#bookingsAvailabilityGet) | **GET** /bookings/availability | The weekly windows booking blocks draw their slots from. |
| [**bookingsAvailabilitySet()**](BookingsApi.md#bookingsAvailabilitySet) | **PUT** /bookings/availability | Replace the weekly availability. Minutes count from midnight in each rule’s time zone. |
| [**bookingsList()**](BookingsApi.md#bookingsList) | **GET** /bookings | Upcoming and past bookings. Attendee details only with orders:read_customer. |


## `bookingsAvailabilityGet()`

```php
bookingsAvailabilityGet(): object
```

The weekly windows booking blocks draw their slots from.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BookingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->bookingsAvailabilityGet();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BookingsApi->bookingsAvailabilityGet: ', $e->getMessage(), PHP_EOL;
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

## `bookingsAvailabilitySet()`

```php
bookingsAvailabilitySet($bookings_availability_set_request, $idempotency_key): object
```

Replace the weekly availability. Minutes count from midnight in each rule’s time zone.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BookingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bookings_availability_set_request = new \LinkyHub\Api\Model\BookingsAvailabilitySetRequest(); // \LinkyHub\Api\Model\BookingsAvailabilitySetRequest
$idempotency_key = 'idempotency_key_example'; // string | A unique key per action (a UUID). A retry with the same key returns the first response (header `idempotent-replayed: true`) instead of running again; with a different request, a 409. Kept 24 hours.

try {
    $result = $apiInstance->bookingsAvailabilitySet($bookings_availability_set_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BookingsApi->bookingsAvailabilitySet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bookings_availability_set_request** | [**\LinkyHub\Api\Model\BookingsAvailabilitySetRequest**](../Model/BookingsAvailabilitySetRequest.md)|  | |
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

## `bookingsList()`

```php
bookingsList($since): \LinkyHub\Api\Model\PagesList200Response
```

Upcoming and past bookings. Attendee details only with orders:read_customer.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\BookingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime

try {
    $result = $apiInstance->bookingsList($since);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling BookingsApi->bookingsList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **since** | **\DateTime**|  | [optional] |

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
