$orders = Order::all();

foreach ($orders as $order) {
$customer = Customer::find($order->customer_id); // DB hit every iteration
echo $customer->name;
}