<?php

// Written by scripts/generate.php from the API reference. Do not edit by hand.

declare(strict_types=1);

namespace Shoply\Generated;

/** The routes, as resources and methods: what `Shoply\Customer` is made of. */
abstract class CustomerBase implements Caller
{
    public readonly Resources\CustomerOrders $orders;
    public readonly Resources\CustomerAffiliate $affiliate;
    public readonly Resources\CustomerSubscriptions $subscriptions;
    public readonly Resources\CustomerTickets $tickets;

    public function __construct()
    {
        $this->orders = new Resources\CustomerOrders($this);
        $this->affiliate = new Resources\CustomerAffiliate($this);
        $this->subscriptions = new Resources\CustomerSubscriptions($this);
        $this->tickets = new Resources\CustomerTickets($this);
    }

    /**
     * **Send a sign-in code**
     *
     * Emails a six-digit code to the address a buyer typed, for them to type back with Sign in with the code. The code works for 10 minutes. Asked for with a `device`, it ends after five wrong tries. Asked for without one, it takes five wrong tries from one address, and ends after 50 in all.
     *
     * The answer is the same for any address, and a code is only mailed to an address that has orders at the store, so this cannot be used to find out who has bought there.
     *
     * Send `device`, an id your page or app makes once for the buyer's browser or device and keeps, and send the same with Sign in with the code: a code asked for with one is taken only with it, and nobody else asking for codes under the buyer's address ends it or uses up its tries.
     *
     * Each `device` is sent a code a minute at most, five an hour and ten a day, and so are all the asks that send none, together. One address is sent 15 an hour and 30 a day, whoever asks. Past either, the answer is `code_cooldown` with `resendIn`, the seconds to wait. A store sends 60 codes an hour at most, and past that the answer is `store_busy`. Other stores' codes never count against it.
     *
     * Call it from the buyer's own device. It is counted for the address that asks, 10 an hour, so a server asking for every buyer would run out at once.
     *
     * It is counted for the address that asks: 10 an hour.
     *
     * Fields:
     *
     * - `email` (required): The address the buyer bought with.
     * - `device`: An id your page or app keeps for this browser or device. The code is then taken only with the same.
     *
     * @param array{
     *     email: string,
     *     device?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     email: string,
     *     resendIn: int|float,
     *     expiresIn: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customer-api/send-a-sign-in-code
     */
    public function login(array $params, array $options = []): mixed
    {
        return $this->call('customer.login', [], $params, $options);
    }

    /**
     * **Sign in with the code**
     *
     * Trades the emailed code for the buyer's token, which every other route of the Customer API takes as `Authorization: Bearer shoply_ct_...`. It reaches this buyer's own orders at this store and nothing else, and works for 30 days.
     *
     * Keep it where only your page or app can read it, never in an address. A buyer holds 20 tokens at a store at most: a 21st ends their oldest.
     *
     * A wrong code is `code_wrong`, and a code past its 10 minutes or its wrong tries is `code_expired`, as is one asked for with a `device` and sent without it or with another. Five wrong tries at a code from one address are refused after with `rate_limited` and `Retry-After`, and the code is left as it is. After 20 wrong codes in a day for one address, none is checked for it until the day is over (`code_paused`).
     *
     * It is counted for the address that asks: 30 in fifteen minutes.
     *
     * Fields:
     *
     * - `email` (required): The address the code was sent to.
     * - `code` (required): The six digits from the email.
     * - `device`: The `device` the code was asked for with, where it was.
     *
     * @param array{
     *     email: string,
     *     code: string,
     *     device?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     token: string,
     *     tokenType: string,
     *     expiresAt: string,
     *     email: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customer-api/sign-in-with-the-code
     */
    public function verify(array $params, array $options = []): mixed
    {
        return $this->call('customer.verify', [], $params, $options);
    }

