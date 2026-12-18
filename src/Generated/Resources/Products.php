<?php

// Written by scripts/generate.php from the API reference. Do not edit by hand.

declare(strict_types=1);

namespace Shoply\Generated\Resources;

use Shoply\Generated\Caller;

final class Products
{

    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * **List products**
     *
     * The store's products, in the store's own order, each with its variants, pictures, categories and stock counts. A store holds as many as its plan does, up to 1,000: ask for them a page at a time with `page` or `perPage`, and `pages` and `total` say how many there are. With neither, every product, in one answer. The delivery instructions, the product's and each variant's, are sent only to a key with `stock.read` as well: without it each is empty, and the product says `goodsHidden`.
     *
     * Needs the `products.read` permission (Read Products).
     *
     * Fields:
     *
     * - `visibility`: Only products with this visibility.
     * - `search`: Only products whose name contains this.
     * - `page`: Which page of the list. The first is 1. Left out, it is 1.
     * - `perPage`: How many a page holds, up to 100. Asking for a page and not saying is 50. Left out, it is 50.
     *
     * @param array{
     *     visibility?: 'public'|'unlisted'|'private'|'on_hold',
     *     search?: string,
     *     page?: int,
     *     perPage?: int
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return \Shoply\Page<array{
     *     id: string,
     *     storeId: string,
     *     name: string,
     *     slug: string,
     *     description: string,
     *     seoTitle: string,
     *     seoDescription: string,
     *     image: string,
     *     imageUrl: mixed,
     *     visibility: string,
     *     planPaused: bool,
     *     sort: int|float,
     *     isBestSeller: bool,
     *     badges: list<array{
     *         label: string,
     *         color: string,
     *         kind: string
     *     }>,
     *     features: list<array{
     *         type: string,
     *         name: string
     *     }>,
     *     deliveryInstructions: string,
     *     blockedPaymentMethods: array<mixed>,
     *     paymentFees: array<mixed>,
     *     discordRoles: array<mixed>,
     *     discordLinking: string,
     *     showViewers: bool,
     *     showSales: bool,
     *     salesWindow: string,
     *     saleNotifications: bool,
     *     metadata: string,
     *     dateCreated: string,
     *     updatedAt: string,
     *     categoryIds: list<string>,
     *     unitsSold: int|float,
     *     revenue: int|float,
     *     lowPrice: int|float,
     *     highPrice: int|float,
     *     totalStock: int|float,
     *     untrackedVariants: int|float,
     *     imageCount: int|float,
     *     images: array<mixed>,
     *     variants: list<array{
     *         id: string,
     *         label: string,
     *         price: int|float,
     *         duration: string,
     *         durationDays: int|float,
     *         stockMode: int|float,
     *         minQuantity: int|float,
     *         maxQuantity: int|float,
     *         stock: int|float,
     *         keyCount: int|float,
     *         fileCount: int|float,
     *         deliveryMethods: list<string>,
     *         deliveryType: string,
     *         deliveryInstructions: string,
     *         dynamicUrl: string,
     *         customFieldsOn: bool,
     *         customFields: array<mixed>,
     *         sort: int|float,
     *         blockedPaymentMethods: array<mixed>,
     *         discordRoles: array<mixed>,
     *         discordLinking: string
     *     }>,
     *     runningSubscriptions: int|float
     * }>
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/list-products
     */
    public function list(array $params = [], array $options = []): \Shoply\Page
    {
        return $this->caller->call('products.list', [], $params, $options);
    }

    /**
     * **Create a product**
     *
     * Adds a product with its variants. A store holds as many products as its plan does. Stock is added afterwards, a variant at a time, with the variant IDs in the answer.
     *
     * A refusal names the field, and for a variant its place in the list: `variants.0.price`.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `name` (required): The product's name.
     * - `slug`: The last part of its address on the storefront. Left out, it is made from the name.
     * - `description`: What the product page says. Plain text with a few marks: a line that starts with `#` is a heading, one that starts with `-` is a point of a list, a blank line ends a paragraph, and `**bold**` and backticks for code work inside a line.
     * - `visibility`: `public` is listed and can be bought. `unlisted` can be bought by whoever has its link. `private` cannot be bought. `on_hold` is listed as a public product is and cannot be bought: its page says it is on hold, and every checkout refuses it. Left out, it is "public".
     * - `variants` (required): The product's options, 1 to 100 of them, in the order buyers see them. A variant of the product that is not in this list is removed.
     * - `deliveryInstructions`: Text sent to the buyer with every variant of the product once the order is paid, whatever the variant delivers, up to 20,000 characters. A variant's own instructions are sent after it. Empty is none. Left out on an update, it stays as it is. Read and changed with `stock.read` as well: from a key without it, text that isn't empty is refused, and empty or left out keeps what is there.
     * - `categoryIds`: The categories it is in. Left out on an update, they stay as they are.
     * - `isBestSeller`: Whether the storefront marks it as a best seller. Left out, it is false.
     * - `badges`: Up to 3 short labels on the product. Left out on an update, they stay as they are.
     * - `features`: What the product does, as a list. Each entry is a feature on its own or a named group of features. Up to 500 features and 30 groups. Left out on an update, they stay as they are.
     * - `blockedPaymentMethods`: Payment methods the product cannot be bought with, by their names in the payment methods list. Left out on an update, they stay as they are.
     * - `discordRoles`: Discord roles every variant of the product gives, each as `server ID:role ID`. A product and its variants give up to 25 in all. Left out on an update, they stay as they are.
     * - `discordLinking`: Whether its buyers must link their Discord at checkout: `store` follows the store's setting, `required` holds Pay until they link, `optional` lets them skip it. Left out on an update, it stays as it is.
     * - `paymentFees`: What a payment method adds to this product's price: a payment method's name, and under it `percent` and `fixed`. A fee can only add. Left out on an update, the fees stay as they are.
     * - `salesWindow`: The period the storefront's "sold" figure for this product counts. Left out, it is "all".
     * - `metadata`: Anything of your own to keep with the product, as JSON. Shoply stores it and does nothing with it. It is answered as text.
     * - `seoTitle`: The product's own title in search results, up to 70 characters. Empty is its name.
     * - `seoDescription`: Its own description in search results, up to 200 characters. Empty is its description.
     *
     * @param array{
     *     name: string,
     *     slug?: string,
     *     description?: string,
     *     visibility?: 'public'|'unlisted'|'private'|'on_hold',
     *     variants: list<array{
     *         id?: string,
     *         label: string,
     *         price: int|float,
     *         minQuantity?: int,
     *         maxQuantity?: int,
     *         deliveryMethods?: list<'license_keys'|'instructions'|'dynamic'|'files'>,
     *         stockMode?: 1|2|3,
     *         stock?: int,
     *         deliveryInstructions?: string,
     *         dynamicUrl?: string,
     *         customFieldsOn?: bool,
     *         customFields?: list<array{
     *             label: string,
     *             key?: string,
     *             type?: 'text'|'long_text'|'number'|'dropdown'|'choice'|'tick',
     *             required?: bool,
     *             placeholder?: string,
     *             hint?: string,
     *             options?: list<string>
     *         }>,
     *         blockedPaymentMethods?: list<string>,
     *         discordRoles?: list<string>,
     *         discordLinking?: 'product'|'required'|'optional',
     *         sort?: int
     *     }>,
     *     deliveryInstructions?: string,
     *     categoryIds?: list<string>,
     *     isBestSeller?: bool,
     *     badges?: list<array{
     *         label: string,
     *         color?: ''|'blue'|'green'|'amber'|'red'|'purple'|'gray',
     *         kind?: 'label'|'status'
     *     }>,
     *     features?: list<array{
     *         type: 'feature'|'category',
     *         name: string,
     *         features?: list<string>
     *     }>,
     *     blockedPaymentMethods?: list<string>,
     *     discordRoles?: list<string>,
     *     discordLinking?: 'store'|'required'|'optional',
     *     paymentFees?: array<string, mixed>,
     *     salesWindow?: 'all'|'1h'|'6h'|'12h'|'24h'|'7d'|'30d',
     *     metadata?: array<string, mixed>,
     *     seoTitle?: string,
     *     seoDescription?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     storeId: string,
     *     name: string,
     *     slug: string,
     *     description: string,
     *     seoTitle: string,
     *     seoDescription: string,
     *     image: string,
     *     imageUrl: mixed,
     *     visibility: string,
     *     planPaused: bool,
     *     sort: int|float,
     *     isBestSeller: bool,
     *     badges: list<array{
     *         label: string,
     *         color: string,
     *         kind: string
     *     }>,
     *     features: list<array{
     *         type: string,
     *         name: string
     *     }>,
     *     deliveryInstructions: string,
     *     blockedPaymentMethods: array<mixed>,
     *     paymentFees: array<mixed>,
     *     discordRoles: array<mixed>,
     *     discordLinking: string,
     *     showViewers: bool,
     *     showSales: bool,
     *     salesWindow: string,
     *     saleNotifications: bool,
     *     metadata: string,
     *     dateCreated: string,
     *     updatedAt: string,
     *     categoryIds: list<string>,
     *     unitsSold: int|float,
     *     revenue: int|float,
     *     lowPrice: int|float,
     *     highPrice: int|float,
     *     totalStock: int|float,
     *     untrackedVariants: int|float,
     *     imageCount: int|float,
     *     images: array<mixed>,
     *     variants: list<array{
     *         id: string,
     *         label: string,
     *         price: int|float,
     *         duration: string,
     *         durationDays: int|float,
     *         stockMode: int|float,
     *         minQuantity: int|float,
     *         maxQuantity: int|float,
     *         stock: int|float,
     *         keyCount: int|float,
     *         fileCount: int|float,
     *         deliveryMethods: list<string>,
     *         deliveryType: string,
     *         deliveryInstructions: string,
     *         dynamicUrl: string,
     *         customFieldsOn: bool,
     *         customFields: array<mixed>,
     *         sort: int|float,
     *         blockedPaymentMethods: array<mixed>,
     *         discordRoles: array<mixed>,
     *         discordLinking: string
     *     }>,
     *     runningSubscriptions: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/create-a-product
     */
    public function create(array $params, array $options = []): mixed
    {
        return $this->caller->call('products.create', [], $params, $options);
    }

    /**
     * **Get a product**
     *
     * One product, with everything its editor shows. Its delivery instructions, and each variant's, are sent only to a key with `stock.read` as well: without it each is empty, and the product says `goodsHidden`.
     *
     * Needs the `products.read` permission (Read Products).
     *
     * @param string $productId The product.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     storeId: string,
     *     name: string,
     *     slug: string,
     *     description: string,
     *     seoTitle: string,
     *     seoDescription: string,
     *     image: string,
     *     imageUrl: mixed,
     *     visibility: string,
     *     planPaused: bool,
     *     sort: int|float,
     *     isBestSeller: bool,
     *     badges: list<array{
     *         label: string,
     *         color: string,
     *         kind: string
     *     }>,
     *     features: list<array{
     *         type: string,
     *         name: string
     *     }>,
     *     deliveryInstructions: string,
     *     blockedPaymentMethods: array<mixed>,
     *     paymentFees: array<mixed>,
     *     discordRoles: array<mixed>,
     *     discordLinking: string,
     *     showViewers: bool,
     *     showSales: bool,
     *     salesWindow: string,
     *     saleNotifications: bool,
     *     metadata: string,
     *     dateCreated: string,
     *     updatedAt: string,
     *     categoryIds: list<string>,
     *     unitsSold: int|float,
     *     revenue: int|float,
     *     lowPrice: int|float,
     *     highPrice: int|float,
     *     totalStock: int|float,
     *     untrackedVariants: int|float,
     *     imageCount: int|float,
     *     images: array<mixed>,
     *     variants: list<array{
     *         id: string,
     *         label: string,
     *         price: int|float,
     *         duration: string,
     *         durationDays: int|float,
     *         stockMode: int|float,
     *         minQuantity: int|float,
     *         maxQuantity: int|float,
     *         stock: int|float,
     *         keyCount: int|float,
     *         fileCount: int|float,
     *         deliveryMethods: list<string>,
     *         deliveryType: string,
     *         deliveryInstructions: string,
     *         dynamicUrl: string,
     *         customFieldsOn: bool,
     *         customFields: array<mixed>,
     *         sort: int|float,
     *         blockedPaymentMethods: array<mixed>,
     *         discordRoles: array<mixed>,
     *         discordLinking: string
     *     }>,
     *     runningSubscriptions: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/get-a-product
     */
    public function show(string $productId, array $options = []): mixed
    {
        return $this->caller->call('products.show', [$productId], [], $options);
    }

    /**
     * **Update a product**
     *
     * Saves the product whole, as its editor does: send every field as it should be. `variants` is the complete list. An entry with an `id` changes that variant, an entry without one is added, and a variant left out is removed with its unsold stock, which needs the `stock.write` permission as well where it holds unsold keys or files. Buyers keep what they paid for: the keys delivered to them stay with their orders, and the files they bought stay on their orders to download.
     *
     * Read the product first and send it back changed. The fields that say "stay as they are" are the only ones that may be left out.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `name` (required): The product's name.
     * - `slug`: The last part of its address on the storefront. Left out, it is made from the name.
     * - `description`: What the product page says. Plain text with a few marks: a line that starts with `#` is a heading, one that starts with `-` is a point of a list, a blank line ends a paragraph, and `**bold**` and backticks for code work inside a line.
     * - `visibility`: `public` is listed and can be bought. `unlisted` can be bought by whoever has its link. `private` cannot be bought. `on_hold` is listed as a public product is and cannot be bought: its page says it is on hold, and every checkout refuses it. Left out, it is "public".
     * - `variants` (required): The product's options, 1 to 100 of them, in the order buyers see them. A variant of the product that is not in this list is removed.
     * - `deliveryInstructions`: Text sent to the buyer with every variant of the product once the order is paid, whatever the variant delivers, up to 20,000 characters. A variant's own instructions are sent after it. Empty is none. Left out on an update, it stays as it is. Read and changed with `stock.read` as well: from a key without it, text that isn't empty is refused, and empty or left out keeps what is there.
     * - `categoryIds`: The categories it is in. Left out on an update, they stay as they are.
     * - `isBestSeller`: Whether the storefront marks it as a best seller. Left out, it is false.
     * - `badges`: Up to 3 short labels on the product. Left out on an update, they stay as they are.
     * - `features`: What the product does, as a list. Each entry is a feature on its own or a named group of features. Up to 500 features and 30 groups. Left out on an update, they stay as they are.
     * - `blockedPaymentMethods`: Payment methods the product cannot be bought with, by their names in the payment methods list. Left out on an update, they stay as they are.
     * - `discordRoles`: Discord roles every variant of the product gives, each as `server ID:role ID`. A product and its variants give up to 25 in all. Left out on an update, they stay as they are.
     * - `discordLinking`: Whether its buyers must link their Discord at checkout: `store` follows the store's setting, `required` holds Pay until they link, `optional` lets them skip it. Left out on an update, it stays as it is.
     * - `paymentFees`: What a payment method adds to this product's price: a payment method's name, and under it `percent` and `fixed`. A fee can only add. Left out on an update, the fees stay as they are.
     * - `salesWindow`: The period the storefront's "sold" figure for this product counts. Left out, it is "all".
     * - `metadata`: Anything of your own to keep with the product, as JSON. Shoply stores it and does nothing with it. It is answered as text.
     * - `seoTitle`: The product's own title in search results, up to 70 characters. Empty is its name.
     * - `seoDescription`: Its own description in search results, up to 200 characters. Empty is its description.
     * - `expectedUpdatedAt`: The `updatedAt` you last read. Sent, the change is refused with `stale_write` if the record has changed since. Left out, it is saved whatever happened in between.
     *
     * @param string $productId The product.
     * @param array{
     *     name: string,
     *     slug?: string,
     *     description?: string,
     *     visibility?: 'public'|'unlisted'|'private'|'on_hold',
     *     variants: list<array{
     *         id?: string,
     *         label: string,
     *         price: int|float,
     *         minQuantity?: int,
     *         maxQuantity?: int,
     *         deliveryMethods?: list<'license_keys'|'instructions'|'dynamic'|'files'>,
     *         stockMode?: 1|2|3,
     *         stock?: int,
     *         deliveryInstructions?: string,
     *         dynamicUrl?: string,
     *         customFieldsOn?: bool,
     *         customFields?: list<array{
     *             label: string,
     *             key?: string,
     *             type?: 'text'|'long_text'|'number'|'dropdown'|'choice'|'tick',
     *             required?: bool,
     *             placeholder?: string,
     *             hint?: string,
     *             options?: list<string>
     *         }>,
     *         blockedPaymentMethods?: list<string>,
     *         discordRoles?: list<string>,
     *         discordLinking?: 'product'|'required'|'optional',
     *         sort?: int
     *     }>,
     *     deliveryInstructions?: string,
     *     categoryIds?: list<string>,
     *     isBestSeller?: bool,
     *     badges?: list<array{
     *         label: string,
     *         color?: ''|'blue'|'green'|'amber'|'red'|'purple'|'gray',
     *         kind?: 'label'|'status'
     *     }>,
     *     features?: list<array{
     *         type: 'feature'|'category',
     *         name: string,
     *         features?: list<string>
     *     }>,
     *     blockedPaymentMethods?: list<string>,
     *     discordRoles?: list<string>,
     *     discordLinking?: 'store'|'required'|'optional',
     *     paymentFees?: array<string, mixed>,
     *     salesWindow?: 'all'|'1h'|'6h'|'12h'|'24h'|'7d'|'30d',
     *     metadata?: array<string, mixed>,
     *     seoTitle?: string,
     *     seoDescription?: string,
     *     expectedUpdatedAt?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     storeId: string,
     *     name: string,
     *     slug: string,
     *     description: string,
     *     seoTitle: string,
     *     seoDescription: string,
     *     image: string,
     *     imageUrl: mixed,
     *     visibility: string,
     *     planPaused: bool,
     *     sort: int|float,
     *     isBestSeller: bool,
     *     badges: list<array{
     *         label: string,
     *         color: string,
     *         kind: string
     *     }>,
     *     features: list<array{
     *         type: string,
     *         name: string
     *     }>,
     *     deliveryInstructions: string,
     *     blockedPaymentMethods: array<mixed>,
     *     paymentFees: array<mixed>,
     *     discordRoles: array<mixed>,
     *     discordLinking: string,
     *     showViewers: bool,
     *     showSales: bool,
     *     salesWindow: string,
     *     saleNotifications: bool,
     *     metadata: string,
     *     dateCreated: string,
     *     updatedAt: string,
     *     categoryIds: list<string>,
     *     unitsSold: int|float,
     *     revenue: int|float,
     *     lowPrice: int|float,
     *     highPrice: int|float,
     *     totalStock: int|float,
     *     untrackedVariants: int|float,
     *     imageCount: int|float,
     *     images: array<mixed>,
     *     variants: list<array{
     *         id: string,
     *         label: string,
     *         price: int|float,
     *         duration: string,
     *         durationDays: int|float,
     *         stockMode: int|float,
     *         minQuantity: int|float,
     *         maxQuantity: int|float,
     *         stock: int|float,
     *         keyCount: int|float,
     *         fileCount: int|float,
     *         deliveryMethods: list<string>,
     *         deliveryType: string,
     *         deliveryInstructions: string,
     *         dynamicUrl: string,
     *         customFieldsOn: bool,
     *         customFields: array<mixed>,
     *         sort: int|float,
     *         blockedPaymentMethods: array<mixed>,
     *         discordRoles: array<mixed>,
     *         discordLinking: string
     *     }>,
     *     runningSubscriptions: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/update-a-product
     */
    public function update(string $productId, array $params, array $options = []): mixed
    {
        return $this->caller->call('products.update', [$productId], $params, $options);
    }

    /**
     * **Delete a product**
     *
     * Removes the product with its variants, pictures and unsold stock, which needs the `stock.write` permission as well where it holds unsold keys or files. Buyers keep what they paid for: the keys delivered to them stay with their orders, and the files they bought stay on their orders to download.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * @param string $productId The product.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/delete-a-product
     */
    public function delete(string $productId, array $options = []): mixed
    {
        return $this->caller->call('products.delete', [$productId], [], $options);
    }

    /**
     * **Set a product's visibility**
     *
     * Changes who can see and buy the product, without sending the rest of it.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `visibility` (required): The new visibility.
     *
     * @param string $productId The product.
     * @param array{
     *     visibility: 'public'|'unlisted'|'private'|'on_hold'
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     visibility: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/set-a-products-visibility
     */
    public function setVisibility(string $productId, array $params, array $options = []): mixed
    {
        return $this->caller->call('products.setVisibility', [$productId], $params, $options);
    }

    /**
     * **Sort products**
     *
     * Sets the order products are listed in, on the storefront and everywhere else.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `productIds` (required): The products' IDs in their new order.
     *
     * @param array{
     *     productIds: list<string>
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     reordered: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/sort-products
     */
    public function sort(array $params, array $options = []): mixed
    {
        return $this->caller->call('products.sort', [], $params, $options);
    }

    /**
     * **Change many products**
     *
     * One change made to many products. Only what is sent changes.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `productIds` (required): The products, by ID. Up to 250.
     * - `visibility`: A visibility for all of them.
     * - `isBestSeller`: Whether all of them are marked as best sellers.
     * - `paymentMethods`: A payment method's name, and `block` or `allow`. `block` adds the method to each product's blocked list. `allow` takes it off the product and off every variant of it.
     * - `deliveryInstructions`: Instructions for every variant of all of them, up to 20,000 characters, in place of what each has. Empty takes them off. A variant's own instructions are not touched. Needs `stock.read` as well.
     * - `discordRoles`: A Discord role as `server ID:role ID`, and `give` or `stop`. `give` adds it to what every variant of each product gives. `stop` takes it off the product and off every variant of it.
     * - `discordLinking`: Whether buyers of all of them must link their Discord at checkout, for the whole product.
     *
     * @param array{
     *     productIds: list<string>,
     *     visibility?: 'public'|'unlisted'|'private'|'on_hold',
     *     isBestSeller?: bool,
     *     paymentMethods?: array<string, mixed>,
     *     deliveryInstructions?: string,
     *     discordRoles?: array<string, mixed>,
     *     discordLinking?: 'store'|'required'|'optional'
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     updated: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/change-many-products
     */
    public function bulkUpdate(array $params, array $options = []): mixed
    {
        return $this->caller->call('products.bulkUpdate', [], $params, $options);
    }

    /**
     * **Delete many products**
     *
     * Deletes each product as deleting one does, and none of them without the `stock.write` permission where any holds unsold keys or files. `kept` in the answer is always empty: nothing is kept since November 24, 2026.
     *
     * Needs the `products.write` permission (Change Products).
     *
     * Fields:
     *
     * - `productIds` (required): The products, by ID. Up to 250.
     *
     * @param array{
     *     productIds: list<string>
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/products/delete-many-products
     */
    public function bulkDelete(array $params, array $options = []): mixed
    {
        return $this->caller->call('products.bulkDelete', [], $params, $options);
    }
}
