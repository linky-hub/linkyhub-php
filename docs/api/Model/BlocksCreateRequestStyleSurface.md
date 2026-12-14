# # BlocksCreateRequestStyleSurface

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**preset** | **string** | Named starting point; the other keys override it. | [optional]
**fill** | **string** | none | solid (color) | gradient | image | glass | tint (accent/secondary wash). | [optional]
**color** | **string** | Solid fill colour. | [optional]
**gradient** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceGradient**](BlocksCreateRequestStyleSurfaceGradient.md) |  | [optional]
**image** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceImage**](BlocksCreateRequestStyleSurfaceImage.md) |  | [optional]
**glass** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceGlass**](BlocksCreateRequestStyleSurfaceGlass.md) |  | [optional]
**tint** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceTint**](BlocksCreateRequestStyleSurfaceTint.md) |  | [optional]
**border** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceBorder**](BlocksCreateRequestStyleSurfaceBorder.md) |  | [optional]
**shadow** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleSurfaceShadow**](BlocksCreateRequestStyleSurfaceShadow.md) |  | [optional]
**padding** | **string** | Density. | [optional]
**radius** | **int** | Corner radius in px (sets the card shape token). | [optional]
**text** | **string** | Use a colour like #4f46e5, #4f46e580 (with transparency), rgb(79 70 229 / 50%), hsl(243 75% 59%), oklch(0.51 0.23 277) or a name like white. | [optional]
**hover** | **string** |  | [optional]
**hover_ms** | **int** | Hover transition in ms (off under reduced motion). | [optional]
**accent** | **string** | Accent for this surface: icon tile, accent borders, glow. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
