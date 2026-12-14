# # DraftsSaveRequestBlocksInnerStyle

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**text_color** | **string** | Use a colour like #4f46e5, #4f46e580 (with transparency), rgb(79 70 229 / 50%), hsl(243 75% 59%), oklch(0.51 0.23 277) or a name like white. | [optional]
**background_color** | **string** | Fills the block wrapper. | [optional]
**button_color** | **string** | Overrides the theme button colour inside this block. | [optional]
**accent_color** | **string** | Use a colour like #4f46e5, #4f46e580 (with transparency), rgb(79 70 229 / 50%), hsl(243 75% 59%), oklch(0.51 0.23 277) or a name like white. | [optional]
**border_color** | **string** | Use a colour like #4f46e5, #4f46e580 (with transparency), rgb(79 70 229 / 50%), hsl(243 75% 59%), oklch(0.51 0.23 277) or a name like white. | [optional]
**radius** | **int** | Corner radius in px for this block: its wrapper, buttons and every surface in it (cards, tiles, chips, inputs, media). Overrides the theme corners. | [optional]
**padding** | **int** | Inner padding in px. | [optional]
**space_above** | **int** | Space above this block in px (-32 to 160); replaces the theme gap between blocks there. Unset &#x3D; the theme gap. | [optional]
**space_below** | **int** | Space below this block in px (-32 to 160); replaces the theme gap between blocks there. Unset &#x3D; the theme gap. | [optional]
**font_family** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleFontFamily**](BlocksCreateRequestStyleFontFamily.md) |  | [optional]
**align** | **string** | Content alignment; overrides the theme default (components.spacing.align). | [optional]
**look** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleLook**](BlocksCreateRequestStyleLook.md) |  | [optional]
**media_load** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleMediaLoad**](BlocksCreateRequestStyleMediaLoad.md) |  | [optional]
**surface** | [**\LinkyHub\Api\Model\BlocksUpdateRequestStyleSurface**](BlocksUpdateRequestStyleSurface.md) |  | [optional]
**animation** | **string** |  | [optional]
**animation_options** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleAnimationOptions**](BlocksCreateRequestStyleAnimationOptions.md) |  | [optional]
**reveal** | **string** | How this block enters with the page&#39;s reveal on scroll (theme motion.reveal); none opts it out. Absent &#x3D; the page&#39;s style. | [optional]
**item_stagger** | **int** | Items of this block (cards, stats, images…) enter one after another, this many ms apart (0 to 400), when the block appears. Off for reduced motion. Absent/0 &#x3D; together. | [optional]
**effects** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleEffects**](BlocksCreateRequestStyleEffects.md) |  | [optional]
**item_effects** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleItemEffectsInner[]**](BlocksCreateRequestStyleItemEffectsInner.md) | Effects on one item only (the Nth link, card, image…): [{ item: 2, effects: [{ kind: \&quot;glow\&quot; }] }]. Wins over the item effects above. | [optional]
**device** | **string** | Show the block only on this device (CSS, breakpoint 768px). Absent &#x3D; both. | [optional]
**responsive** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleResponsive**](BlocksCreateRequestStyleResponsive.md) |  | [optional]
**responsive_style** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleResponsiveStyle**](BlocksCreateRequestStyleResponsiveStyle.md) |  | [optional]
**order** | [**\LinkyHub\Api\Model\BlocksCreateRequestStyleOrder**](BlocksCreateRequestStyleOrder.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
