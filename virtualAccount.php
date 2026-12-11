<?php

namespace Pbo\Marketplace;
require_once('./payment.php');
use Pbo\Marketplace\payment;

class virtualAccount extends payment {
    public function pay() {
        return "pembayaran via va";
    }
}
?>