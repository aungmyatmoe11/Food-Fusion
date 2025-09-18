<?php

namespace App\Http\Controllers;

use App\Http\Repositories\CustomerRepository;
use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Http\Resources\Customer\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected readonly CustomerRepository $customerRepo,
    ) {}

    public function lookupByPhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $customer = Customer::findByPhone($request->phone);

        if ($customer) {
            return response()->json([
                'found' => true,
                'customer' => new CustomerResource($customer),
            ]);
        }

        return response()->json([
            'found' => false,
            'customer' => null,
        ]);
    }

    public function store(CreateCustomerRequest $request)
    {
        $customer = $this->customerRepo->createCustomer($request);

        return response()->json([
            'success' => true,
            'customer' => new CustomerResource($customer),
        ]);
    }

    public function update(CreateCustomerRequest $request, Customer $customer)
    {
        $customer = $this->customerRepo->updateCustomer($request, $customer);

        return response()->json([
            'success' => true,
            'customer' => new CustomerResource($customer),
        ]);
    }
}
