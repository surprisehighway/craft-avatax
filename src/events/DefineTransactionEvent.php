<?php
namespace surprisehighway\avatax\events;

use Avalara\TransactionBuilder;
use craft\base\Event;
use craft\commerce\elements\Order;

/**
 * Triggered after the AvaTax transaction is built, before it is sent.
 * Handlers can add fields to $transaction, such as a purchase order number.
 */
class DefineTransactionEvent extends Event
{
    /**
     * @var Order The order the transaction is for.
     */
    public Order $order;

    /**
     * @var TransactionBuilder The transaction about to be sent.
     */
    public TransactionBuilder $transaction;
}
