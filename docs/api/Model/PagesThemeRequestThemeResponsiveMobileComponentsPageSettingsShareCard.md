# # PagesThemeRequestThemeResponsiveMobileComponentsPageSettingsShareCard

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**layout** | **string** | Card layout. Default left (avatar beside the name). | [optional]
**avatar_shape** | **string** | Default circle. | [optional]
**show_avatar** | **bool** | Default true. | [optional]
**show_tagline** | **bool** | Default true. | [optional]
**tagline** | **string** | Line under the name. Default: first line of the bio. | [optional]
**title_size** | **int** | Name size in px. Default 68. | [optional]
**overlay** | **float** | Darkening over the background, 0–1. Default 0. | [optional]
**custom_image** | **string** | An uploaded share image (Page.ogImageUrl): normalize re-renders it as a 1200×630 PNG so WhatsApp, LinkedIn and iMessage accept it; direct links the upload as is. Default normalize. | [optional]
**image_fit** | **string** | normalize: crop to fill (cover) or fit inside on the page background (contain). Default cover. | [optional]
**focal_x** | **int** | Horizontal focal point (%) kept when a picture is cropped to fill (uploaded share image, background, cover). Default 50. | [optional]
**focal_y** | **int** | Vertical focal point (%). Default 50. | [optional]
**template** | **string** | classic: avatar and name; cover: the background or avatar full bleed with the name over it; miniPage: a phone-style list of the first links; featured: the first product or link image beside the name. Default classic. | [optional]
**buttons** | **int** | Link pills drawn on the card (miniPage defaults to 3, others 0). | [optional]
**tagline_lines** | **int** | Tagline lines before an ellipsis. Unset &#x3D; no limit. | [optional]
**safe_area** | **int** | Padding (px) around the content. Default 80. | [optional]
**square_safe** | **bool** | Keep content inside the central 630×630 so square crops (WhatsApp, iMessage) show all of it. Default false. | [optional]
**square_variant** | **bool** | Also link a 1200×1200 square image (first for the small X card). Default false. | [optional]
**block_pages** | **string** | Share links per block (/{username}/s/{blockId}) with their own preview card. Default off. | [optional]
**show_price** | **bool** | Block share cards show the product price. Default true. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
