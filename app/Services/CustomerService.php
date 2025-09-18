<?php

namespace App\Services;

use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Models\Customer;

class CustomerService
{
    public function createCustomer(CreateCustomerRequest $request)
    {
        return Customer::create($request->validated());
    }

    public function updateCustomer(CreateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return $customer;
    }
}
