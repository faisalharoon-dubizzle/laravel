<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contracts\PaymentGatewayInterface;

class UserController extends Controller
{
   protected $paymentGateway;

   public function __construct(PaymentGatewayInterface $paymentGateway)
   {
    $this->paymentGateway = $paymentGateway;
   }

   public function checkout()
    {
        return $this->paymentGateway->charge(1500.00);
    }
}
