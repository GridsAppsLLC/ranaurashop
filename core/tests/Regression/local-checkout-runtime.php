<?php

// Isolated regression harness: real Eloquent queries against in-memory SQLite.
// Never load .env, boot the production application or connect to a live database.

namespace App\Http\Requests {
    function tenant() { return (object) ['theme_slug' => $GLOBALS['fixtureTheme']]; }
    function moduleExists($name) { return false; }
    function get_static_option($key) { return $GLOBALS['fixtureSettings'][$key] ?? null; }
}
namespace App\Http\Services {
    function get_static_option($key) { return $GLOBALS['fixtureSettings'][$key] ?? null; }
}

namespace App\Http\Controllers\Tenant\Admin {
    function view($name, $data = []) { return ['view' => $name, 'data' => $data]; }
}

namespace {
    require __DIR__ . '/../../vendor/autoload.php';

    use App\Http\Requests\CheckoutFormRequest;
    use App\Http\Services\ProductCheckoutService;
    use Illuminate\Container\Container;
    use Illuminate\Database\Capsule\Manager;
    use Illuminate\Support\Facades\Facade;
    use Illuminate\Translation\ArrayLoader;
    use Illuminate\Translation\Translator;
    use Illuminate\Validation\DatabasePresenceVerifier;
    use Illuminate\Validation\Factory;
    use Illuminate\Validation\ValidationException;

