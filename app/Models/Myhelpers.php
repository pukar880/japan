<?php
if (!isset($_SESSION)) {
    session_start();
}

if(!function_exists( 'motivational_quote')) {
    function motivational_quote()
    {
        return 'you are awesome';
    }
}

if(!function_exists( 'my_base_url')) {
    function my_base_url()
    {
        if (isset($_SERVER['HTTPS'])) {
            $protocol = ($_SERVER['HTTPS'] && $_SERVER['HTTPS'] != "off") ? "https" : "http";
        } else {
            $protocol = 'http';
        }
        return $protocol . "://" . $_SERVER['HTTP_HOST'] . '/multivendor';
    }
}

if(!function_exists( 'current_currency')) {
    function current_currency()
    {
//        dd(\Session::put('currency'));
        $default_currency = \App\Libraries\Globallibrary::defaultCurrency();
        if(!\Session::put('currency')){
            \Session::put('currency', $default_currency);
        }else{
            \Session::put('currency', Input::get('currency'));
        }
        return Input::get('currency');
    }
}


?>


