<?php


namespace App\Livewire\Backend\Admin\Order;

use Livewire\Component;
use App\Models\Order;

class Create extends Component
{
    public $customer_name, $customer_email, $status, $grand_total;

    public function save()
    {
        $this->validate([
            'customer_name' => 'required',
            'customer_email' => 'required|email',
            'status' => 'required',
            'grand_total' => 'required|numeric',
        ]);

        Order::create([
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'status' => $this->status,
            'grand_total' => $this->grand_total,
        ]);

        session()->flash('success', 'Order created successfully.');
        return redirect()->route('admin.orders.index');
    }

    public function render()
    {
        return view('livewire.backend.admin.order.create');
    }
}
