<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Product;

class ProductCard extends Component
{
    public $product;
    public $showBadge;

    /**
     * Create a new component instance.
     */
    public function __construct(Product $product, $showBadge = true)
    {
        $this->product = $product;
        $this->showBadge = $showBadge;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.product-card');
    }

    /**
     * Get primary image URL
     */
    public function getPrimaryImage()
    {
        $primaryImage = $this->product->images->where('is_primary', true)->first();
        return $primaryImage ? $primaryImage->image_url : 'assets/imgs/products/default.webp';
    }
}
