# LinkyHub\Api\InventoryApi



All URIs are relative to https://linkyhub.net/api/v3, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**inventorySet()**](InventoryApi.md#inventorySet) | **PUT** /products/{productId}/inventory | Set a product’s stock. 0 marks it sold out; null means unlimited. |


## `inventorySet()`

```php
inventorySet($product_id, $inventory_set_request): object
```

Set a product’s stock. 0 marks it sold out; null means unlimited.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: personalKey
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

// Configure OAuth2 access token for authorization: atlas
$config = LinkyHub\Api\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new LinkyHub\Api\Api\InventoryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$product_id = 'product_id_example'; // string
$inventory_set_request = new \LinkyHub\Api\Model\InventorySetRequest(); // \LinkyHub\Api\Model\InventorySetRequest

try {
    $result = $apiInstance->inventorySet($product_id, $inventory_set_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InventoryApi->inventorySet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **product_id** | **string**|  | |
| **inventory_set_request** | [**\LinkyHub\Api\Model\InventorySetRequest**](../Model/InventorySetRequest.md)|  | |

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
