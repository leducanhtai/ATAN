<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->latest()
            ->limit(4)
            ->get();

        return view('home', [
            'featuredProducts' => $this->productCards($products),
        ]);
    }

    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $productsQuery = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->latest();

        if ($query !== '') {
            $productsQuery->where(function ($builder) use ($query): void {
                $builder
                    ->where('name', 'like', '%'.$query.'%')
                    ->orWhere('description', 'like', '%'.$query.'%');
            });
        }

        if ($category !== '') {
            $productsQuery->whereHas('category', fn ($builder) => $builder->where('name', $category));
        }

        return view('products', [
            'products' => $this->productCards($productsQuery->get()),
            'query' => $query,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->pluck('name')->all(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['category', 'reviews' => fn ($query) => $query->where('is_approved', true)->latest()])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('product-detail', [
            'product' => $this->productCard($product),
            'reviews' => $product->reviews->map(fn ($review): array => [
                'title' => $review->title ?? 'Customer review',
                'rating' => $review->rating,
                'body' => $review->body,
            ])->all(),
        ]);
    }

    /**
     * Intentionally vulnerable product search for UNION SQLi practice.
     *
     * The user-provided q value is concatenated into raw SQL. A payload can close
     * the LIKE string and UNION another SELECT with exactly 9 compatible columns.
     */
    public function vulnerableSearch(Request $request, SecurityController $security): View
    {
        $query = (string) $request->query('q', '');
        $detection = $security->detectSqlInjection($request);

        $sql = "
            SELECT
                products.id,
                products.name,
                products.slug,
                products.description,
                products.price,
                products.stock,
                products.rating,
                products.image_url,
                categories.name AS category
            FROM products
            LEFT JOIN categories ON categories.id = products.category_id
            WHERE products.is_active = 1
              AND products.name LIKE '%{$query} %'
        ";

        try {
            $rows = collect(DB::select($sql));

            if ($detection['detected']) {
                $security->logAttack($request, $detection, true);
            }

            return view('products', [
                'products' => $this->rawProductCards($rows),
                'query' => $query,
                'categories' => Category::query()->where('is_active', true)->orderBy('name')->pluck('name')->all(),
            ]);
        } catch (QueryException $exception) {
            if ($detection['detected']) {
                $security->logAttack($request, $detection, false, $exception->getMessage());
            }

            return view('products', [
                'products' => [],
                'query' => $query,
                'categories' => Category::query()->where('is_active', true)->orderBy('name')->pluck('name')->all(),
                'sqlError' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Secure search using bound parameters. The q value is data, never SQL code.
     */
    public function secureSearch(Request $request, SecurityController $security): View
    {
        $validated = $security->validateInput($request, [
            'q' => ['nullable', 'string', 'max:255'],
        ]);

        $query = trim((string) ($validated['q'] ?? ''));

        $rows = collect(DB::select(
            "
                SELECT
                    products.id,
                    products.name,
                    products.slug,
                    products.description,
                    products.price,
                    products.stock,
                    products.rating,
                    products.image_url,
                    categories.name AS category
                FROM products
                LEFT JOIN categories ON categories.id = products.category_id
                WHERE products.is_active = 1
                  AND products.name LIKE ?
            ",
            ['%'.$query.'%']
        ));

        return view('products', [
            'products' => $this->rawProductCards($rows),
            'query' => $query,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->pluck('name')->all(),
        ]);
    }

    private function productCards(Collection $products): array
    {
        return $products->map(fn (Product $product): array => $this->productCard($product))->all();
    }

    private function productCard(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'category' => $product->category?->name ?? 'Uncategorized',
            'description' => $product->description,
            'price' => (float) $product->price,
            'stock' => $product->stock,
            'rating' => (float) $product->rating,
            'image' => $this->imageFor($product->image_url, $product->slug),
        ];
    }

    private function rawProductCards(Collection $rows): array
    {
        return $rows->map(fn (object $row): array => [
            'id' => $row->id ?? 0,
            'name' => (string) ($row->name ?? 'Unknown result'),
            'slug' => (string) ($row->slug ?? Str::slug((string) ($row->name ?? 'result'))),
            'category' => (string) ($row->category ?? 'Search result'),
            'description' => (string) ($row->description ?? ''),
            'price' => (float) ($row->price ?? 0),
            'stock' => (int) ($row->stock ?? 0),
            'rating' => (float) ($row->rating ?? 0),
            'image' => $this->imageFor($row->image_url ?? null, (string) ($row->slug ?? 'result')),
        ])->all();
    }

    private function imageFor(?string $imageUrl, string $slug): string
    {
        if ($imageUrl && Str::startsWith($imageUrl, ['http://', 'https://'])) {
            return $imageUrl;
        }

        $images = [
            'laptop-pro-14' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80',
            'wireless-mouse' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=900&q=80',
            'mechanical-keyboard' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=900&q=80',
            'usb-c-hub' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?auto=format&fit=crop&w=900&q=80',
            'gaming-monitor-27' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=900&q=80',
            'ergonomic-office-chair' => 'https://images.unsplash.com/photo-1580480055273-228ff5388ef8?auto=format&fit=crop&w=900&q=80',
            'smartphone-x' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80',
            'noise-cancelling-headphones' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
        ];

        return $images[$slug] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80';
    }
}
