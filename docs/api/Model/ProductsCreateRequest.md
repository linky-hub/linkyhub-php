# # ProductsCreateRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  |
**description** | **string** | Plain text; line breaks are kept. | [optional]
**images** | [**\LinkyHub\Api\Model\ProductsCreateRequestImagesInner[]**](ProductsCreateRequestImagesInner.md) | The whole gallery, cover first. | [optional]
**price_cents** | **int** | In the smallest currency unit: 12.50 is 1250. |
**compare_at_cents** | **int** | Shown struck through. Null clears it. | [optional]
**currency** | **string** | ISO 4217. Defaults to USD. | [optional]
**sold_out** | **bool** |  | [optional]
**allow_custom_amount** | **bool** | Pay what you want: the buyer picks the amount. | [optional]
**minimum_cents** | **int** | With allowCustomAmount: the lowest amount accepted. | [optional]
**is_physical** | **bool** | Shipped goods: checkout collects a shipping address and the order waits for fulfilment. | [optional]
**inventory** | **int** | Units in stock; null for unlimited. | [optional]
**page_id** | **string** | Defaults to the main page. | [optional]
**variants** | [**\LinkyHub\Api\Model\ProductsCreateRequestVariantsInner[]**](ProductsCreateRequestVariantsInner.md) |  | [optional]
**external_id** | **string** | Your own id for it, unique per creator for your app. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
