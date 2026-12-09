<?php

// Written by scripts/generate.php from the API reference. Do not edit by hand.

declare(strict_types=1);

namespace Shoply\Generated\Resources;

use Shoply\Generated\Caller;

final class CustomerTags
{

    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * **List customer tags**
     *
     * The store's own tags as `data`, by name, each with `customers`, how many wear it, and `rule`: what puts it on by itself, `{ spent, orders, days }`, or null for one put on by hand. `meta.automatic` is Shoply's two: VIP's rule (`vipOn`, `vipSpent` in the store's currency today, counting the orders in it alone, `vipOrders` completed orders in any currency, `vipDays` the period, 0 for all time; either number 0 leaves that half out) and `disputedOn`, with `vipCustomers` and `disputedCustomers`, how many wear each today.
     *
     * Needs the `customers.read` permission (Read Customers).
     *
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return list<array{
     *     id: string,
     *     name: string,
     *     tone: string,
     *     automatic: bool,
     *     rule: array{
     *         spent: int|float,
     *         orders: int|float,
     *         days: int|float
     *     },
     *     customers: int|float,
     *     coupons: int|float,
     *     version: string
     * }>
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customers/list-customer-tags
     */
    public function list(array $options = []): mixed
    {
        return $this->caller->call('customerTags.list', [], [], $options);
    }

    /**
     * **Add a customer tag**
     *
     * A tag of the store's own, put on by hand, or by itself where it has a `rule`. A store has at most 50. Names are told apart without regard to case, and VIP and Disputed Before are Shoply's.
     *
     * Needs the `customers.tags` permission (Change Tags).
     *
     * Fields:
     *
     * - `name` (required): Its name, up to 32 characters.
     * - `tone`: Its colour. Left out, it is "neutral".
     * - `rule`: Put on by itself, by VIP's kind of rule: `spent`, at least this on paid orders in the store's currency today, or `orders`, at least this many paid orders, each 0 to leave it out, over `days` back (0, 365, 180, 90, 30, 0 for all time). Worked out from the orders whenever it is read, so a refund or the period moving on takes it off. Null for a tag put on by hand.
     *
     * @param array{
     *     name: string,
     *     tone?: 'neutral'|'primary'|'success'|'warning'|'danger',
     *     rule?: array<string, mixed>
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     name: string,
     *     tone: string,
     *     automatic: bool,
     *     rule: mixed,
     *     version: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customers/add-a-customer-tag
     */
    public function create(array $params, array $options = []): mixed
    {
        return $this->caller->call('customerTags.create', [], $params, $options);
    }

    /**
     * **Change VIP and Disputed Before**
     *
     * Shoply's two tags: whether each is put on, and who is a VIP. Both are worked out from a customer's orders whenever they are read, so a change reaches every customer at once. Answers as List customer tags does.
     *
     * Needs the `customers.tags` permission (Change Tags).
     *
     * Fields:
     *
     * - `vipOn`: Whether VIP is put on.
     * - `vipSpent`: A VIP has spent at least this on paid orders in the store's currency today, as `totalSpend` counts it: what a buyer paid in another is not counted. 0 leaves it out.
     * - `vipOrders`: Or paid for at least this many orders. 0 leaves it out.
     * - `vipDays`: Over this many days back, 0 for all time.
     * - `disputedOn`: Whether Disputed Before is put on: a dispute on any of their orders, won or lost.
     *
     * @param array{
     *     vipOn?: bool,
     *     vipSpent?: int|float,
     *     vipOrders?: int,
     *     vipDays?: 0|365|180|90|30,
     *     disputedOn?: bool
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return list<array{
     *     id: string,
     *     name: string,
     *     tone: string,
     *     automatic: bool,
     *     rule: mixed,
     *     customers: int|float,
     *     coupons: int|float,
     *     version: string
     * }>
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customers/change-vip-and-disputed-before
     */
    public function automatic(array $params = [], array $options = []): mixed
    {
        return $this->caller->call('customerTags.automatic', [], $params, $options);
    }

    /**
     * **Change a customer tag**
     *
     * Renames a tag, changes its colour or its `rule`, keeping what is not sent. Given a rule, it is taken off everybody who wore it by hand, with no `customer.untagged` for each, and worn by whoever meets the rule.
     *
     * Needs the `customers.tags` permission (Change Tags).
     *
     * Fields:
     *
     * - `name`: Its name, up to 32 characters.
     * - `tone`: Its colour.
     * - `rule`: Put on by itself, by VIP's kind of rule: `spent`, at least this on paid orders in the store's currency today, or `orders`, at least this many paid orders, each 0 to leave it out, over `days` back (0, 365, 180, 90, 30, 0 for all time). Worked out from the orders whenever it is read, so a refund or the period moving on takes it off. Null for a tag put on by hand.
     * - `expectedVersion`: The tag's `version` you last read. Sent, the change is refused with `stale_write` if the tag has changed since. Left out, it is saved whatever happened in between.
     *
     * @param string $tagId The tag.
     * @param array{
     *     name?: string,
     *     tone?: 'neutral'|'primary'|'success'|'warning'|'danger',
     *     rule?: array<string, mixed>,
     *     expectedVersion?: string
     * } $params
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return array{
     *     id: string,
     *     name: string,
     *     tone: string,
     *     automatic: bool,
     *     rule: mixed,
     *     version: string
     * }
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customers/change-a-customer-tag
     */
    public function update(string $tagId, array $params = [], array $options = []): mixed
    {
        return $this->caller->call('customerTags.update', [$tagId], $params, $options);
    }

    /**
     * **Delete a customer tag**
     *
     * Deletes a tag and takes it off everybody wearing it. No `customer.untagged` is sent for each. Win-Back narrowed to this tag writes to everybody subscribed again. Answers the tags left.
     *
     * Needs the `customers.tags` permission (Change Tags).
     *
     * @param string $tagId The tag.
     * @param array{idempotencyKey?: string, timeout?: int|float, maxRetries?: int, headers?: array<string, string>} $options
     * @return list<array{
     *     id: string,
     *     name: string,
     *     tone: string,
     *     automatic: bool,
     *     rule: array{
     *         spent: int|float,
     *         orders: int|float,
     *         days: int|float
     *     },
     *     customers: int|float,
     *     coupons: int|float,
     *     version: string
     * }>
     * @throws \Shoply\ShoplyException
     * @see https://docs.shoply.gg/api-reference/customers/delete-a-customer-tag
     */
    public function delete(string $tagId, array $options = []): mixed
    {
        return $this->caller->call('customerTags.delete', [$tagId], [], $options);
    }
}
