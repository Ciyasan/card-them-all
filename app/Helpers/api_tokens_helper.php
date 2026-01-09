<?php

if (!function_exists('generate_api_token')) {
  function generate_api_token()
  {
    return bin2hex(random_bytes(32));
  }
}

if (!function_exists('validate_api_token')) {
  function validate_api_token($token)
  {
    $tokenData = model('ApiTokensModel')->where('token', $token)->first();
    if ($tokenData) {
      return true;
    }
    return false;
  }
}
