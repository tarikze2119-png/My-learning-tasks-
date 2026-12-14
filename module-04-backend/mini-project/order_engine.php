<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Domain\Dish;
use App\Domain\Order;
use App\Domain\OrderLine;
use App\Domain\OrderStatus;
use App\Domain\PromoRule;
use App\Domain\Receipt;
use App\Domain\StandardRule;
use App\Exceptions\EmptyOrderException;
use App\Exceptions\OutsideZoneException;

echo "=======================================================\n";
echo "      ADDIS EATS ORDER ENGINE DEMONSTRATION (DAY 53)   \n";
echo "=======================================================\n\n";

$doroWat = new Dish('Doro Wat', 'Yod Abyssinia', 45000, false, 'Bole');
$shiro = new Dish('Shiro Tegabino', 'Kategna', 18000, true, 'Kazanchis');
$beyaynetu = new Dish('Beyaynetu', 'Yod Abyssinia', 24000, true, 'Bole');

// Order 1: Inside Zone (Bole)
echo "--- Order 1: Inside Delivery Zone (Bole) ---\n";
try {
    $lines = [
        new OrderLine($doroWat, 1),
        new OrderLine($beyaynetu, 1),
    ];

    $order1 = new Order(
        customerPhone: '0911223344',
        area: 'Bole',
        lines: $lines,
        status: OrderStatus::Placed,
        pricingRule: new StandardRule()
    );

    $receipt1 = new Receipt($order1);
    echo $receipt1->render() . "\n\n";
} catch (OutsideZoneException | EmptyOrderException $e) {
    echo "Caught Error: " . $e->getMessage() . "\n\n";
}

// Order 2: Outside Zone (Sululta)
echo "--- Order 2: Outside Delivery Zone (Sululta) ---\n";
try {
    $lines = [
        new OrderLine($shiro, 2),
    ];

    $order2 = new Order(
        customerPhone: '0911556677',
        area: 'Sululta',
        lines: $lines,
        pricingRule: new StandardRule()
    );

    $receipt2 = new Receipt($order2);
    echo $receipt2->render() . "\n\n";
} catch (OutsideZoneException $e) {
    echo "SUCCESSFULLY CAUGHT OutsideZoneException: Area '{$e->area}' is not a serviceable delivery zone.\n\n";
} catch (EmptyOrderException $e) {
    echo "Caught EmptyOrderException: " . $e->getMessage() . "\n\n";
}
