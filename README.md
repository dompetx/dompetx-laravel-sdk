# DompetX Laravel SDK

## Install

```bash
composer require dompetx/laravel-sdk
php artisan vendor:publish --tag=dompetx-config
```

## Environment

```env
DOMPETX_API_KEY=your_api_key
DOMPETX_BASE_URL=https://api.dompetx.com/v1
DOMPETX_TIMEOUT=30
```

## Usage

```php
use DompetX\Client;

Route::post('/checkout', function (Client $dompetx) {
    return $dompetx->createCheckout([
        'amount' => 50000,
        'currency' => 'IDR',
        'reference' => 'ORDER-' . now()->timestamp,
    ]);
});
```

Or use the facade:

```php
use DompetX\Laravel\Facades\DompetX;

$channels = DompetX::channels();
```

