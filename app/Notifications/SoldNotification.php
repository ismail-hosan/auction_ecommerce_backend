<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class SoldNotification extends Notification
{
    use Queueable;

    protected $product;
    protected $buyer;

    public function __construct($product, $buyer)
    {
        $this->product = $product;
        Log::info($product);
        $this->buyer = $buyer;
        Log::info($buyer);
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Product Has Been Sold!')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Good news! Your product has been sold.')
            ->line('Product: ' . $this->product->title)
            ->line('Buyer: ' . $this->buyer->name . ' (' . $this->buyer->email . ')')
            ->line('Please prepare for delivery or contact the buyer.')
            ->line('Thank you for using our platform!');
    }

    public function toArray($notifiable)
    {
        return [
            'product_id' => $this->product->id,
            'buyer_id' => $this->buyer->id,
        ];
    }
}
