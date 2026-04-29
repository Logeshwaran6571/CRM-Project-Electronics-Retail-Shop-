<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\RawMaterialModel;

class InventoryController extends BaseController
{
    protected $productModel;
    protected $rawModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->rawModel = new RawMaterialModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel->findAll();
        $data['raw_materials'] = $this->rawModel->findAll();
        $data['title'] = 'Inventory Management';
        return view('inventory/index', $data);
    }

    public function storeProduct()
    {
        $rules = [
            'name'  => 'required|min_length[2]',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Invalid product data provided.');
        }

        $data = [
            'name'     => $this->request->getVar('name'),
            'hsn_code' => $this->request->getVar('hsn_code'),
            'price'    => $this->request->getVar('price'),
            'stock'    => $this->request->getVar('stock'),
            'description' => $this->request->getVar('description')
        ];

        // Handle Image Extraction
        $base64Image = $this->request->getVar('image_base64');
        if (!empty($base64Image)) {
            $imageParts = explode(';base64,', $base64Image);
            if (count($imageParts) === 2) {
                $imageTypeAux = explode('image/', $imageParts[0]);
                $imageType = $imageTypeAux[1] ?? 'jpg';
                $decodedImg = base64_decode($imageParts[1]);
                
                $uploadDir = FCPATH . 'uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileName = 'prod_' . time() . '.' . $imageType;
                if (file_put_contents($uploadDir . $fileName, $decodedImg) !== false) {
                    $data['image'] = $fileName;
                }
            }
        }

        $this->productModel->insert($data);
        return redirect()->to('inventory')->with('success', 'Product added to inventory with image.');
    }

    public function updateProduct($id)
    {
        $rules = [
            'name'  => 'required|min_length[2]',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Invalid product data provided.');
        }

        $data = [
            'name'     => $this->request->getVar('name'),
            'hsn_code' => $this->request->getVar('hsn_code'),
            'price'    => $this->request->getVar('price'),
            'stock'    => $this->request->getVar('stock'),
            'description' => $this->request->getVar('description')
        ];

        // Handle Image Extraction if a new one was uploaded
        $base64Image = $this->request->getVar('image_base64');
        if (!empty($base64Image)) {
            $imageParts = explode(';base64,', $base64Image);
            if (count($imageParts) === 2) {
                $imageTypeAux = explode('image/', $imageParts[0]);
                $imageType = $imageTypeAux[1] ?? 'jpg';
                $decodedImg = base64_decode($imageParts[1]);
                
                $uploadDir = FCPATH . 'uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileName = 'prod_' . time() . '.' . $imageType;
                if (file_put_contents($uploadDir . $fileName, $decodedImg) !== false) {
                    $data['image'] = $fileName;
                }
            }
        }

        $this->productModel->update($id, $data);
        return redirect()->to('inventory')->with('success', 'Product updated successfully.');
    }

    public function storeMaterial()
    {
        $rules = [
            'name'  => 'required|min_length[2]',
            'stock' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Invalid material data provided.');
        }

        $data = [
            'name'  => $this->request->getVar('name'),
            'stock' => $this->request->getVar('stock')
        ];
        $this->rawModel->insert($data);
        return redirect()->to('inventory')->with('success', 'Material added to inventory.');
    }

    public function updateMaterial($id)
    {
        $rules = [
            'name'  => 'required|min_length[2]',
            'stock' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Invalid material data provided.');
        }

        $data = [
            'name'  => $this->request->getVar('name'),
            'stock' => $this->request->getVar('stock')
        ];

        $this->rawModel->update($id, $data);
        return redirect()->to('inventory')->with('success', 'Material updated successfully.');
    }
}
