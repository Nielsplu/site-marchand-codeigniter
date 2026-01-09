<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Product;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = Product::class;

    protected $useSoftDeletes   = true; 
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'seller_id',
        'category_id', 
        'title', 
        'alias',
        'short_description', 
        'long_description', 
        'price',
        'stock_available', 
        'dimensions', 
        'material',
        'product_status', 
        'created_at', 
        'refusal_reason',
        'deleted_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $beforeInsert = ['generateAlias'];
    protected $beforeUpdate = ['generateAlias', 'checkStatusReset'];
    protected $afterDelete  = ['cleanupDependencies'];

    protected $validationRules = [
        'title'            => 'required|min_length[3]|max_length[150]',
        'price'            => 'required|decimal|greater_than[0]',
        'stock_available'  => 'required|integer|greater_than_equal_to[0]',
        'category_id'      => 'required|integer',
        'dimensions'       => 'required|max_length[50]',
    ];

    // recupere les produits en attente
    public function getPendingProductsPaginated(int $perPage = 5)
    {
        return $this->select('products.*, sellers.shop_name')
                    ->select('(SELECT file_name FROM product_photos WHERE product_id = products.id LIMIT 1) as image')
                    ->select('(SELECT GROUP_CONCAT(file_name ORDER BY display_order ASC SEPARATOR ",") FROM product_photos WHERE product_id = products.id) as images')
                    ->join('sellers', 'sellers.user_id = products.seller_id')
                    ->where('products.product_status', STATUS_PENDING)
                    ->orderBy('products.created_at', 'ASC')
                    ->paginate($perPage, 'pending');
    }

    public function countSellerPendingProducts(int $sellerId): int
    {
        // utilise la constante si elle existe, sinon 1
        $status = defined('STATUS_PENDING') ? STATUS_PENDING : 1;
        return $this->where('seller_id', $sellerId)
                    ->where('product_status', $status)
                    ->countAllResults();
    }

    // recupere tous les produits pour l'admin
    public function getAllProductsPaginated(int $perPage = 10)
    {
        return $this->select('products.*, sellers.shop_name, categories.name as category_name')
                    ->select('(SELECT file_name FROM product_photos WHERE product_id = products.id ORDER BY display_order ASC LIMIT 1) as image')
                    ->select('(SELECT GROUP_CONCAT(file_name ORDER BY display_order ASC SEPARATOR ",") FROM product_photos WHERE product_id = products.id) as images')
                    ->join('sellers', 'sellers.user_id = products.seller_id', 'left')
                    ->join('categories', 'categories.id = products.category_id', 'left')
                    ->orderBy('products.created_at', 'DESC')
                    ->paginate($perPage, 'catalog');
    }

    // compte les produits en attente
    public function countPendingProducts()
    {
        return $this->where('product_status', STATUS_PENDING)->countAllResults();
    }

    // valide un produit
    public function validateProduct(int $id)
    {
        return $this->update($id, ['product_status' => STATUS_APPROVED]);
    }

    // rejette un produit
    public function rejectProduct(int $id, string $reason)
    {
        return $this->update($id, [
            'product_status' => STATUS_REFUSED,
            'refusal_reason' => $reason
        ]);
    }

    // page produit
    public function getByAlias(string $alias)
    {
        return $this->select('products.*, categories.name as category_name, sellers.shop_name')
                    ->join('categories', 'categories.id = products.category_id')
                    ->join('sellers', 'sellers.user_id = products.seller_id')
                    ->where('products.alias', $alias)
                    ->where('products.product_status', STATUS_APPROVED)
                    ->first();
    }

    // liste par categorie
    public function getByCategory(int $categoryId, string $sort = 'recent', int $perPage = 12)
    {
       
        $sorts = [
            'price_asc'  => 'price ASC',
            'price_desc' => 'price DESC',
            'recent'    => 'created_at DESC'
        ];

        return $this->select('products.*, product_photos.file_name as image')
                    ->join('product_photos', 'product_photos.product_id = products.id AND product_photos.display_order = 1', 'left')
                    ->where('product_status', STATUS_APPROVED)
                    ->where('category_id', $categoryId)
                    ->orderBy($sorts[$sort] ?? 'created_at DESC')
                    ->paginate($perPage);
    }

    // recherche
    public function search(string $term, int $perPage = 12)
    {
        return $this->select('products.*, product_photos.file_name as image')
                    ->join('product_photos', 'product_photos.product_id = products.id AND product_photos.display_order = 1', 'left')
                    ->groupStart() 
                        ->like('title', $term)
                        ->orLike('short_description', $term)
                    ->groupEnd()
                    ->where('product_status', STATUS_APPROVED)
                    ->paginate($perPage);
    }


    // liste des produits du vendeur
    // Optimisé : on recupere l'image directement dans la requete pour eviter le N+1
    public function getSellerProducts(int $sellerId, int $perPage = 10)
    {
        return $this->select('products.*, categories.name as category_name')
                    ->select('(SELECT file_name FROM product_photos WHERE product_id = products.id ORDER BY display_order ASC LIMIT 1) as image')
                    ->join('categories', 'categories.id = products.category_id')
                    ->where('seller_id', $sellerId)
                    ->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }

    //compte le nombre total de produti pour un vendeur
    public function countSellerProducts(int $sellerId): int
    {
        return $this->where('seller_id', $sellerId)->countAllResults();
    }

    //compte les produit avec stock faible pour un vendeur
    public function countSellerLowStock(int $sellerId, int $threshold = 5): int
    {
        return $this->where('seller_id', $sellerId)
                    ->where('stock_available <', $threshold)
                    ->countAllResults();
    }


    public function decrementStock(int $productId, int $quantity)
    {
        return $this->where('id', $productId)
                    ->decrement('stock_available', $quantity);
    }

    public function incrementStock(int $productId, int $quantity)
    {
        return $this->where('id', $productId)
                    ->increment('stock_available', $quantity);
    }

    public function checkSufficientStock(int $productId, int $requestedQuantity): bool
    {
        $product = $this->select('stock_available')
                        ->where('id', $productId)
                        ->first();

        if (!$product) {
            return false; 
        }

        return $product->stock_available >= $requestedQuantity;
    }

   

    // pour l'admin, produits en attente de validation
    public function getProductsPendingValidation()
    {
        return $this->select('products.id, products.title, products.price, products.created_at, sellers.shop_name')
                    ->join('sellers', 'sellers.user_id = products.seller_id')
                    ->where('products.product_status', STATUS_PENDING)
                    ->findAll();
    }

    public function getAllWithImage(int $limit = 6)
    {
        return $this->select('products.*, product_photos.file_name as image')
                    ->join('product_photos', 'product_photos.product_id = products.id AND product_photos.display_order = 1', 'left')
                    ->where('products.product_status', STATUS_APPROVED)
                    ->orderBy('products.created_at', 'DESC')
                    ->findAll($limit); 
    }
    
    public function getAllWithSeller(int $perPage = 15)
    {
        return $this->select('products.*, sellers.shop_name')
                    ->join('sellers', 'sellers.user_id = products.seller_id') 
                    ->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }

    //Create alias from title
    protected function generateAlias(array $data)
    {
        if (isset($data['data']['title']) && empty($data['data']['alias'])) {
            $data['data']['alias'] = url_title($data['data']['title'], '-', true);
        }
        return $data;
    }

    protected function checkStatusReset(array $data)
    {
        if (!isset($data['id'])) return $data;

        // data['id'] peut etre un array (batch update) ou int
        $ids = (array)$data['id'];
        $id = reset($ids); 

        $oldProduct = $this->find($id);
        if (!$oldProduct) return $data;

        $hasChanged = false;
        // Champs qui nécessitent une revalidation
        // On exclut le prix car les changements de prix ne nécessitent pas de revalidation
        $sensitiveFields = [
            'title', 'category_id', 
            'short_description', 'long_description', 
            'dimensions', 'material'
        ];

        foreach ($data['data'] as $key => $value) {
            // On ignore les champs non concernés ou techniques
            if (!in_array($key, $sensitiveFields)) continue;

            $oldVal = trim((string)$oldProduct->$key);
            $newVal = trim((string)$value);
            
            // Normalisation EOL
            $oldVal = str_replace("\r\n", "\n", $oldVal);
            $newVal = str_replace("\r\n", "\n", $newVal);

            if ($oldVal !== $newVal) {
                $hasChanged = true;
                break;
            }
        }

        // Si le produit n'est pas "En attente" et qu'il y a des modifs sensibles
        // OU si le produit était REFUSÉ (on veut qu'il soit re-vérifié si modification)
        // Note : Si REFUSÉ, on pourrait vouloir que TOUTE modif déclenche le reset. 
        // Ici on se base sur les champs sensibles pour simplifier.
        if ($hasChanged && $oldProduct->product_status !== STATUS_PENDING) {
            $data['data']['product_status'] = STATUS_PENDING;
            $data['data']['refusal_reason'] = null;
        }

        return $data;
    }

    protected function cleanupDependencies(array $data)
    {
        if (empty($data['id'])) return $data;

        $ids = (array)$data['id'];
        $db = \Config\Database::connect();

        // Suppression des avis
        $db->table('reviews')->whereIn('product_id', $ids)->delete();
        
        // Suppression des paniers
        $db->table('cart_items')->whereIn('product_id', $ids)->delete();

        return $data;
    }

    //Count products pending validation
    public function countProductsPendingValidation()
    {
        return $this->where('product_status', STATUS_PENDING)->countAllResults();
    }
}