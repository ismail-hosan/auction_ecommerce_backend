<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Payment;
use App\Models\ProductBid;
use App\Models\Order;

class NotifyProductUser extends Notification implements ShouldQueue
{
    use Queueable;

    protected $payment;
    protected $productType;
    protected $product;
    /**
     * Create a new notification instance.
     */
    public function __construct($payment, $productType, $product)
    {
        $this->payment = $payment;
        $this->productType = $productType;
        $this->product = $product;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the array representation of the notification.
     */
public function toMail($notifiable)
{
    return (new MailMessage)
        ->subject('Payment Confirmation')
        ->line($this->toDatabase($notifiable)->data['message'])
        ->action('View Product', $this->toDatabase($notifiable)->data['action_url']);
}

    /**
     * Get the array representation of the notification for the database.
     *
     * @return array<string, mixed>
     */
    /**
     * Get the database representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\DatabaseMessage
     */
    public function toDatabase($notifiable)
    {
        $message = $this->productType === 'auction'
            ? "Your payment of {$this->payment->amount} USD for the auction product '{$this->product->name}' has been successfully processed."
            : "Your payment of {$this->payment->amount} USD for the sale product '{$this->product->name}' has been successfully processed.";

        return new DatabaseMessage([
            'message' => $message,
            'payment_id' => $this->payment->id,
            'product_id' => $this->product->id,
            'product_type' => $this->productType,
            'action_url' => route('products.show', $this->product->id),
        ]);
    }

    /**
     * Get the array representation of the notification (optional, for email or other channels).
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'message' => $this->toDatabase($notifiable)->data['message'],
            'payment_id' => $this->payment->id,
            'product_id' => $this->product->id,
            'product_type' => $this->productType,
            'action_url' => route('products.show', $this->product->id),
        ];
    }
}
