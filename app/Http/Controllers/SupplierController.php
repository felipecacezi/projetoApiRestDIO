<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SupplierService;
use App\Jobs\SendMail as JobsSendMail;


class SupplierController extends Controller
{
    public function index(Request $request) {        
        $itemsPerPage = (int) $request->query('itemsPerPage', 15);
        $currentPage = (int) $request->query('page', 1);

        $supplierService = new SupplierService(
            $itemsPerPage,
            $currentPage
        );

        $arSuppliers = $supplierService->getAllSuppliers();

        return response()
            ->json([
                'message' => '',
                'success' => true,
                'data' => $arSuppliers
            ], 200);
    }

    public function show($id) {
        $supplierId = (int) $id;

        $supplierService = new SupplierService();
        $supplier = $supplierService->getSupplierById($supplierId);

        return response()
            ->json([
                'message' => '',
                'success' => true,
                'data' => $supplier
            ], 200);
    }

    public function create(Request $request) {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:suppliers,email',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
            ]);

            $supplierService = new SupplierService();
            $create = $supplierService->createSupplier($request->all());

            return response()
                ->json([
                    'message' => 'Fornecedor criado com sucesso.',
                    'success' => true,
                    'data' => $create
                ], 201);
        } catch (\Throwable $th) {
            $statusCode = $th->getCode() ?: 500;
            $message = $th->getMessage() ?: 'Ocorreu um erro ao processar a solicitação.';

            return response()
                ->json([
                    'message' => $message,
                    'success' => false,
                    'data' => []
                ], $statusCode);
        }
    }

    public function update(Request $request, $id) {
        try {
            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|unique:suppliers,email,' . $id,
                'phone' => 'sometimes|nullable|string|max:20',
                'address' => 'sometimes|nullable|string|max:500',
            ]);


            $supplierService = new SupplierService();
            $update = $supplierService->updateSupplier((int)$id, $request->all());

            return response()
                ->json([
                    'message' => 'Fornecedor atualizado com sucesso.',
                    'success' => true,
                    'data' => $update
                ], 200);
        } catch (\Throwable $th) {
            $statusCode = $th->getCode() ?: 500;
            $message = $th->getMessage() ?: 'Ocorreu um erro ao processar a solicitação.';

            return response()
                ->json([
                    'message' => $message,
                    'success' => false,
                    'data' => []
                ], $statusCode);
        }
    }
    public function delete($id) {
        try {
            $supplierService = new SupplierService();
            $supplierService->deleteSupplier((int)$id);

            return response()
                ->json([
                    'message' => 'Fornecedor deletado com sucesso.',
                    'success' => true,
                    'data' => []
                ], 200);
        } catch (\Throwable $th) {
            $statusCode = $th->getCode() ?: 500;
            $message = $th->getMessage() ?: 'Ocorreu um erro ao processar a solicitação.';

            return response()
                ->json([
                    'message' => $message,
                    'success' => false,
                    'data' => []
                ], $statusCode);
        }
    }

    public function sendEmail() {
        try {
            JobsSendMail::dispatch();            
    
            return response()
                ->json([
                    'message' => 'Email enviado com sucesso ao fornecedor ',
                    'success' => true,
                    'data' => []
                ], 200);
        } catch (\Throwable $th) {
            $statusCode = $th->getCode() ?: 500;
            $message = $th->getMessage() ?: 'Ocorreu um erro ao processar a solicitação.';

            return response()
                ->json([
                    'message' => $message,
                    'success' => false,
                    'data' => []
                ], $statusCode);
        }
    }
}
