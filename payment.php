<?php

namespace Pbo\Marketplace;
interface paymentInterface{

    public function pay (); 

    
}

class Payment implements paymentInterface {
    public function pay(){
        return "metode pembayaran";
    }
}