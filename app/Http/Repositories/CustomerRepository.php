<?php

namespace App\Http\Repositories;

use App\Http\Requests\Customer\CreateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;

class CustomerRepository
{
    public function __construct(
        protected readonly CustomerService $customerService,
    ) {}

    public function model(): Customer
    {
        return new Customer();
    }

    public function createCustomer(CreateCustomerRequest $request)
    {
        return $this->customerService->createCustomer($request);
    }

    public function updateCustomer(CreateCustomerRequest $request, Customer $customer)
    {
        return $this->customerService->updateCustomer($request, $customer);
    }
}
