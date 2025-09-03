<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmail;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    // send email
    public function sendEmail(Request $request)
    {
        $data = [
            'email' => 'sohidulislam353@gmail.com',
            'subject' => 'Test Email',
            'name' => 'Sohidul Islam',
            'message' => 'This is a test email sent using RabbitMQ.',
        ];

        // Send the email using the RabbitMQ queue
        SendWelcomeEmail::dispatch($data)->onQueue(env('RABBITMQ_QUEUE_EMAIL'));
        // ->onQueue(env('RABBITMQ_QUEUE_ORDER')); eta na dile default t a kaj korbe
        return response()->json(['message' => 'Email sent successfully!']);
    }
}
