<?php

namespace App\Services;
use App\Models\Supplier;

class SupplierService
{
    private int $itemsPerPage = 20;
    private int $currentPage = 1;

    public function __construct(
        int $itemsPerPage = 20, 
        int $currentPage = 1
    ) {
        $this->itemsPerPage = $itemsPerPage;
        $this->currentPage = $currentPage;
    }

    public function getAllSuppliers(): array
    {
        $suppliers = Supplier::query()->paginate(
            $this->itemsPerPage, 
            ['*'], 
            'page', 
            $this->currentPage
        );

        return $suppliers->toArray()['data'];
    }

    public function getSupplierById(int $id): ?Supplier
    {
        return Supplier::find($id);
    }

    public function createSupplier(array $data): Supplier
    {
        try {
            return Supplier::create($data);
        } catch (\Throwable $th) {
            throw new \RuntimeException('Ocorreu um erro ao criar um novo fornecedor', 500, $th);
        }
    }

    public function updateSupplier(int $id, array $data): ?Supplier
    {
        try {
            $supplier = Supplier::find($id);
            if (!$supplier) {
                throw new \ErrorException('Fornecedor não encontrado', 404);
            }

            $supplier->update($data);
            return $supplier;
        } catch (\Throwable $th) {
            throw new \RuntimeException('Ocorreu um erro ao atualizar o fornecedor', 500, $th);
        }
    }

    public function deleteSupplier(int $id): void
    {
        try {
            $supplier = Supplier::find($id);
            if (!$supplier) {
                throw new \ErrorException('Fornecedor não encontrado', 404);
            }

            $supplier->delete();
        } catch (\Throwable $th) {
            throw new \RuntimeException('Ocorreu um erro ao deletar o fornecedor', 500, $th);
        }
    }
}