    /**
     * **Get the signed-in buyer**
     *
     * Everything the customer panel's first page shows: the buyer's email, what they have spent, their store balance, their 200 newest orders, and the downloads, files and setup instructions their paid orders hand over.
     *
     * `balance` is null where they hold none. `amount` is all of it and `available` what they can spend now. `holds` is what is on hold of the rest: each order with part of it, how much, and `why`: `coming` (the payment is on its way), `unconfirmed` (nobody can say yet whether it was paid) or `part_paid` (only part of the payment has arrived). It is used when the payment arrives, and released when the payment fails or the order is cancelled.
     *
     * `downloads.files` and `downloads.instructions` are every paid order's together. `downloads.orders` is the same an order at a time, newest first, as the customer panel shows it: each with what it bought, its own files and its own instructions. The store's `buttons` and `general` notes go with every order but one whose goods are held, which is there with nothing in it: `accessEnded`, `accessPaused` (the day the pause ends) or `accessHeld` says which, as Get an order's do.
     *
     * `affiliate` is null unless the store has an affiliate programme the buyer is in or may join, and `subscriptions` says whether they have ever had one. Keys are not listed here: Get an order has them.
     *
     * Needs the buyer's token: `Authorization: Bearer shoply_ct_...`, from Sign in with the code.
     *
     * It is counted for the buyer's token: 300 reads in ten minutes.
     *
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     email: string,
     *     customerSince: string,
     *     balance: array{
     *         amount: int|float,
     *         currencyCode: string,
     *         available: int|float,
     *         holds: list<array{
     *             orderId: string,
     *             amount: int|float,
     *             why: string
     *         }>
     *     },
     *     affiliate: array{
     *         member: bool,
     *         canJoin: bool
     *     },
     *     totals: array{
     *         spent: list<array{
     *             currencyCode: string,
     *             amount: int|float
     *         }>,
     *         orders: int|float,
     *         keys: int|float
     *     },
     *     orders: list<array{
     *         id: string,
     *         status: string,
     *         dateCreated: string,
     *         currencyCode: string,
     *         total: int|float,
     *         productName: string,
     *         variantName: string,
     *         quantity: int|float,
     *         moreItems: int|float,
     *         imageUrl: mixed
     *     }>,
     *     subscriptions: bool,
     *     support: bool,
     *     downloads: array{
     *         buttons: array<mixed>,
     *         guideUrl: string,
     *         files: array<mixed>,
     *         instructions: list<array{
     *             productName: string,
     *             variantName: string,
     *             text: string,
     *             html: string
     *         }>,
     *         general: string,
     *         generalHtml: string,
     *         orders: list<array{
     *             id: string,
     *             dateCreated: string,
     *             products: list<string>,
     *             imageUrl: mixed,
     *             files: array<mixed>,
     *             instructions: list<array{
     *                 productName: mixed,
     *                 variantName: mixed,
     *                 text: mixed,
     *                 html: mixed
     *             }>,
     *             accessEnded: bool,
     *             accessPaused: mixed,
     *             accessHeld: bool
     *         }>
     *     },
     *     supportUrl: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customer-api/get-the-signed-in-buyer
     */
    public function show(array $options = []): mixed
    {
        return $this->call('customer.show', [], [], $options);
    }

    /**
     * **Sign out**
     *
     * Ends the token the request is made with. Their other tokens, and the customer panel, stay signed in.
     *
     * Needs the buyer's token: `Authorization: Bearer shoply_ct_...`, from Sign in with the code.
     *
     * It is counted for the buyer's token: 30 changes in ten minutes.
     *
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     signedOut: bool,
     *     sessions: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customer-api/sign-out
     */
    public function logout(array $options = []): mixed
    {
        return $this->call('customer.logout', [], [], $options);
    }

    /**
     * **Sign out everywhere**
     *
     * Ends every token the buyer holds at this store, this one too, and signs them out of its customer panel. `sessions` says how many ended.
     *
     * Needs the buyer's token: `Authorization: Bearer shoply_ct_...`, from Sign in with the code.
     *
     * It is counted for the buyer's token: 30 changes in ten minutes.
     *
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     signedOut: bool,
     *     sessions: int|float
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customer-api/sign-out-everywhere
     */
    public function logoutEverywhere(array $options = []): mixed
    {
        return $this->call('customer.logoutEverywhere', [], [], $options);
    }
}
