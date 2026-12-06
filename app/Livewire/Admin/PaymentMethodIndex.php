<?php

namespace App\Livewire\Admin;

use App\Enums\PaymentMethodType;
use App\Models\PaymentMethod;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PaymentMethodIndex extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $type = 'transfer';

    public string $bankName = '';

    public string $accountName = '';

    public string $accountNumber = '';

    public bool $isActive = true;

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(PaymentMethod $paymentMethod): void
    {
        $this->resetValidation();
        $this->editingId = $paymentMethod->id;
        $this->type = $paymentMethod->type->value;
        $this->bankName = $paymentMethod->bank_name ?? '';
        $this->accountName = $paymentMethod->account_name ?? '';
        $this->accountNumber = $paymentMethod->account_number ?? '';
        $this->isActive = $paymentMethod->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'type' => ['required', Rule::enum(PaymentMethodType::class)],
            'bankName' => ['nullable', 'string', 'max:50', 'required_if:type,transfer'],
            'accountName' => ['nullable', 'string', 'max:100'],
            'accountNumber' => ['nullable', 'string', 'max:50', 'required_if:type,transfer'],
            'isActive' => ['boolean'],
        ]);

        PaymentMethod::updateOrCreate(
            ['id' => $this->editingId],
            [
                'type' => $this->type,
                'bank_name' => $this->type === PaymentMethodType::Cash->value ? null : ($this->bankName ?: null),
                'account_name' => $this->accountName ?: null,
                'account_number' => $this->type === PaymentMethodType::Cash->value ? null : ($this->accountNumber ?: null),
                'is_active' => $this->isActive,
            ],
        );

        session()->flash('success', 'Metode pembayaran berhasil disimpan.');
        $this->resetForm();
    }

    public function toggleActive(PaymentMethod $paymentMethod): void
    {
        $paymentMethod->update(['is_active' => ! $paymentMethod->is_active]);
        session()->flash('success', 'Status metode pembayaran diperbarui.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->type = 'transfer';
        $this->bankName = '';
        $this->accountName = '';
        $this->accountNumber = '';
        $this->isActive = true;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.payment-method-index', [
            'methods' => PaymentMethod::orderBy('type')->orderBy('bank_name')->get(),
            'types' => PaymentMethodType::options(),
        ]);
    }
}
