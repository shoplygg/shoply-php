<?php

// Written by scripts/generate.php from the API reference. Do not edit by hand.

declare(strict_types=1);

namespace Shoply\Generated\Resources;

use Shoply\Generated\Caller;

final class Orders
{

    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * **List orders**
     *
     * The store's orders, a page at a time, newest first unless sorted otherwise. `meta.statusCounts` says how many orders are in each status, and `meta.stats` what the orders matched come to.
     *
     * Needs the `orders.read` permission (Read Orders).
     *
     * Fields:
     *
     * - `page`: Which page of the list. The first is 1. Left out, it is 1.
     * - `perPage`: How many a page holds, up to 100. Left out, it is 20.
     * - `status`: Only orders in this status.
     * - `gateway`: Only orders paid with this payment method, by its name in the payment methods list.
     * - `search`: An order's ID, an imported order's ID on the platform it came from, or part of a buyer's email.
     * - `sort`: What the list is ordered by. Left out, it is "created_at".
     * - `direction`: Which way it is ordered. Left out, it is "desc".
     * - `range`: Only orders placed in this period.
     * - `from`: Only orders placed on or after this day, as `YYYY-MM-DD`. With `to`, in place of `range`.
     * - `to`: Only orders placed on or before this day, as `YYYY-MM-DD`.
     * - `tz`: The time zone the days of `range`, `from` and `to` are in, as an IANA name. Left out, UTC.
     *
     * @param array{
     *     page?: int,
     *     perPage?: int,
     *     status?: 'pending'|'completed'|'refunded'|'cancelled'|'chargeback'|'imported',
     *     gateway?: string,
     *     search?: string,
     *     sort?: 'created_at'|'amount'|'email'|'status',
     *     direction?: 'asc'|'desc',
     *     range?: 'today'|'yesterday'|'7d'|'30d'|'this_week'|'last_week'|'this_month'|'last_month'|'this_year',
     *     from?: string,
     *     to?: string,
     *     tz?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return \Shoply\Page<array{
     *     id: string,
     *     dateCreated: string,
     *     email: string,
     *     customerId: string,
     *     productId: string,
     *     productName: string,
     *     variantId: string,
     *     variantName: string,
     *     itemCount: int|float,
     *     subtotal: int|float,
     *     discount: int|float,
     *     fee: int|float,
     *     balanceUsed: int|float,
     *     tax: mixed,
     *     amount: int|float,
     *     currencyCode: string,
     *     charged: mixed,
     *     status: string,
     *     gateway: string,
     *     couponCode: mixed,
     *     returning: bool,
     *     country: mixed,
     *     billing: array{
     *         name: string,
     *         line1: string,
     *         line2: string,
     *         city: string,
     *         state: string,
     *         postalCode: string,
     *         country: string
     *     },
     *     ip: mixed,
     *     userAgent: mixed,
     *     source: string,
     *     subscriptionId: mixed,
     *     transactionId: mixed,
     *     paidAt: mixed,
     *     note: string,
     *     customFields: array<mixed>,
     *     imported: mixed,
     *     emailState: string,
     *     emailError: string,
     *     emailAttempts: int|float,
     *     emailSentAt: mixed,
     *     notifyState: string,
     *     notifyError: string,
     *     notifyAttempts: int|float,
     *     notifySentAt: mixed,
     *     summary: string,
     *     items: list<array{
     *         id: string,
     *         productId: string,
     *         productName: string,
     *         variantId: string,
     *         variantName: string,
     *         amount: int|float,
     *         unitPrice: int|float,
     *         quantity: int|float,
     *         lineTotal: int|float,
     *         upsellId: mixed,
     *         addonOf: mixed,
     *         replacementGroup: mixed,
     *         replacedIn: mixed,
     *         deliveredKeys: array<mixed>,
     *         redeliveryCount: int|float,
     *         lastRedeliveredAt: mixed,
     *         deliveryInstructions: string,
     *         dynamicState: string,
     *         dynamicMessage: string,
     *         dynamicItems: array<mixed>,
     *         previousDynamicItems: array<mixed>,
     *         dynamicDeliveredAt: mixed,
     *         dynamicError: string,
     *         dynamicAttempts: int|float
     *     }>,
     *     invoice: mixed
     * }>
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/list-orders
     */
    public function list(array $params = [], array $options = []): \Shoply\Page
    {
        return $this->caller->call('orders.list', [], $params, $options);
    }

    /**
     * **Export orders**
     *
     * The orders the same filters would list, as a CSV file: a row an order with every field its page shows (when it was paid, the fee, tax, balance and affiliate in it, the currency it was charged in, the billing address), or a row a product line with `rows=lines`. The first thirteen columns are always Order ID, Created, Email, Status, Payment, Currency, Subtotal, Discount, Total, Coupon, Country, Items and Products, in that order. No delivered key is in it. Every order the filters match is in the file, however many: it is sent as it is read, with no length given. Add `check=1` for `{ rows }`, how many it would have, which is not counted. A store exports at most 30 files every 10 minutes, orders, customers, fraud events, blacklist rules and allowlist entries together, whoever asks: after that the answer is 429.
     *
     * Needs the `orders.read` permission (Read Orders). A key somebody on the store's team made, or an app they connected, also needs their team to have "Export Orders", as the dashboard asks of them: without it, it is refused (`team_permission`). It is one of the heavier reads, and is counted against a smaller budget of its own: 60 a minute for each key.
     *
     * Fields:
     *
     * - `status`: Only orders in this status.
     * - `gateway`: Only orders paid with this payment method, by its name in the payment methods list.
     * - `search`: An order's ID, an imported order's ID on the platform it came from, or part of a buyer's email.
     * - `sort`: What the list is ordered by. Left out, it is "created_at".
     * - `direction`: Which way it is ordered. Left out, it is "desc".
     * - `range`: Only orders placed in this period.
     * - `from`: Only orders placed on or after this day, as `YYYY-MM-DD`. With `to`, in place of `range`.
     * - `to`: Only orders placed on or before this day, as `YYYY-MM-DD`.
     * - `tz`: The time zone the days of `range`, `from` and `to` are in, as an IANA name. Left out, UTC.
     * - `rows`: What a row is: an order, or one product line of one. Left out, it is "orders".
     * - `check`: `1` for how many rows the file would have, as `{ rows }`, in place of the file. Not counted against the store's exports, and refused with 429 where none are left.
     *
     * @param array{
     *     status?: 'pending'|'completed'|'refunded'|'cancelled'|'chargeback'|'imported',
     *     gateway?: string,
     *     search?: string,
     *     sort?: 'created_at'|'amount'|'email'|'status',
     *     direction?: 'asc'|'desc',
     *     range?: 'today'|'yesterday'|'7d'|'30d'|'this_week'|'last_week'|'this_month'|'last_month'|'this_year',
     *     from?: string,
     *     to?: string,
     *     tz?: string,
     *     rows?: 'orders'|'lines',
     *     check?: '1'
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return \Shoply\File
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/export-orders
     */
    public function export(array $params = [], array $options = []): \Shoply\File
    {
        return $this->caller->call('orders.export', [], $params, $options);
    }

    /**
     * **Get an order**
     *
     * One order with everything its page shows: its lines and what each delivered, its payments, the buyer, its timeline, where it came from, `refund`, which says which ways it can be refunded, and `requests`: what Shoply sent your servers about it, each try of each webhook about the order and each line's dynamic delivery, newest first, with the first 300 characters of what came back. `customPayment` is for an order paid with one of your custom payment methods, and null for any other: the method's name, `status` (`open`, `review` while it waits for you to approve or reject it, `paid` or `rejected`), the amount, and `proof`, what the buyer sent when they said they paid (the reference, whether a proof of payment was sent, and when). `documents` is the numbers of its invoice and its credit note, `invoice` and `creditNote`, each null until it is issued: the invoice as the order is paid, the credit note when it is refunded or charged back. `orders.pdf` hands over either. `refund.unverifiedRoles` lists the Discord roles a refund would take back that may have been the buyer's before they bought, as there's no record: each has the `server`, the `buyer` there, and the `roles` by name. It's empty for none. `held` says why an unpaid order is held for its payment, and is null for any other order. Such an order is not cancelled when its time runs out. `reason` is `unconfirmed` (the payment provider could not say whether it was paid, since `since`) or `pending` (the provider says the payment is on its way), `lines` is the same as sentences, `providers` is who to look for the payment with, `renewal`, for a subscription's renewal, is what cancelling it does: `again`, another is made, or `ends`, the subscription ends, `balance` is how much of the buyer's store balance it holds, which cancelling it releases, and `again`, for a renewal whose charge got no answer and can be sent again, is the `provider`, the `reference` to look for there, and `until` when, or null. It is cancelled, and its charge sent again, in the dashboard, by somebody who has looked, and not with a key. An order brought across by Platform Migration is found by its ID on the platform it came from as well, and answers with its own `id`; what it delivered there is in its items' `deliveredKeys`, a line of it each, where that platform says.
     *
     * Needs the `orders.read` permission (Read Orders).
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID. An imported order's ID on the platform it came from finds it too.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     dateCreated: string,
     *     email: string,
     *     customerId: string,
     *     productId: string,
     *     productName: string,
     *     variantId: string,
     *     variantName: string,
     *     itemCount: int|float,
     *     subtotal: int|float,
     *     discount: int|float,
     *     fee: int|float,
     *     balanceUsed: int|float,
     *     tax: mixed,
     *     amount: int|float,
     *     currencyCode: string,
     *     charged: mixed,
     *     status: string,
     *     gateway: string,
     *     couponCode: mixed,
     *     returning: bool,
     *     country: mixed,
     *     billing: array{
     *         name: string,
     *         line1: string,
     *         line2: string,
     *         city: string,
     *         state: string,
     *         postalCode: string,
     *         country: string
     *     },
     *     ip: mixed,
     *     userAgent: mixed,
     *     source: string,
     *     subscriptionId: mixed,
     *     transactionId: string,
     *     paidAt: string,
     *     note: string,
     *     customFields: array<mixed>,
     *     imported: mixed,
     *     emailState: string,
     *     emailError: string,
     *     emailAttempts: int|float,
     *     emailSentAt: string,
     *     notifyState: string,
     *     notifyError: string,
     *     notifyAttempts: int|float,
     *     notifySentAt: mixed,
     *     summary: string,
     *     items: list<array{
     *         id: string,
     *         productId: string,
     *         productName: string,
     *         variantId: string,
     *         variantName: string,
     *         amount: int|float,
     *         unitPrice: int|float,
     *         quantity: int|float,
     *         lineTotal: int|float,
     *         upsellId: mixed,
     *         addonOf: mixed,
     *         replacementGroup: mixed,
     *         replacedIn: mixed,
     *         deliveredKeys: list<string>,
     *         redeliveryCount: int|float,
     *         lastRedeliveredAt: mixed,
     *         deliveryInstructions: string,
     *         dynamicState: string,
     *         dynamicMessage: string,
     *         dynamicItems: array<mixed>,
     *         previousDynamicItems: array<mixed>,
     *         dynamicDeliveredAt: mixed,
     *         dynamicError: string,
     *         dynamicAttempts: int|float,
     *         redeliverable: bool,
     *         stockAvailable: int|float,
     *         previousKeys: array<mixed>
     *     }>,
     *     refund: array{
     *         amount: int|float,
     *         currency: string,
     *         fromBalance: int|float,
     *         paid: int|float,
     *         source: array{
     *             available: bool,
     *             why: string,
     *             provider: string,
     *             name: string
     *         },
     *         balance: array{
     *             available: bool,
     *             why: string
     *         },
     *         record: array{
     *             available: bool,
     *             why: string
     *         },
     *         subscription: mixed,
     *         unverifiedRoles: array<mixed>,
     *         undelivered: bool,
     *         untaken: int|float
     *     },
     *     credited: mixed,
     *     checkoutUrl: string,
     *     productSlug: string,
     *     imageUrl: mixed,
     *     customer: array{
     *         id: string,
     *         emailAddress: string,
     *         dateCreated: string
     *     },
     *     visit: mixed,
     *     affiliate: mixed,
     *     timeline: list<array{
     *         id: string,
     *         kind: string,
     *         detail: string,
     *         actor: string,
     *         by: array{
     *             name: string,
     *             kind: string
     *         },
     *         at: string
     *     }>,
     *     testPayment: bool,
     *     payments: array<mixed>,
     *     held: mixed,
     *     invoice: mixed,
     *     documents: array{
     *         invoice: string,
     *         creditNote: mixed
     *     },
     *     disputes: array<mixed>,
     *     discord: mixed,
     *     review: mixed,
     *     requests: array<mixed>,
     *     customPayment: mixed,
     *     customerTotals: array{
     *         totalOrders: int|float,
     *         totalSpend: int|float,
     *         otherSpend: array<mixed>,
     *         paidOrders: int|float
     *     },
     *     customerOrders: list<array{
     *         id: string,
     *         productName: string,
     *         variantName: string,
     *         itemCount: int|float,
     *         amount: int|float,
     *         status: string,
     *         dateCreated: string
     *     }>
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/get-an-order
     */
    public function show(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.show', [$orderId], [], $options);
    }

    /**
     * **Get an order's network**
     *
     * What is known about the connection the order was placed from: its provider, and whether it looks like a VPN, a proxy or a data centre. Asked of a lookup service when it is called, so it is a route of its own.
     *
     * Needs the `orders.read` permission (Read Orders). It is one of the heavier reads, and is counted against a smaller budget of its own: 60 a minute for each key.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/get-an-orders-network
     */
    public function network(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.network', [$orderId], [], $options);
    }

    /**
     * **Get an order's PDF**
     *
     * The order's invoice as a PDF file. Every order has one, paid or not: a paid one's is the invoice issued as it was paid, with its number in the store's series. With `doc=credit-note`, its credit note in place of it, which an order refunded or charged back has: `not_found` for one that has none. `documents` on the order says which it has.
     *
     * Needs the `orders.read` permission (Read Orders). It is one of the heavier reads, and is counted against a smaller budget of its own: 60 a minute for each key.
     *
     * Fields:
     *
     * - `doc`: `credit-note` for the order's credit note in place of its invoice.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     doc?: 'credit-note'
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return \Shoply\File
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/get-an-orders-pdf
     */
    public function pdf(string $orderId, array $params = [], array $options = []): \Shoply\File
    {
        return $this->caller->call('orders.pdf', [$orderId], $params, $options);
    }

    /**
     * **Mark an order as paid**
     *
     * Completes a pending or cancelled order as a payment would: it is delivered, its receipt is sent and it counts as revenue. For money that reached you some other way.
     *
     * A checkout its buyer never pressed Pay on is submitted first, as Pay submits it: priced as the catalogue stands, its coupon used, its buyer made a customer. One with no email is refused, as it has nobody to deliver to.
     *
     * Refused if any line cannot be delivered in full, so an order is never half delivered, and for an order that was refunded or charged back.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * Fields:
     *
     * - `transactionId`: Your own reference for the payment, up to 100 characters. Shown on the order.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     transactionId?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     status: string,
     *     dynamic: array<mixed>
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/mark-an-order-as-paid
     */
    public function markPaid(string $orderId, array $params = [], array $options = []): mixed
    {
        return $this->caller->call('orders.markPaid', [$orderId], $params, $options);
    }

    /**
     * **Refund an order**
     *
     * Refunds a completed order, all of it, and an order paid and never delivered, to the buyer's balance only. Which `destination` an order can take is in `refund` on the order: a payment method that cannot send money back (crypto, always) can only be refunded as store credit or recorded.
     *
     * An order paid and never delivered is one with `refund.undelivered` on the order. All that arrived for it is credited, and another `amount` is refused; the part of the buyer's balance it was to take was never taken (`refund.untaken`), so none of that goes back. The order is then cancelled, not refunded, and `status` in the answer says so.
     *
     * Send an `Idempotency-Key` with this request. The order is marked refunded only once the payment provider has said the money is on its way, or the buyer has been credited.
     *
     * A refund that adds to the buyer's balance needs the `customers.balance` permission as well: one to `balance`, and any refund of an order their balance paid part of (`refund.fromBalance`), since that part always goes back to it. Without it the answer is 403 `missing_scope`, and nothing is refunded.
     *
     * A refund does not end a subscription the order started or renews: it carries on and renews as before, unless `cancelSubscription` says to cancel it too. Which subscription that is, while it is running, is `refund.subscription` on the order.
     *
     * Needs the `orders.refund` permission (Refund Orders).
     *
     * Fields:
     *
     * - `destination` (required): `source`: back through the payment provider, to what paid. `balance`: credit on the buyer's balance at the store. `record`: only marked as refunded, because you returned the money yourself.
     * - `reason` (required): Why.
     * - `amount`: For `balance` only: how much to credit, from 0.01 up to what was paid, with at most 2 decimals. Left out, all of it.
     * - `cancelSubscription`: Also cancel the running subscription this order started or renews, now, once the refund has gone through. Needs the `subscriptions.write` permission as well, asked before anything is refunded. `subscriptionCancelled` in the answer says whether one was. Left out, it is false.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     destination: 'source'|'balance'|'record',
     *     reason: 'requested'|'duplicate'|'fraudulent'|'other',
     *     amount?: int|float,
     *     cancelSubscription?: bool
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     status: string,
     *     destination: string,
     *     subscriptionCancelled: bool
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/refund-an-order
     */
    public function refund(string $orderId, array $params, array $options = []): mixed
    {
        return $this->caller->call('orders.refund', [$orderId], $params, $options);
    }

    /**
     * **Deliver an order again**
     *
     * Gives the buyer fresh license keys for the order's lines and emails them. The keys those lines held before are revoked, not returned to stock, so this costs stock: it is for a key that did not work.
     *
     * With `replace`, it sends other products in place of the lines named in `itemIds`: each is added to the order as a line of its own at no charge, delivered as that product delivers (keys, files, instructions or your delivery endpoint), and emailed. The order's total stays as it is, and the lines sent are not counted as sold. The lines replaced keep their keys working unless `keysOff` turns them off. Up to 20 products, and up to 100 of each. Refused with `redelivery_failed` (422) and a `shortfall` if any of them cannot be sent in full: then nothing is sent. In the order, a line sent has `replacementGroup`, and a line replaced has `replacedIn`.
     *
     * It goes to the order's own email address. Sending an order to another address is done in the dashboard.
     *
     * One order is delivered again at most ten times an hour, whoever asks, a replacement included: after that the answer is 429.
     *
     * Refused with `access_held` (409) while the buyer's access to the order is taken back: a dispute on it took its keys and files back, or the subscription it belongs to is paused or has ended.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * Fields:
     *
     * - `itemIds`: The order's lines to act on, by their IDs. Left out, every line it applies to.
     * - `replace`: Other products to send in place of the lines in `itemIds`, which are then required. Up to 20.
     * - `keysOff`: With `replace`: whether the replaced lines' keys are turned off. They are revoked, as a delivery again revokes them. Left out, it is true.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     itemIds?: list<int>,
     *     replace?: list<array{
     *         variantId: string,
     *         quantity: int
     *     }>,
     *     keysOff?: bool
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     items: list<array{
     *         id: int|float,
     *         productName: string,
     *         variantName: string,
     *         keys: list<string>
     *     }>,
     *     email: array{
     *         state: string,
     *         reason: string
     *     },
     *     dynamic: array<mixed>
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/deliver-an-order-again
     */
    public function redeliver(string $orderId, array $params = [], array $options = []): mixed
    {
        return $this->caller->call('orders.redeliver', [$orderId], $params, $options);
    }

    /**
     * **Retry a dynamic delivery**
     *
     * Asks your delivery endpoint again for the lines whose dynamic delivery failed. Nothing is revoked: those lines never delivered anything. A store may ask for 150 of these in ten minutes. Refused with `access_held` (409) while the buyer's access to the order is taken back, as Deliver an order again is; its lines are delivered once the access is given back.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * Fields:
     *
     * - `itemIds`: The order's lines to act on, by their IDs. Left out, every line it applies to.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     itemIds?: list<int>
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/retry-a-dynamic-delivery
     */
    public function retryDelivery(string $orderId, array $params = [], array $options = []): mixed
    {
        return $this->caller->call('orders.retryDelivery', [$orderId], $params, $options);
    }

    /**
     * **Send an order's email again**
     *
     * Sends the order's delivery email again, with what it delivered, to the order's own email address. One customer's order emails are sent again at most five times an hour at your store, across all their orders and whoever asks: after that the answer is 429. Refused with `access_held` (409) while the buyer's access to the order is taken back, as Deliver an order again is.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders). It sends an email, and is counted against a budget of its own: 60 in ten minutes for each key.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/send-an-orders-email-again
     */
    public function resendEmail(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.resendEmail', [$orderId], [], $options);
    }

    /**
     * **Approve a payment to check**
     *
     * Approves the payment a buyer says they made with one of the store's custom payment methods, and completes the order as a payment would: its keys are delivered and its receipt sent. Only for an order whose payment waits for review (an `order.payment_submitted` webhook says so). Shoply never sees that money: approve once you have seen it arrive. Answers the order's ID, its `status`, and `dynamic`, what each dynamic delivery answered. One that cannot deliver (short of stock) is refused with why, and still waits.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     status: string,
     *     dynamic: array<mixed>
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/approve-a-payment-to-check
     */
    public function approvePayment(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.approvePayment', [$orderId], [], $options);
    }

    /**
     * **Reject a payment to check**
     *
     * Rejects the payment a buyer says they made with a custom method, and cancels the order. Its coupon's use is handed back, and the buyer is not emailed. An order that is already paid, such as one marked paid while its payment waited, is refused with `422` `payment_not_rejected`.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     status: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/reject-a-payment-to-check
     */
    public function rejectPayment(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.rejectPayment', [$orderId], [], $options);
    }

    /**
     * **Get an order's proof of payment**
     *
     * The picture a buyer sent with a payment made with a custom method, as the file itself: a PNG, JPEG or WebP. Under the permission that approves the payment, since it is what the payment is checked by. 404 where the order has none.
     *
     * Needs the `orders.fulfil` permission (Deliver Orders).
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return mixed
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/get-an-orders-proof-of-payment
     */
    public function proof(string $orderId, array $options = []): mixed
    {
        return $this->caller->call('orders.proof', [$orderId], [], $options);
    }

    /**
     * **Write an order's note**
     *
     * Sets the store's own note on the order. The buyer never sees it.
     *
     * Needs the `orders.write` permission (Change Orders). A key somebody on the store's team made, or an app they connected, also needs their team to have "Deliver Orders", as the dashboard asks of them: without it, it is refused (`team_permission`).
     *
     * Fields:
     *
     * - `note` (required): The note. Empty clears it.
     * - `expectedNote`: The note as you last read it. Sent, the change is refused with `stale_write` if somebody has changed it since.
     *
     * @param string $orderId The order. The ID in a checkout's address is the order's ID.
     * @param array{
     *     note: string,
     *     expectedNote?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/orders/write-an-orders-note
     */
    public function setNote(string $orderId, array $params, array $options = []): mixed
    {
        return $this->caller->call('orders.setNote', [$orderId], $params, $options);
    }
}