    $GLOBALS['fixtureTheme'] = 'casual';
    $GLOBALS['fixtureSettings'] = ['local_checkout_country_id' => 8, 'tax_system' => 'basic'];
    $container = new Container();
    Container::setInstance($container);
    Facade::setFacadeApplication($container);
    $capsule = new Manager($container);
    $capsule->addConnection(['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''], 'tenant');
    $capsule->addConnection(['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''], 'central');
    $capsule->getDatabaseManager()->setDefaultConnection('tenant');
    $container->make('config')->set('tenancy.database.central_connection', 'central');
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
    $db = $capsule->getConnection();
    $translator = new Translator(new ArrayLoader(), 'en');
    $factory = new Factory($translator, $container);
    $factory->setPresenceVerifier(new DatabasePresenceVerifier($capsule->getDatabaseManager()));
    $container->instance('translator', $translator);
    $container->instance('validator', $factory);
    $auth = new class {
        public $currentUser = null;

        public function guard($name = null) { return $this; }
        public function user() { return $this->currentUser; }
        public function check() { return $this->currentUser !== null; }
        public function id() { return $this->currentUser?->id; }
    };
    $container->instance('auth', $auth);
    if (!class_exists('Auth')) {
        class_alias(\Illuminate\Support\Facades\Auth::class, 'Auth');
    }

    // No filesystem, real user credentials, or production data are involved.
    foreach ([
        'CREATE TABLE countries (id INTEGER PRIMARY KEY, name TEXT, status TEXT)',
        'CREATE TABLE states (id INTEGER PRIMARY KEY, name TEXT, country_id INTEGER, status TEXT)',
        'CREATE TABLE zone_regions (id INTEGER PRIMARY KEY, zone_id INTEGER, country TEXT, state TEXT)',
        'CREATE TABLE shipping_methods (id INTEGER PRIMARY KEY, name TEXT, zone_id INTEGER, is_default INTEGER DEFAULT 0)',
        'CREATE TABLE shipping_method_options (id INTEGER PRIMARY KEY, shipping_method_id INTEGER, status INTEGER, cost REAL, minimum_order_amount REAL DEFAULT 0, tax_status INTEGER DEFAULT 0)',
        'CREATE TABLE products (id INTEGER PRIMARY KEY, deleted_at TEXT NULL)',
        'CREATE TABLE product_inventory_details (id INTEGER PRIMARY KEY, product_id INTEGER)',
        'CREATE TABLE country_taxes (id INTEGER PRIMARY KEY, country_id INTEGER, tax_percentage REAL)',
        'CREATE TABLE state_taxes (id INTEGER PRIMARY KEY, country_id INTEGER, state_id INTEGER, tax_percentage REAL)',
        'CREATE TABLE product_orders (id INTEGER PRIMARY KEY, user_id INTEGER NULL, name TEXT, email TEXT, phone TEXT, country INTEGER, state INTEGER, city INTEGER, address TEXT, zipcode TEXT NULL, message TEXT NULL, coupon TEXT, coupon_discounted TEXT, total_amount REAL, payment_gateway TEXT, status TEXT, payment_status TEXT, transaction_id TEXT NULL, checkout_type TEXT, payment_track TEXT, order_details TEXT, payment_meta TEXT, selected_shipping_option INTEGER, created_at TEXT, updated_at TEXT)',
        'CREATE TABLE order_products (id INTEGER PRIMARY KEY, user_id INTEGER NULL, order_id INTEGER, product_id INTEGER, variant_id INTEGER NULL, quantity INTEGER, price REAL, product_type INTEGER, created_at TEXT, updated_at TEXT)',
        'CREATE TABLE coupon_usages (id INTEGER PRIMARY KEY, user_id INTEGER NULL, coupon_id INTEGER, order_id INTEGER, created_at TEXT, updated_at TEXT)',
        'CREATE TABLE product_coupons (id INTEGER PRIMARY KEY, code TEXT, status TEXT, expire_date TEXT, discount REAL, discount_type TEXT, discount_on TEXT, discount_on_details TEXT, minimum_quantity INTEGER, minimum_spend REAL, maximum_spend REAL, usage_limit_per_coupon INTEGER, usage_limit_per_user INTEGER)',
    ] as $sql) {
        $db->statement($sql);
    }
    $capsule->getConnection('central')->statement('CREATE TABLE commission_settings (id INTEGER PRIMARY KEY, commission_type TEXT, commission_rate REAL)');
    $db->table('countries')->insert([
        ['id' => 8, 'name' => 'Palestine', 'status' => 'publish'],
        ['id' => 9, 'name' => 'Other', 'status' => 'draft'],
    ]);
    foreach ([30 => 'West Bank', 31 => 'Jerusalem', 32 => '48 Areas'] as $id => $name) {
        $db->table('states')->insert(['id' => $id, 'name' => $name, 'country_id' => 8, 'status' => 'publish']);
        $db->table('zone_regions')->insert(['zone_id' => $id - 29, 'country' => '["8"]', 'state' => json_encode([(string) $id])]);
        $db->table('shipping_methods')->insert(['id' => $id - 29, 'name' => $name, 'zone_id' => $id - 29]);
        $db->table('shipping_method_options')->insert([
            'shipping_method_id' => $id - 29, 'status' => 1, 'cost' => [20, 30, 70][$id - 30],
        ]);
    }
    $db->table('states')->insert([
        ['id' => 33, 'name' => 'Draft', 'country_id' => 8, 'status' => 'draft'],
        ['id' => 34, 'name' => 'Foreign', 'country_id' => 9, 'status' => 'publish'],
    ]);
    $db->table('products')->insert([['id' => 1], ['id' => 2]]);
    $db->table('country_taxes')->insert(['country_id' => 8, 'tax_percentage' => 0]);
    $db->table('product_coupons')->insert([
        'id' => 1, 'code' => 'ITEM30', 'status' => 'publish', 'expire_date' => '2099-12-31',
        'discount' => 30, 'discount_type' => 'amount', 'discount_on' => 'product', 'discount_on_details' => '[1]',
    ]);
    $db->table('product_coupons')->insert([
        'id' => 2, 'code' => 'ITEM1000', 'status' => 'publish', 'expire_date' => '2099-12-31',
        'discount' => 1000, 'discount_type' => 'amount', 'discount_on' => 'product', 'discount_on_details' => '[1]',
    ]);
    $cart = new class {
        public function content() {
            return collect([
                (object) ['id' => 1, 'name' => 'Fixture A', 'price' => 40, 'qty' => 2, 'options' => (object) ['type' => 1, 'variant_id' => 501], 'image' => null],
                (object) ['id' => 2, 'name' => 'Fixture B', 'price' => 20, 'qty' => 1, 'options' => (object) ['type' => 1, 'variant_id' => null], 'image' => null],
            ]);
        }
        public function instance($name) { return $this; }
    };
    $container->instance('cart', $cart);
    $checks = 0;
    function expect($condition, string $message): void {
        if (!$condition) throw new \RuntimeException('FAILED: ' . $message);
        $GLOBALS['checks']++;
        echo "PASS: $message\n";
    }
    function validOrderInput($state, array $overrides = []): array {
        global $factory;
        $request = CheckoutFormRequest::create('/s/checkout', 'POST', array_replace([
            'name' => 'Fixture Customer', 'email' => 'fixture@example.test', 'phone' => '123456789',
            'country' => 9, 'state' => $state, 'city' => 'unexpected', 'postal_code' => 'not-a-zip',
            'address' => 'Fixture detailed address', 'payment_gateway' => 'cash_on_delivery',
            'shipping_method' => 1,
        ], $overrides));
        $prepare = new \ReflectionMethod(CheckoutFormRequest::class, 'prepareForValidation');
        $prepare->invoke($request);
        $validator = $factory->make($request->all(), $request->rules());
        return [$request, $validator];
    }
    expect(CheckoutFormRequest::localCountryId() === 8, 'local mode resolves configured published country');
    $GLOBALS['fixtureTheme'] = 'other';
    expect(CheckoutFormRequest::localCountryId() === null, 'other theme stays international');
    $GLOBALS['fixtureTheme'] = 'casual';
    $GLOBALS['fixtureSettings']['local_checkout_country_id'] = 9;
    expect(CheckoutFormRequest::localCountryId() === null, 'draft country cannot enable local mode');
    $GLOBALS['fixtureSettings']['local_checkout_country_id'] = 8;
    [$request, $validator] = validOrderInput(30);
    expect($validator->passes(), 'local guest validation accepts detailed address and region without ZIP');
    expect((int) $request->country === 8 && $request->postal_code === null && $request->city === null, 'server overwrites foreign country and removes unused fields');
    expect(CheckoutFormRequest::localFields() === ['email' => 'optional', 'country' => 'hidden', 'local_city' => 'hidden', 'postal_code' => 'hidden', 'message' => 'optional', 'create_account' => 'visible'], 'missing settings default to optional email and preserve other fields');
    expect(CheckoutFormRequest::normalizeLocalFields(['state' => 'hidden', 'postal_code' => 'invalid'])['postal_code'] === 'hidden', 'unknown field and invalid mode cannot alter defaults');
    $GLOBALS['fixtureSettings']['local_checkout_fields'] = json_encode(['local_city' => 'required', 'postal_code' => 'required', 'message' => 'required', 'create_account' => 'hidden']);
    [, $v] = validOrderInput(30);
    expect($v->fails() && $v->errors()->has('local_city') && $v->errors()->has('postal_code') && $v->errors()->has('message'), 'required configurable fields enforced server-side');
    [$r, $v] = validOrderInput(30, ['local_city' => 'Ramallah', 'postal_code' => '001234', 'message' => 'Call on arrival', 'create_accounts_input' => 'on']);
    expect($v->passes() && $r->create_accounts_input === null, 'configured required fields accepted and hidden account flag ignored');
    expect(CheckoutFormRequest::localDetailedAddress('Street 1', $v->validated()['local_city']) === 'Ramallah, Street 1', 'city retained in detailed address');
    [, $v] = validOrderInput(30, ['local_city' => 'Ramallah', 'postal_code' => '1234567', 'message' => 'Note']);
    expect($v->fails() && $v->errors()->has('postal_code'), 'invalid ZIP rejected');
    $GLOBALS['fixtureSettings']['local_checkout_fields'] = json_encode(['postal_code' => 'optional', 'local_city' => 'optional', 'message' => 'hidden']);
    [$r, $v] = validOrderInput(30, ['postal_code' => null, 'local_city' => null, 'message' => 'hidden injection']);
    expect($v->passes() && $r->message === null, 'optional fields can be omitted and hidden note is discarded');
    [, $v] = validOrderInput(30, ['postal_code' => null, 'email' => null, 'phone' => null, 'address' => null]);
    expect($v->fails() && !$v->errors()->has('email') && $v->errors()->has('phone') && $v->errors()->has('address'), 'phone and address remain required but COD email is optional');
    unset($GLOBALS['fixtureSettings']['local_checkout_fields']);
    [, $v] = validOrderInput(30, ['email' => null]);
    expect($v->passes(), 'guest COD succeeds without email by default');
    [, $v] = validOrderInput(30, ['email' => null, 'payment_gateway' => 'manual_payment', 'manual_trasaction_id' => 'TX1']);
    expect($v->passes(), 'manual payment succeeds without email and with transaction reference');
    [, $v] = validOrderInput(30, ['email' => null, 'payment_gateway' => 'stripe']);
    expect($v->fails() && $v->errors()->has('email'), 'online gateway still requires email');
    [, $v] = validOrderInput(30, ['email' => null, 'create_accounts_input' => 'on', 'create_username' => 'guest', 'create_password' => 'test12345', 'create_password_confirmation' => 'test12345']);
    expect($v->fails() && $v->errors()->has('email'), 'new account still requires email');
    [, $v] = validOrderInput(30, ['email' => 'invalid-email']);
    expect($v->fails() && $v->errors()->has('email'), 'optional supplied email must be valid');
    $GLOBALS['fixtureSettings']['local_checkout_fields'] = json_encode(['email' => 'hidden']);
    [$r, $v] = validOrderInput(30, ['email' => 'fixture@example.test']);
    expect($v->passes() && $r->email === null, 'hidden COD email is discarded');
    [, $v] = validOrderInput(30, ['email' => 'fixture@example.test', 'payment_gateway' => 'stripe']);
    expect($v->passes(), 'hidden email mode accepts email for online payment');
    $GLOBALS['fixtureSettings']['local_checkout_fields'] = json_encode(['email' => 'required']);
    [, $v] = validOrderInput(30, ['email' => null]);
    expect($v->fails() && $v->errors()->has('email'), 'tenant can require email explicitly');
    unset($GLOBALS['fixtureSettings']['local_checkout_fields']);
    foreach ([33, 34, 999] as $id) {
        [, $v] = validOrderInput($id);
        expect($v->fails() && $v->errors()->has('state'), 'reject invalid region ' . $id);
    }
    $service = new ProductCheckoutService();
    foreach ([30 => 20, 31 => 30, 32 => 70] as $state => $cost) {
        $user = ['country' => 8, 'state' => $state, 'city' => 0];
        $method = $service->localShippingMethod($user, $state - 29);
        expect($method !== null && (float) $method->options->cost === (float) $cost, 'region ' . $state . ' resolves correct shipping cost');
        $quote = $service->getFinalPriceDetails($user, ['local_checkout' => true, 'shipping_method' => $method->id, 'used_coupon' => null]);
        expect((float) $quote['total'] === (float) (100 + $cost), 'region ' . $state . ' quote includes products and shipping');
    }
    $user = ['country' => 8, 'state' => 32, 'city' => 0];
    expect($service->localShippingMethod($user, 1) === null, 'reject cheaper method from another region');
    expect($service->localShippingMethod(['country' => 9, 'state' => 32, 'city' => 0], 3) === null, 'reject foreign country shipping method');
    expect($service->localShippingMethod($user, ['3']) === null, 'reject malformed shipping method');
    $db->table('shipping_method_options')->where('shipping_method_id', 3)->update(['status' => 0]);
    expect($service->localShippingMethod($user, 3) === null, 'reject inactive shipping method');
    $db->table('shipping_method_options')->where('shipping_method_id', 3)->update(['status' => 1, 'minimum_order_amount' => 101]);
    expect($service->localShippingMethod($user, 3) === null, 'reject unmet minimum order amount');
    $db->table('shipping_method_options')->where('shipping_method_id', 3)->update(['minimum_order_amount' => 0]);
    $quote = $service->getFinalPriceDetails($user, ['local_checkout' => true, 'shipping_method' => 3, 'used_coupon' => 'ITEM30']);
    expect((float) $quote['total'] === 140.0 && (float) $quote['coupon_discount'] === 30.0, 'product-only coupon preserves non-discounted item and shipping');
    $quote = $service->getFinalPriceDetails($user, ['local_checkout' => true, 'shipping_method' => 3, 'used_coupon' => 'ITEM1000']);
    expect((float) $quote['total'] === 90.0 && (float) $quote['coupon_discount'] === 80.0, 'coupon cannot reduce other products or shipping');
    try {
        $service->getFinalPriceDetails($user, ['local_checkout' => true, 'shipping_method' => 3, 'used_coupon' => 'NOT-REAL']);
        throw new \RuntimeException('Invalid coupon accepted');
    } catch (ValidationException $error) {
        expect($error->errors()['used_coupon'] !== [], 'invalid coupon rejected before order creation');
    }
    $baseData = [
        'name' => 'Fixture Guest', 'email' => null, 'phone' => '123456789', 'address' => 'Fixture address',
        'country' => 8, 'state' => 32, 'city' => null, 'postal_code' => null, 'local_checkout' => true,
        'payment_gateway' => 'cash_on_delivery', 'checkout_type' => 'cod', 'used_coupon' => 'ITEM30',
        'shipping_method' => 3, 'message' => null,
    ];
    $guest = $service->getOrCreateUser($baseData);
    expect($guest['id'] === null && $guest['country'] === 8 && $guest['postal_code'] === null, 'guest checkout creates no account and uses local address');
    $orderId = $service->createOrder($baseData, $guest);
    $order = \App\Models\ProductOrder::findOrFail($orderId);
    expect($order->email === '', 'COD order persisted without email or synthetic address');
    expect((float) $order->total_amount === 140.0 && $order->checkout_type === 'cod' && (int) $order->selected_shipping_option === 3, 'actual guest order persisted with correct COD total and delivery');
    $lines = \App\Models\OrderProducts::where('order_id', $orderId)->orderBy('product_id')->get();
    expect($lines->count() === 2 && (int) $lines[0]->variant_id === 501 && (int) $lines[0]->quantity === 2, 'order persists both cart lines with selected variant and quantity');
    expect($db->table('coupon_usages')->where('order_id', $orderId)->count() === 1, 'coupon usage attached to correct order');
    $before = \App\Models\ProductOrder::count();
    expect($service->createOrder(array_replace($baseData, ['shipping_method' => 1]), $guest) === false && \App\Models\ProductOrder::count() === $before, 'wrong region method cannot create order');
    $auth->currentUser = (object) ['id' => 42];
    $signedData = array_replace($baseData, ['email' => 'signed@example.test', 'state' => 30, 'shipping_method' => 1, 'used_coupon' => null, 'postal_code' => '001234', 'address' => CheckoutFormRequest::localDetailedAddress('Fixture address', 'Ramallah')]);
    $signed = $service->getOrCreateUser($signedData);
    expect($signed['id'] === 42 && $signed['state'] === 30 && $signed['address'] === 'Ramallah, Fixture address', 'signed-in local checkout uses submitted address and existing account');
    $signedId = $service->createOrder($signedData, $signed);
    $signedOrder = \App\Models\ProductOrder::findOrFail($signedId);
    expect((int) $signedOrder->user_id === 42 && (float) $signedOrder->total_amount === 120.0, 'signed-in order saved with its own correct region total');
    expect($signedOrder->address === 'Ramallah, Fixture address' && (string) $signedOrder->zipcode === '001234', 'configured city and ZIP saved on actual order');
    $signedOrder->update(['status' => 'complete']);
    $orderController = new \App\Http\Controllers\Tenant\Admin\OrderManageController();
    $completed = $orderController->completed_orders();
    $pending = $orderController->pending_orders();
    expect($completed['data']['all_orders']->pluck('id')->all() === [$signedId], 'completed orders return tenant product orders');
    expect($pending['data']['all_orders']->pluck('id')->all() === [$orderId], 'pending orders return tenant product orders');
    expect(array_key_exists('commissionSetting', $pending['data']) && $pending['data']['commissionSetting'] === null, 'missing central commission setting provided to filtered view');
    $all = $orderController->all_orders(\Illuminate\Http\Request::create('/orders', 'GET', ['filter' => 'complete']));
    expect($all['data']['all_orders']->pluck('id')->all() === [$signedId], 'all-orders status filter matches tenant completed orders');
    echo "Passed $checks isolated local checkout runtime checks\n";
}
